from config import depogram_post, print_json

products = [
    {
        "external_id": "101",
        "name": "Turkuaz Yüzük 6",
        "code": "TRK-006",
        "barcode": "8690000000016",
        "status": 1,
    },
    {
        "external_id": "102",
        "name": "Turkuaz Yüzük 7",
        "code": "TRK-007",
        "status": 1,
    },
]

result = depogram_post("/api/v1/products", {"products": products})
print_json(result)

for error in result.get("data", {}).get("error_details", []):
    print(f"Aktarılamadı: {error['external_id']} - {error['error']}")
