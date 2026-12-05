"""Headless Microsoft Edge (Chromium CDP) layout, interaction, and screenshot inspector."""
from __future__ import annotations

import asyncio
import base64
import json
import os
import shutil
import subprocess
import tempfile
import time
import urllib.request
from pathlib import Path
import websockets

ROOT = Path(__file__).resolve().parent.parent
PHP_BIN = Path(
    r"C:\Users\Mayan\.gemini\antigravity\brain\822bdaa7-ac8f-429f-8a09-8727f7024bb8\scratch\php83\php.exe"
)
EDGE_BIN = Path(r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe")
SHOT_DIR = Path(
    r"C:\Users\Mayan\.gemini\antigravity\brain\822bdaa7-ac8f-429f-8a09-8727f7024bb8\scratch\screenshots"
)
SHOT_DIR.mkdir(parents=True, exist_ok=True)

PAGES = [
    ("home", "/"),
    ("service", "/services/inventory-planning"),
    ("work", "/work/footwear-replenishment"),
    ("contact", "/contact?industry=retail&service=inventory-planning"),
    ("job", "/careers/business-operations-intern"),
]

VIEWPORTS = [
    ("desktop", 1280, 800, False),
    ("mobile", 390, 844, True),
]


async def cdp_call(ws, msg_id: int, method: str, params: dict | None = None) -> dict:
    payload = {"id": msg_id, "method": method, "params": params or {}}
    await ws.send(json.dumps(payload))
    while True:
        raw = await ws.recv()
        data = json.loads(raw)
        if data.get("id") == msg_id:
            if "error" in data:
                raise RuntimeError(f"CDP error for {method}: {data['error']}")
            return data.get("result", {})


async def inspect_all(base_url: str, debug_port: int) -> None:
    targets = json.loads(
        urllib.request.urlopen(f"http://127.0.0.1:{debug_port}/json/list", timeout=5).read().decode("utf-8")
    )
    page_target = next((t for t in targets if t.get("type") == "page"), targets[0])
    ws_url = page_target["webSocketDebuggerUrl"]

    msg_id = 0
    async with websockets.connect(ws_url, max_size=20 * 1024 * 1024) as ws:
        msg_id += 1
        await cdp_call(ws, msg_id, "Page.enable")
        msg_id += 1
        await cdp_call(ws, msg_id, "Runtime.enable")

        for vp_name, width, height, is_mobile in VIEWPORTS:
            msg_id += 1
            await cdp_call(
                ws,
                msg_id,
                "Emulation.setDeviceMetricsOverride",
                {
                    "width": width,
                    "height": height,
                    "deviceScaleFactor": 1,
                    "mobile": is_mobile,
                },
            )

            for slug, path in PAGES:
                msg_id += 1
                await cdp_call(ws, msg_id, "Page.navigate", {"url": base_url + path})
                await asyncio.sleep(0.7)

                msg_id += 1
                eval_res = await cdp_call(
                    ws,
                    msg_id,
                    "Runtime.evaluate",
                    {
                        "expression": """(() => {
                            const doc = document.documentElement;
                            const h1 = document.querySelector('h1');
                            const toggle = document.querySelector('[data-mobile-toggle]');
                            const imgs = Array.from(document.querySelectorAll('img'));
                            return {
                                scrollWidth: doc.scrollWidth,
                                innerWidth: window.innerWidth,
                                hasJsClass: doc.classList.contains('js'),
                                h1Text: h1 ? h1.textContent.trim() : null,
                                h1Font: h1 ? getComputedStyle(h1).fontFamily : null,
                                bodyFont: getComputedStyle(document.body).fontFamily,
                                mobileToggleVisible: toggle ? getComputedStyle(toggle).display !== 'none' : false,
                                brokenImages: imgs.filter(i => !i.complete || i.naturalWidth === 0).map(i => i.src),
                            };
                        })()""",
                        "returnByValue": True,
                    },
                )
                metrics = eval_res["result"]["value"]
                assert metrics["scrollWidth"] <= metrics["innerWidth"], (
                    f"Horizontal overflow on {slug} ({vp_name}): {metrics}"
                )
                assert not metrics["brokenImages"], f"Broken images on {slug}: {metrics['brokenImages']}"
                assert metrics["hasJsClass"], f"Site JS did not initialize on {slug}"
                if is_mobile:
                    assert metrics["mobileToggleVisible"], f"Mobile toggle not visible on {slug}"

                # Test interactive mobile drawer open + Escape close on mobile home
                if is_mobile and slug == "home":
                    msg_id += 1
                    drawer_res = await cdp_call(
                        ws,
                        msg_id,
                        "Runtime.evaluate",
                        {
                            "expression": """(() => {
                                const btn = document.querySelector('[data-mobile-toggle]');
                                const drawer = document.getElementById('mobile-drawer');
                                btn.click();
                                const opened = drawer.classList.contains('is-open') && btn.getAttribute('aria-expanded') === 'true';
                                const closeBtn = drawer.querySelector('[data-mobile-close]');
                                const focusedClose = document.activeElement === closeBtn;
                                drawer.dispatchEvent(new KeyboardEvent('keydown', { key: 'Escape', bubbles: true }));
                                const closed = !drawer.classList.contains('is-open') && btn.getAttribute('aria-expanded') === 'false';
                                return { opened, focusedClose, closed };
                            })()""",
                            "returnByValue": True,
                        },
                    )
                    dr = drawer_res["result"]["value"]
                    assert dr["opened"] and dr["focusedClose"] and dr["closed"], f"Mobile drawer focus/Escape check failed: {dr}"

                msg_id += 1
                shot = await cdp_call(ws, msg_id, "Page.captureScreenshot", {"format": "png"})
                shot_path = SHOT_DIR / f"{slug}_{vp_name}.png"
                shot_path.write_bytes(base64.b64decode(shot["data"]))
                print(
                    f"[PASS] {vp_name:7s} {slug:8s} width={metrics['scrollWidth']}/{metrics['innerWidth']} "
                    f"h1_font={metrics['h1Font']} shot={shot_path.name}"
                )


def main() -> None:
    tmp_dir = Path(tempfile.mkdtemp(prefix="darsenne_ui_"))
    sqlite_path = tmp_dir / "ui.sqlite"
    outbox = tmp_dir / "outbox"
    cfg_path = tmp_dir / "cfg.php"
    cfg_path.write_text(
        f"""<?php
return [
    'app' => ['env' => 'local', 'canonical_origin' => 'https://darsenne.co.in', 'enforce_https' => false, 'enforce_canonical_host' => false, 'debug' => false],
    'db' => ['driver' => 'sqlite', 'sqlite_path' => '{sqlite_path.as_posix()}'],
    'smtp' => ['transport' => 'file', 'file_sink_dir' => '{outbox.as_posix()}'],
    'routing' => [
        'project' => ['to' => 'hello@darsenne.co.in', 'subject_prefix' => '[Darsenne]'],
        'partnership' => ['to' => 'partnerships@darsenne.co.in', 'subject_prefix' => '[Darsenne]'],
        'recruiting' => ['to' => 'ananya@darsenne.co.in', 'subject_prefix' => '[Darsenne]'],
        'privacy' => ['to' => 'privacy@darsenne.co.in', 'subject_prefix' => '[Darsenne]'],
        'support' => ['to' => 'support@darsenne.co.in', 'subject_prefix' => '[Darsenne]'],
    ],
];
""",
        encoding="utf-8",
    )

    env = os.environ.copy()
    env["DARSENNE_CONFIG_FILE"] = str(cfg_path)
    php_port = 18086
    edge_port = 19222

    php_proc = subprocess.Popen(
        [str(PHP_BIN), "-S", f"127.0.0.1:{php_port}", "-t", str(ROOT / "public_html"), str(ROOT / "preview-router.php")],
        cwd=str(ROOT),
        env=env,
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )
    edge_user_dir = tmp_dir / "edge_profile"
    edge_proc = subprocess.Popen(
        [
            str(EDGE_BIN),
            "--headless",
            "--disable-gpu",
            f"--remote-debugging-port={edge_port}",
            f"--user-data-dir={edge_user_dir}",
            "--no-first-run",
            "--no-default-browser-check",
            "about:blank",
        ],
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )

    try:
        for _ in range(30):
            try:
                urllib.request.urlopen(f"http://127.0.0.1:{edge_port}/json/version", timeout=1)
                break
            except Exception:
                time.sleep(0.25)

        asyncio.run(inspect_all(f"http://127.0.0.1:{php_port}", edge_port))
        print("ALL BROWSER LAYOUT & INTERACTION CHECKS PASSED.")
    finally:
        edge_proc.terminate()
        php_proc.terminate()
        edge_proc.wait(timeout=5)
        php_proc.wait(timeout=5)
        shutil.rmtree(tmp_dir, ignore_errors=True)


if __name__ == "__main__":
    main()
