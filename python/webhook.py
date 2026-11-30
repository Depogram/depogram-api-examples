import hashlib
import hmac
import json
import time
from datetime import datetime
from http.server import BaseHTTPRequestHandler, HTTPServer

from config import DEPOGRAM_WEBHOOK_SECRET


def valid_signature(body, timestamp, signature):
    message = f"{timestamp}.".encode("utf-8") + body
    expected = "sha256=" + hmac.new(DEPOGRAM_WEBHOOK_SECRET.encode("utf-8"), message, hashlib.sha256).hexdigest()
    try:
        fresh = abs(time.time() - int(timestamp)) <= 300
    except (TypeError, ValueError):
        return False
    return fresh and hmac.compare_digest(expected, signature or "")


def describe(event):
    payload = event.get("payload", {})
    event_type = event.get("event_type")

    if event_type == "assign_rfid":
        return f"Etiket: {payload['external_product_id']} => {payload['rfid_code']}"
    if event_type == "sales":
        return f"Satış: {payload['external_product_id']}"
    if event_type == "counts":
        found = sum(1 for item in payload["items"] if item["external_product_id"] is not None)
        return f"Sayım {payload['session_id']} ({payload['part']}/{payload['parts']}): {found} ürün"
    return f"{event_type}: {payload.get('external_product_id', '')}"


class WebhookHandler(BaseHTTPRequestHandler):
    def do_POST(self):
        body = self.rfile.read(int(self.headers.get("Content-Length", 0)))
        timestamp = self.headers.get("X-Depogram-Timestamp")
        signature = self.headers.get("X-Depogram-Signature")

        if not valid_signature(body, timestamp, signature):
            self.send_response(401)
            self.end_headers()
            return

        event = json.loads(body)
        with open("webhook.log", "a", encoding="utf-8") as log:
            log.write(f"{datetime.now().isoformat()} #{event['event_id']} {describe(event)}\n")

        self.send_response(200)
        self.end_headers()
        self.wfile.write(b"ok")


print("http://localhost:8080 dinleniyor")
HTTPServer(("0.0.0.0", 8080), WebhookHandler).serve_forever()
