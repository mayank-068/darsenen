"""Build the clean Hostinger deployment archive `darsenne-hostinger.zip`."""
from pathlib import Path
import zipfile

ROOT = Path(__file__).resolve().parent
ARCHIVE_PATH = ROOT / "darsenne-hostinger.zip"

EXCLUDED_NAMES = {
    ".DS_Store",
    "Thumbs.db",
    "config.php",
    "config.local.php",
    "local-preview.sqlite",
}

EXCLUDED_PREFIXES = (
    "private/storage/mail-outbox",
    "private/storage/test-",
)


def should_include(rel_posix: str) -> bool:
    name = rel_posix.rsplit("/", 1)[-1]
    if name in EXCLUDED_NAMES:
        return False
    if name.endswith(".sqlite") or name.endswith(".sqlite-journal") or name.endswith(".bak"):
        return False
    for prefix in EXCLUDED_PREFIXES:
        if rel_posix.startswith(prefix):
            return False
    return True


def main() -> None:
    if ARCHIVE_PATH.exists():
        ARCHIVE_PATH.unlink()

    count = 0
    with zipfile.ZipFile(ARCHIVE_PATH, "w", compression=zipfile.ZIP_DEFLATED, compresslevel=9) as zf:
        for top_dir in ("public_html", "private"):
            base = ROOT / top_dir
            for path in sorted(base.rglob("*")):
                if path.is_dir():
                    continue
                rel = path.relative_to(ROOT).as_posix()
                if not should_include(rel):
                    continue
                zf.write(path, arcname=rel)
                count += 1

    print(f"Created {ARCHIVE_PATH} with {count} files ({ARCHIVE_PATH.stat().st_size} bytes)")


if __name__ == "__main__":
    main()
