import sys

from config import depogram_post, print_json

ids = [int(value) for value in sys.argv[1:] if value.isdigit() and int(value) > 0]
if not ids:
    print("Kullanım: python python/ack_events.py 12 13 14")
    sys.exit(1)

for start in range(0, len(ids), 100):
    print_json(depogram_post("/api/v1/events", {"action": "ack", "event_ids": ids[start:start + 100]}))
