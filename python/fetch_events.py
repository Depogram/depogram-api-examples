import sys

from config import depogram_post, print_json

events = []
after_id = 0

while True:
    request = {"action": "list", "limit": 100}
    if after_id > 0:
        request["after_id"] = after_id

    result = depogram_post("/api/v1/events", request)
    if not result.get("success"):
        print_json(result)
        sys.exit(1)

    events.extend(result["data"])
    after_id = result["next_after_id"]
    if not result["has_more"]:
        break

for event in events:
    product = event["payload"].get("external_product_id") or "-"
    print(f"{event['event_id']}\t{event['event_type']}\t{product}\t{event['created_at']}")

print(f"{len(events)} olay bekliyor.")
if events:
    ids = " ".join(str(event["event_id"]) for event in events)
    print(f"İşledikten sonra onaylayın: python python/ack_events.py {ids}")
