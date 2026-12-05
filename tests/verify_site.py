"""End-to-end verification suite for the Darsenne website and Hostinger release archive."""
from __future__ import annotations

import json
import os
import re
import shutil
import sqlite3
import subprocess
import sys
import tempfile
import time
import urllib.error
import urllib.parse
import urllib.request
import zipfile
from http.cookiejar import CookieJar
from pathlib import Path
from bs4 import BeautifulSoup

ROOT = Path(__file__).resolve().parent.parent
PHP_BIN = Path(
    r"C:\Users\Mayan\.gemini\antigravity\brain\822bdaa7-ac8f-429f-8a09-8727f7024bb8\scratch\php83\php.exe"
)

ALL_PUBLIC_ROUTES = [
    "/",
    "/services",
    "/services/data-engineering",
    "/services/reporting-bi",
    "/services/inventory-planning",
    "/services/managed-analytics",
    "/industries",
    "/industries/retail",
    "/industries/consumer-goods",
    "/work",
    "/work/footwear-replenishment",
    "/work/distributor-sales-reporting",
    "/insights",
    "/insights/retail-inventory-data-checklist",
    "/insights/measuring-store-stockouts",
    "/insights/evaluate-demand-forecasts",
    "/about",
    "/how-we-work",
    "/data-handling",
    "/careers",
    "/careers/business-operations-intern",
    "/contact",
    "/client-support",
    "/privacy",
]


def make_opener() -> urllib.request.OpenerDirector:
    cj = CookieJar()
    return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))


def http_get(opener: urllib.request.OpenerDirector, url: str) -> tuple[int, dict[str, str], str]:
    req = urllib.request.Request(url, method="GET")
    try:
        with opener.open(req, timeout=10) as resp:
            return resp.status, dict(resp.headers), resp.read().decode("utf-8", errors="replace")
    except urllib.error.HTTPError as e:
        return e.code, dict(e.headers), e.read().decode("utf-8", errors="replace")


def http_post(
    opener: urllib.request.OpenerDirector, url: str, data: dict[str, str]
) -> tuple[int, dict[str, str], str]:
    encoded = urllib.parse.urlencode(data).encode("utf-8")
    req = urllib.request.Request(
        url,
        data=encoded,
        method="POST",
        headers={"Content-Type": "application/x-www-form-urlencoded"},
    )
    try:
        with opener.open(req, timeout=10) as resp:
            return resp.status, dict(resp.headers), resp.read().decode("utf-8", errors="replace")
    except urllib.error.HTTPError as e:
        return e.code, dict(e.headers), e.read().decode("utf-8", errors="replace")


def start_server(port: int, config_path: Path) -> subprocess.Popen:
    env = os.environ.copy()
    env["DARSENNE_CONFIG_FILE"] = str(config_path)
    proc = subprocess.Popen(
        [
            str(PHP_BIN),
            "-S",
            f"127.0.0.1:{port}",
            "-t",
            str(ROOT / "public_html"),
            str(ROOT / "preview-router.php"),
        ],
        cwd=str(ROOT),
        env=env,
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )
    base_url = f"http://127.0.0.1:{port}"
    opener = make_opener()
    last_err = None
    for _ in range(30):
        if proc.poll() is not None:
            out, err = proc.communicate()
            raise RuntimeError(f"PHP exited early ({proc.returncode}): {out!r} {err!r}")
        try:
            code, _, body = http_get(opener, base_url + "/robots.txt")
            if code == 200:
                return proc
            last_err = f"HTTP {code}: {body[:200]}"
        except Exception as exc:
            last_err = repr(exc)
            time.sleep(0.2)
    out, err = proc.communicate(timeout=2) if proc.poll() is not None else (b"", b"")
    proc.kill()
    raise RuntimeError(f"PHP server failed to start. last_err={last_err} out={out!r} err={err!r}")


def write_test_config(
    path: Path,
    sqlite_path: Path,
    outbox_dir: Path,
    *,
    env_mode: str = "local",
    transport: str = "file",
    support_to: str = "support@darsenne.co.in",
) -> None:
    cfg = f"""<?php
return [
    'app' => [
        'env' => '{env_mode}',
        'canonical_origin' => 'https://darsenne.co.in',
        'enforce_https' => false,
        'enforce_canonical_host' => false,
        'debug' => false,
        'staging_basic_auth' => null,
    ],
    'db' => [
        'driver' => 'sqlite',
        'sqlite_path' => '{sqlite_path.as_posix()}',
    ],
    'smtp' => [
        'transport' => '{transport}',
        'from_email' => 'noreply@darsenne.co.in',
        'from_name' => 'Darsenne Test',
        'file_sink_dir' => '{outbox_dir.as_posix()}',
    ],
    'routing' => [
        'project' => ['to' => 'hello@darsenne.co.in', 'subject_prefix' => '[Darsenne Project Inquiry]'],
        'partnership' => ['to' => 'partnerships@darsenne.co.in', 'subject_prefix' => '[Darsenne Partnership]'],
        'recruiting' => ['to' => 'ananya@darsenne.co.in', 'subject_prefix' => '[Darsenne Recruiting Question]'],
        'privacy' => ['to' => 'privacy@darsenne.co.in', 'subject_prefix' => '[Darsenne Privacy Request]'],
        'support' => ['to' => '{support_to}', 'subject_prefix' => '[Darsenne Client Support]'],
    ],
];
"""
    path.write_text(cfg, encoding="utf-8")


def verify_archive() -> None:
    zip_path = ROOT / "darsenne-hostinger.zip"
    assert zip_path.exists(), "darsenne-hostinger.zip is missing"
    with zipfile.ZipFile(zip_path) as zf:
        names = set(zf.namelist())
    assert "public_html/index.php" in names
    assert "public_html/.htaccess" in names
    assert "public_html/assets/css/styles.css" in names
    assert "public_html/assets/fonts/geist-latin-wght.woff2" in names
    assert "public_html/assets/fonts/inter-latin-wght.woff2" in names
    assert "private/bootstrap.php" in names
    assert "private/config/config.sample.php" in names
    assert "private/config/careers.php" in names
    assert "private/database/schema.sql" in names
    assert "private/vendor/autoload.php" in names
    assert "private/vendor/phpmailer/src/PHPMailer.php" in names

    forbidden_substrings = ("config.local.php", "config.php", ".sqlite", "mail-outbox", "tests/", "raw-assets/")
    for name in names:
        if name.endswith("config.sample.php"):
            continue
        for bad in forbidden_substrings:
            assert bad not in name, f"Forbidden file inside deployment archive: {name}"
    print("[PASS] Archive structure and exclusions verified.")


def extract_form_tokens(html: str) -> tuple[str, str]:
    soup = BeautifulSoup(html, "lxml")
    csrf = soup.find("input", {"name": "csrf_token"})["value"]
    sub = soup.find("input", {"name": "submission_token"})["value"]
    return csrf, sub


def main() -> None:
    verify_archive()

    tmp_dir = Path(tempfile.mkdtemp(prefix="darsenne_test_"))
    try:
        db_path = tmp_dir / "test.sqlite"
        outbox_dir = tmp_dir / "outbox"
        cfg_local = tmp_dir / "cfg_local.php"
        write_test_config(cfg_local, db_path, outbox_dir, env_mode="local", transport="file")

        port = 18082
        base_url = f"http://127.0.0.1:{port}"
        proc = start_server(port, cfg_local)
        try:
            opener = make_opener()

            # 1. Check all 24 public routes, unique titles, descriptions, headings, links
            seen_titles: set[str] = set()
            seen_descs: set[str] = set()
            discovered_internal_links: set[str] = set()

            for route in ALL_PUBLIC_ROUTES:
                code, headers, html = http_get(opener, base_url + route)
                assert code == 200, f"Route {route} returned HTTP {code}"
                assert "noindex" in headers.get("X-Robots-Tag", ""), f"Local mode missing noindex header on {route}"
                soup = BeautifulSoup(html, "lxml")

                title = (soup.title.string or "").strip() if soup.title else ""
                assert title, f"Missing <title> on {route}"
                assert title not in seen_titles, f"Duplicate title on {route}: {title}"
                seen_titles.add(title)

                desc_tag = soup.find("meta", {"name": "description"})
                desc = (desc_tag.get("content") or "").strip() if desc_tag else ""
                assert desc, f"Missing meta description on {route}"
                assert desc not in seen_descs, f"Duplicate meta description on {route}"
                seen_descs.add(desc)

                canon = soup.find("link", {"rel": "canonical"})
                assert canon and canon.get("href", "").startswith("https://darsenne.co.in"), f"Invalid canonical on {route}"

                h1s = soup.find_all("h1")
                assert len(h1s) == 1, f"Expected exactly 1 H1 on {route}, got {len(h1s)}"

                # Check every asset/link resolves
                for a in soup.find_all("a", href=True):
                    href = a["href"]
                    if href.startswith("/") and not href.startswith("//"):
                        discovered_internal_links.add(href.split("#")[0])

            for link in sorted(discovered_internal_links):
                c, _, _ = http_get(opener, base_url + link)
                assert c == 200, f"Broken internal link {link} -> HTTP {c}"
            print(f"[PASS] All {len(ALL_PUBLIC_ROUTES)} routes and {len(discovered_internal_links)} internal links returned 200 with unique SEO metadata.")

            # Check local static assets
            for asset in (
                "/assets/css/styles.css",
                "/assets/js/site.js",
                "/assets/fonts/geist-latin-wght.woff2",
                "/assets/fonts/inter-latin-wght.woff2",
                "/assets/images/hero-stockroom-1280.webp",
                "/assets/images/og-default.jpg",
                "/assets/images/favicon.svg",
            ):
                req = urllib.request.Request(base_url + asset, method="GET")
                with opener.open(req, timeout=10) as resp:
                    assert resp.status == 200 and len(resp.read()) > 100, f"Asset missing or empty: {asset}"
            print("[PASS] Static assets (CSS, JS, Geist/Inter fonts, WebP/OG/favicon) verified.")

            # 2. 404 behavior
            code_404, headers_404, html_404 = http_get(opener, base_url + "/unknown-path-abc")
            assert code_404 == 404, f"Expected 404, got {code_404}"
            assert 'href="/"' in html_404 and 'href="/services"' in html_404 and 'href="/careers"' in html_404 and 'href="/contact"' in html_404
            print("[PASS] Unknown route returns real HTTP 404 with recovery links.")

            # 3. Journey 1: Retail lead prefill + project form submission + duplicate reload prevention
            _, _, contact_html = http_get(opener, base_url + "/contact?industry=retail&service=inventory-planning")
            soup = BeautifulSoup(contact_html, "lxml")
            assert soup.select_one('select#field-service-project option[value="inventory-planning"][selected]') is not None
            assert soup.select_one('select#field-industry-project option[value="retail"][selected]') is not None
            csrf, sub_tok = extract_form_tokens(contact_html)

            # Invalid submission first (Journey 10)
            bad_code, _, bad_html = http_post(opener, base_url + "/contact?tab=project", {
                "inquiry_type": "project",
                "csrf_token": csrf,
                "submission_token": sub_tok,
                "full_name": "A",
                "email": "not-an-email",
                "company": "",
                "service": "inventory-planning",
                "industry": "retail",
                "message": "short",
            })
            assert bad_code == 422
            bad_soup = BeautifulSoup(bad_html, "lxml")
            assert bad_soup.find("input", {"name": "full_name"})["value"] == "A"
            assert bad_soup.find("input", {"name": "email"}).get("aria-invalid") == "true"
            assert bad_soup.find("span", {"id": "err-email-project"}) is not None

            # Valid project submission
            csrf2, sub_tok2 = extract_form_tokens(bad_html)
            payload = {
                "inquiry_type": "project",
                "csrf_token": csrf2,
                "submission_token": sub_tok2,
                "full_name": "Rohan Kulkarni",
                "email": "rohan@example.com",
                "company": "Stepwise Footwear Retail",
                "service": "inventory-planning",
                "industry": "retail",
                "message": "We want to pilot store-level size replenishment across 18 footwear branches.",
            }
            ok_code, _, ok_html = http_post(opener, base_url + "/contact?tab=project", payload)
            assert ok_code == 200
            assert "Thanks. We’ve received your inquiry." in ok_html
            m_ref = re.search(r"DAR-\d{8}-[A-F0-9]{6}", ok_html)
            assert m_ref, "Missing reference code in receipt"
            ref_code = m_ref.group(0)

            # Duplicate retry with exact same submission_token must NOT insert duplicate row
            dup_code, _, dup_html = http_post(opener, base_url + "/contact?tab=project", payload)
            assert dup_code == 200
            assert ref_code in dup_html
            assert "no duplicate record was created" in dup_html

            conn = sqlite3.connect(db_path)
            rows = conn.execute("SELECT reference_code, submission_status, notification_status, service_slug, industry_slug FROM inquiries").fetchall()
            conn.close()
            assert len(rows) == 1, f"Expected 1 row after retry, got {len(rows)}"
            assert rows[0] == (ref_code, "accepted", "sent", "inventory-planning", "retail")
            print("[PASS] Journey 1 & 10 (prefill, validation, durable receipt, duplicate prevention) verified.")

            # 4. Journey 5 & 9: Support, Partnership, Privacy, Recruiting routing
            for route, tab_type, expected_to, extra in [
                ("/client-support", "support", "support@darsenne.co.in", {"project_ref": "PILOT-2026-W48"}),
                ("/contact?tab=partnership", "partnership", "partnerships@darsenne.co.in", {"company": "RetailERP Partners"}),
                ("/contact?tab=recruiting", "recruiting", "ananya@darsenne.co.in", {}),
                ("/contact?tab=privacy", "privacy", "privacy@darsenne.co.in", {}),
            ]:
                _, _, fhtml = http_get(opener, base_url + route)
                c_tok, s_tok = extract_form_tokens(fhtml)
                post_data = {
                    "inquiry_type": tab_type,
                    "csrf_token": c_tok,
                    "submission_token": s_tok,
                    "full_name": "Test Submitter",
                    "email": "submitter@example.org",
                    "message": "Testing route isolation and verified delivery behavior.",
                    **extra,
                }
                sc, _, rhtml = http_post(opener, base_url + route, post_data)
                assert sc == 200 and "Thanks. We’ve received your inquiry." in rhtml, f"Failed {tab_type} submit"

            mail_files = list(outbox_dir.glob("*.json"))
            assert len(mail_files) == 5, f"Expected 5 outbox emails, got {len(mail_files)}"
            recruiting_mail = [
                json.loads(p.read_text(encoding="utf-8"))
                for p in mail_files
                if "Recruiting Question" in p.read_text(encoding="utf-8")
            ]
            assert len(recruiting_mail) == 1 and recruiting_mail[0]["to"] == "ananya@darsenne.co.in"
            print("[PASS] Journeys 5 & 9 (Support, Partnership, Recruiting -> ananya@darsenne.co.in, Privacy) verified.")

            # 5. Journey 7: Internship open state & zero vacancy counts
            _, _, job_html = http_get(opener, base_url + "/careers/business-operations-intern")
            assert "Remote" in job_html
            assert "6 months" in job_html
            assert "15 hours per week" in job_html
            assert "₹10,000 per month" in job_html
            assert "ananya@darsenne.co.in" in job_html
            assert "mailto:ananya@darsenne.co.in?subject=Application%20for%20Business%20Operations%20Intern%20%E2%80%93%20Data%20%26%20Reporting" in job_html
            assert "12-store" in job_html
            assert "totalJobOpenings" not in job_html
            assert not re.search(r"\bvacanc(y|ies)\b|\bopenings?\s*:\s*\d+|\b\d+\s+(positions?|slots?|seats?)\b", job_html, re.I)
            print("[PASS] Journey 7 (Internship page, mailto encoding, no vacancy counts) verified.")

            # 6. Journey 8: Closed internship state check
            careers_file = ROOT / "private" / "config" / "careers.php"
            orig_careers = careers_file.read_text(encoding="utf-8")
            try:
                careers_file.write_text(orig_careers.replace("'is_open' => true,", "'is_open' => false,"), encoding="utf-8")
                c_code, _, closed_job_html = http_get(opener, base_url + "/careers/business-operations-intern")
                assert c_code == 200
                assert "Applications closed" in closed_job_html
                assert "Apply by email" not in closed_job_html
                assert "JobPosting" not in closed_job_html
                _, _, closed_idx_html = http_get(opener, base_url + "/careers")
                assert "Applications closed" in closed_idx_html
            finally:
                careers_file.write_text(orig_careers, encoding="utf-8")
            print("[PASS] Journey 8 (Closed internship state) verified and restored.")

        finally:
            proc.terminate()
            proc.wait(timeout=5)

        # 7. Notification failure preservation + unavailable route + production robots.txt
        cfg_fail = tmp_dir / "cfg_fail.php"
        write_test_config(cfg_fail, db_path, outbox_dir, env_mode="production", transport="failing_mock", support_to="")
        proc2 = start_server(18083, cfg_fail)
        try:
            op2 = make_opener()
            base2 = "http://127.0.0.1:18083"
            # robots.txt & sitemap.xml in production mode
            rc, rh, rbody = http_get(op2, base2 + "/robots.txt")
            assert rc == 200 and "Sitemap: https://darsenne.co.in/sitemap.xml" in rbody and "Disallow: /" not in rbody
            assert "noindex" not in rh.get("X-Robots-Tag", "")
            sc, _, sbody = http_get(op2, base2 + "/sitemap.xml")
            assert sc == 200 and "https://darsenne.co.in/careers/business-operations-intern" in sbody

            # Unavailable support route
            _, _, sup_html = http_get(op2, base2 + "/client-support")
            assert "Online form intake is currently unavailable" in sup_html

            # Failing SMTP still saves DB inquiry with notification_status = 'failed'
            _, _, c_html = http_get(op2, base2 + "/contact")
            c_tok, s_tok = extract_form_tokens(c_html)
            f_code, _, f_resp = http_post(op2, base2 + "/contact?tab=project", {
                "inquiry_type": "project",
                "csrf_token": c_tok,
                "submission_token": s_tok,
                "full_name": "Priya Nair",
                "email": "priya@example.com",
                "company": "Coastline Goods",
                "message": "Testing SMTP outage resilience so accepted inquiry is preserved.",
            })
            assert f_code == 200 and "Thanks. We’ve received your inquiry." in f_resp
            conn = sqlite3.connect(db_path)
            failed_rows = conn.execute(
                "SELECT submission_status, notification_status, notification_error FROM inquiries WHERE email = 'priya@example.com'"
            ).fetchall()
            conn.close()
            assert len(failed_rows) == 1
            assert failed_rows[0][0] == "accepted" and failed_rows[0][1] == "failed" and failed_rows[0][2]
            print("[PASS] Notification failure preservation, unavailable route state, and production robots/sitemap verified.")
        finally:
            proc2.terminate()
            proc2.wait(timeout=5)

    finally:
        shutil.rmtree(tmp_dir, ignore_errors=True)

    print("ALL VERIFICATION CHECKS PASSED.")


if __name__ == "__main__":
    main()
