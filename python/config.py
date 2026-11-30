import json
import sys
import urllib.error
import urllib.request

sys.stdout.reconfigure(encoding="utf-8")

DEPOGRAM_BASE_URL = "https://depogram.com"
DEPOGRAM_COMPANY_ID = "DPG-XXXXXXXXXXXX"
DEPOGRAM_API_KEY = "API_ANAHTARINIZ"
DEPOGRAM_WEBHOOK_SECRET = "IMZA_ANAHTARINIZ"


def depogram_post(path, payload=None):
    request = urllib.request.Request(
        DEPOGRAM_BASE_URL.rstrip("/") + path,
        data=json.dumps(payload or {}, ensure_ascii=False).encode("utf-8"),
        method="POST",
        headers={
            "Content-Type": "application/json; charset=utf-8",
            "Accept": "application/json",
            "Authorization": f"Bearer {DEPOGRAM_API_KEY}",
            "X-Depogram-Company-Id": DEPOGRAM_COMPANY_ID,
        },
    )

    try:
        with urllib.request.urlopen(request, timeout=30) as response:
            status, body = response.status, response.read().decode("utf-8")
    except urllib.error.HTTPError as error:
        status, body = error.code, error.read().decode("utf-8")
    except urllib.error.URLError as error:
        return {"success": False, "error": str(error.reason), "http_code": 0}

    try:
        data = json.loads(body)
    except ValueError:
        return {"success": False, "error": "JSON olmayan yanıt", "http_code": status, "body": body}

    data["http_code"] = status
    return data


def print_json(data):
    print(json.dumps(data, ensure_ascii=False, indent=2))
