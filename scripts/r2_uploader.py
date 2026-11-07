"""
Cloudflare R2 PDF & Asset Uploader for The Hindu Club (scripts/r2_uploader.py)
=============================================================================
Provides AWS SigV4 server-side signing and S3-compatible PUT requests to
upload PDFs to Cloudflare R2 object storage.
Serves uploaded assets through https://cdn.thehindu.club/ with zero egress fees.

Standing Rule:
Every PDF the site produces (monthly digests, official exam notices, study plans,
PYQ compendiums) must upload to Cloudflare R2 — never into wp-content/uploads.

Zero-Credential Safe:
If R2 credentials are not set in the environment, functions gracefully log
informational notices and return None without crashing or failing pipelines.
"""

import os
import hmac
import hashlib
from datetime import datetime, timezone
from pathlib import Path
from typing import Optional, Union
from urllib.parse import quote, urlparse
import requests


REQUIRED_R2_BUCKET = "thehinduclub-assets"


def check_bucket_guard(bucket: Optional[str] = None) -> str:
    """
    Bucket guard: refuses to run unless the bucket is exactly 'thehinduclub-assets'.
    Raises ValueError if bucket is anything else.
    """
    if bucket is None:
        cfg = get_r2_config()
        bucket = cfg.get("bucket", "")
    if bucket != REQUIRED_R2_BUCKET:
        raise ValueError(
            f"Invalid R2 bucket '{bucket}'. Refusing to run: bucket must be exactly '{REQUIRED_R2_BUCKET}'."
        )
    return bucket


def get_r2_config() -> dict:
    """Retrieve R2 configuration from environment variables."""
    access_key = os.environ.get("R2_ACCESS_KEY_ID", "").strip()
    secret_key = os.environ.get("R2_SECRET_ACCESS_KEY", "").strip()
    bucket = os.environ.get("R2_BUCKET", REQUIRED_R2_BUCKET).strip()
    public_url = os.environ.get("R2_PUBLIC_URL", "https://cdn.thehindu.club").strip().rstrip("/")

    endpoint = os.environ.get("R2_ENDPOINT", "").strip().rstrip("/")
    if not endpoint:
        account_id = os.environ.get("R2_ACCOUNT_ID", "").strip()
        if account_id:
            endpoint = f"https://{account_id}.r2.cloudflarestorage.com"

    return {
        "access_key": access_key,
        "secret_key": secret_key,
        "bucket": bucket,
        "public_url": public_url,
        "endpoint": endpoint,
    }


def is_r2_configured() -> bool:
    """Check whether Cloudflare R2 credentials are fully configured."""
    cfg = get_r2_config()
    if cfg["bucket"] != REQUIRED_R2_BUCKET:
        return False
    return bool(cfg["access_key"] and cfg["secret_key"] and cfg["bucket"] and cfg["endpoint"])


def _sign(key: bytes, msg: str) -> bytes:
    """HMAC-SHA256 helper."""
    return hmac.new(key, msg.encode("utf-8"), hashlib.sha256).digest()


def _get_signature_key(key: str, date_stamp: str, region_name: str, service_name: str) -> bytes:
    """Derive AWS SigV4 signing key."""
    k_date = _sign(("AWS4" + key).encode("utf-8"), date_stamp)
    k_region = _sign(k_date, region_name)
    k_service = _sign(k_region, service_name)
    k_signing = _sign(k_service, "aws4_request")
    return k_signing


def sign_sigv4_put(
    cfg: dict,
    canonical_uri: str,
    payload: bytes,
    content_type: str = "application/pdf",
    dt: Optional[datetime] = None,
) -> dict:
    """Generate AWS Signature Version 4 headers for S3 PUT request."""
    if dt is None:
        dt = datetime.now(timezone.utc)

    amz_date = dt.strftime("%Y%m%dT%H%M%SZ")
    date_stamp = dt.strftime("%Y%m%d")
    region = "auto"
    service = "s3"

    parsed_endpoint = urlparse(cfg["endpoint"])
    host = parsed_endpoint.netloc

    payload_hash = hashlib.sha256(payload).hexdigest()

    # Canonical headers (must be sorted lowercase)
    canonical_headers = {
        "content-type": content_type,
        "host": host.lower(),
        "x-amz-content-sha256": payload_hash,
        "x-amz-date": amz_date,
    }

    signed_headers_list = sorted(canonical_headers.keys())
    signed_headers = ";".join(signed_headers_list)
    canonical_headers_str = "".join(f"{h}:{canonical_headers[h]}\n" for h in signed_headers_list)

    canonical_request = (
        f"PUT\n"
        f"{canonical_uri}\n"
        f"\n"
        f"{canonical_headers_str}\n"
        f"{signed_headers}\n"
        f"{payload_hash}"
    )

    credential_scope = f"{date_stamp}/{region}/{service}/aws4_request"
    string_to_sign = (
        f"AWS4-HMAC-SHA256\n"
        f"{amz_date}\n"
        f"{credential_scope}\n"
        f"{hashlib.sha256(canonical_request.encode('utf-8')).hexdigest()}"
    )

    signing_key = _get_signature_key(cfg["secret_key"], date_stamp, region, service)
    signature = hmac.new(signing_key, string_to_sign.encode("utf-8"), hashlib.sha256).hexdigest()

    auth_header = (
        f"AWS4-HMAC-SHA256 Credential={cfg['access_key']}/{credential_scope}, "
        f"SignedHeaders={signed_headers}, Signature={signature}"
    )

    headers = dict(canonical_headers)
    headers["Authorization"] = auth_header
    return headers


def register_in_r2_manifest(destination_key: str) -> None:
    """
    Register a newly verified R2 key into theme/thehinduclub-v25/inc/r2-manifest.php
    so frontend verified PDF buttons only render for files that exist.
    """
    manifest_path = Path(__file__).resolve().parent.parent / "theme" / "thehinduclub-v25" / "inc" / "r2-manifest.php"
    if not manifest_path.exists():
        return
    try:
        content = manifest_path.read_text(encoding="utf-8")
        clean_key = destination_key.strip().lstrip("/")
        if f"'{clean_key}'" in content or f'"{clean_key}"' in content:
            return
        needle = "$static_manifest = array("
        if needle in content:
            replacement = f"{needle}\n            '{clean_key}',"
            content = content.replace(needle, replacement, 1)
            manifest_path.write_text(content, encoding="utf-8")
            print(f"[R2 Uploader] Registered '{clean_key}' in R2 manifest.")
    except Exception as ex:
        print(f"[R2 Uploader] Warning: Could not register key in R2 manifest: {ex}")


def upload_pdf_to_r2(
    file_path_or_bytes: Union[str, Path, bytes],
    destination_key: Optional[str] = None,
    timeout: int = 30,
) -> Optional[str]:
    """
    Upload a PDF document to Cloudflare R2 and return its public CDN URL.

    Parameters:
        file_path_or_bytes: Local file path (str/Path) or raw PDF bytes.
        destination_key: Object key in bucket, e.g. 'pdfs/TheHinduClub_Monthly_Digest_November_2026.pdf'.
        timeout: HTTP request timeout in seconds (default 30).

    Returns:
        Public CDN URL (e.g. 'https://cdn.thehindu.club/pdfs/...') on success,
        or None if R2 is unconfigured or upload fails.
    """
    # Bucket guard: strictly refuse to run unless bucket is exactly thehinduclub-assets
    cfg = get_r2_config()
    check_bucket_guard(cfg["bucket"])

    if not is_r2_configured():
        print("[R2 Uploader] Cloudflare R2 credentials not configured in environment. Skipping R2 upload.")
        return None

    # Load and validate content
    if isinstance(file_path_or_bytes, (str, Path)):
        p = Path(file_path_or_bytes)
        if not p.is_file():
            print(f"[R2 Uploader] Error: File does not exist: {p}")
            return None
        content = p.read_bytes()
        if destination_key is None:
            destination_key = f"pdfs/{p.name}"
    else:
        content = file_path_or_bytes
        if destination_key is None:
            destination_key = f"pdfs/document-{int(datetime.now().timestamp())}.pdf"

    if not content:
        print("[R2 Uploader] Error: Cannot upload empty content.")
        return None

    # Strict PDF validation: check %PDF- magic signature
    if not content.startswith(b"%PDF-"):
        print("[R2 Uploader] Error: Content is not a valid PDF document (missing %PDF- signature).")
        return None

    # Sanitize destination key (prevent traversal)
    clean_key = destination_key.replace("\\", "/").lstrip("/")
    if ".." in clean_key:
        print(f"[R2 Uploader] Error: Path traversal sequences detected in key '{clean_key}'.")
        return None

    if not clean_key.lower().endswith(".pdf"):
        clean_key += ".pdf"

    cfg = get_r2_config()
    bucket = cfg["bucket"]

    # Canonical URI: /{bucket}/{clean_key}
    parts = clean_key.split("/")
    encoded_key = "/".join(quote(part) for part in parts)
    canonical_uri = f"/{quote(bucket)}/{encoded_key}"
    request_url = f"{cfg['endpoint']}{canonical_uri}"

    try:
        headers = sign_sigv4_put(cfg, canonical_uri, content, content_type="application/pdf")
        resp = requests.put(request_url, data=content, headers=headers, timeout=timeout)

        if 200 <= resp.status_code < 300:
            cdn_url = f"{cfg['public_url']}/{clean_key}"
            print(f"[R2 Uploader] ✅ Uploaded to R2: {cdn_url}")
            register_in_r2_manifest(clean_key)
            return cdn_url
        else:
            print(f"[R2 Uploader] ❌ Upload failed with HTTP {resp.status_code}: {resp.text[:200]}")
            return None
    except Exception as e:
        print(f"[R2 Uploader] ❌ Exception during R2 upload: {e}")
        return None
