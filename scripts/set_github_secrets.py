"""
TheHindu.Club — GitHub Secrets & Variables Manager
===================================================
Automates setting encrypted secrets and variables in GitHub Actions
using the GitHub REST API and libsodium sealed-box encryption.
"""

import os
import sys
import base64
import requests
from nacl import encoding, public
import subprocess

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")
if hasattr(sys.stderr, "reconfigure"):
    sys.stderr.reconfigure(encoding="utf-8")

REPO = "tinyshark1/thehinduclub-portal"

def _get_token():
    token = os.environ.get("GITHUB_TOKEN")
    if token:
        return token
    try:
        proc = subprocess.run(
            ["git", "credential", "fill"],
            input="protocol=https\nhost=github.com\n",
            capture_output=True,
            text=True,
            check=True
        )
        for line in proc.stdout.splitlines():
            if line.startswith("password="):
                return line.split("=", 1)[1].strip()
    except Exception:
        pass
    return ""

TOKEN = _get_token()
HEADERS = {
    "Authorization": f"Bearer {TOKEN}",
    "Accept": "application/vnd.github+json",
    "User-Agent": "TheHinduClub-SecretsManager/1.0"
}


def set_secret(secret_name: str, secret_value: str) -> bool:
    """Encrypt and set a GitHub repository secret."""
    # 1. Fetch public key
    pk_url = f"https://api.github.com/repos/{REPO}/actions/secrets/public-key"
    r = requests.get(pk_url, headers=HEADERS)
    if r.status_code != 200:
        print(f"❌ Failed to get public key: {r.status_code} {r.text}")
        return False
    
    data = r.json()
    key_id = data["key_id"]
    public_key_b64 = data["key"]

    # 2. Encrypt value
    pk = public.PublicKey(public_key_b64.encode("utf-8"), encoding.Base64Encoder())
    box = public.SealedBox(pk)
    encrypted = box.encrypt(secret_value.strip().encode("utf-8"))
    encrypted_b64 = base64.b64encode(encrypted).decode("utf-8")

    # 3. Upload secret
    put_url = f"https://api.github.com/repos/{REPO}/actions/secrets/{secret_name}"
    put_res = requests.put(
        put_url,
        headers=HEADERS,
        json={"encrypted_value": encrypted_b64, "key_id": key_id}
    )
    if put_res.status_code in [201, 204]:
        print(f"✅ Secret '{secret_name}' successfully set on GitHub.")
        return True
    else:
        print(f"❌ Failed to set secret '{secret_name}': {put_res.status_code} {put_res.text}")
        return False


def set_variable(var_name: str, var_value: str) -> bool:
    """Set a repository variable (creates or updates)."""
    post_url = f"https://api.github.com/repos/{REPO}/actions/variables"
    r = requests.post(post_url, headers=HEADERS, json={"name": var_name, "value": var_value})
    if r.status_code == 201:
        print(f"✅ Variable '{var_name}' created on GitHub.")
        return True
    elif r.status_code == 409:
        # Already exists, update it
        patch_url = f"https://api.github.com/repos/{REPO}/actions/variables/{var_name}"
        r2 = requests.patch(patch_url, headers=HEADERS, json={"value": var_value})
        if r2.status_code == 204:
            print(f"✅ Variable '{var_name}' updated on GitHub.")
            return True
    print(f"⚠️ Variable '{var_name}' response: {r.status_code} {r.text}")
    return False


if __name__ == "__main__":
    if len(sys.argv) == 3:
        name = sys.argv[1]
        val = sys.argv[2]
        set_secret(name, val)
    else:
        print("Usage: python set_github_secrets.py <SECRET_NAME> <VALUE>")
