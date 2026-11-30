# Depogram API kılavuzu

Adres: `https://depogram.com/api/v1`

İstek ve yanıt gövdeleri JSON'dur.

## Kimlik doğrulama

Her istekte şu başlıklar gönderilir:

```http
Authorization: Bearer API_ANAHTARINIZ
X-Depogram-Company-Id: DPG-XXXXXXXXXXXX
Content-Type: application/json; charset=utf-8
```

İsterseniz `X-Request-Id` başlığıyla kendi istek numaranızı gönderebilirsiniz (en fazla 80 karakter, harf, rakam ve `. _ : -`). Gönderilmezse Depogram üretir. Her yanıtta `X-Request-Id` döner; destek isterken bu numarayı iletin.

Yeni anahtar oluşturulduğunda eski anahtar 24 saat daha çalışır. Bu sürede sisteminizdeki anahtarı değiştirin.

## Sınırlar

- Dakikada en fazla 120 istek. Aşılırsa `429` döner; biraz bekleyip tekrar deneyin.
- Bir istekte en fazla 500 ürün.
- Olay listesinde sayfa başına en fazla 100 olay, bir onayda en fazla 100 olay.

## Hatalar

Hatalı isteklerde yanıt şu biçimdedir:

```json
{"success": false, "error": "API key gecersiz"}
```

| Kod | Ne zaman |
|-----|----------|
| 400 | Eksik ya da hatalı alan, firma kimliği yok |
| 401 | `Authorization` başlığı yok ya da anahtar biçimi bozuk |
| 403 | Anahtar yanlış, entegrasyon kapalı, firma pasif, abonelik bitmiş ya da uç nokta bu hesap türünde kullanılamıyor |
| 405 | Olay onayı GET ile gönderilmiş |
| 429 | İstek sınırı aşıldı |

## Bağlantı testi

```http
POST /api/v1/ping
```

```json
{"success": true, "data": {"company_id": "DPG-XXXXXXXXXXXX", "time": "2026-12-01T10:15:00+03:00"}}
```

## Ürün gönderme

```http
POST /api/v1/products
```

```json
{
  "products": [
    {
      "external_id": "101",
      "name": "Turkuaz Yüzük 6",
      "code": "TRK-006",
      "barcode": "8690000000016",
      "image_url": "https://ornek.com/urun/101.jpg",
      "status": 1
    },
    {
      "external_id": "102",
      "name": "Turkuaz Yüzük 7",
      "code": "TRK-007",
      "rfid": "E28011700000020C5A2B1C3D"
    }
  ]
}
```

| Alan | Açıklama |
|------|----------|
| `external_id` | Ürünün sizin sisteminizdeki kimliği. Zorunlu, en fazla 120 karakter. |
| `name` | Ürün adı. Zorunlu, en fazla 255 karakter. |
| `code` | Ürün kodu. |
| `barcode` | Barkod. Terminalde *Ürün Sorgula* ile aranır. |
| `image_url` | `http://` ya da `https://` ile başlayan görsel adresi. |
| `rfid` | Ürüne bağlı RFID etiketi. |
| `clear_rfid` | `true` gönderilirse ürünün etiketi kaldırılır. `rfid` ile birlikte gönderilemez. |
| `status` | `1` aktif, `0` pasif, `2` satıldı. Yeni üründe gönderilmezse `1` olur. |

Kurallar:

- Aynı `external_id` ile tekrar gönderilen ürün güncellenir. Gönderilmeyen alanlar değişmez.
- Boş `rfid` mevcut etiketi silmez. Terminalde tanımlanmış bir etiket bu yüzden kaybolmaz. Etiketi kaldırmak için `clear_rfid` kullanın.
- Bir etiket aynı anda tek ürüne bağlı olabilir. Etiketi başka ürüne taşıyacaksanız önce eski üründe `clear_rfid` gönderin. İkisi aynı istekte olabilir; eski ürün listede önce gelsin.
- Terminal yalnızca aktif (`1`) ürünlerle satış ve sayım eşleştirmesi yapar.

Yanıt:

```json
{
  "success": true,
  "data": {
    "received_count": 2,
    "saved_count": 1,
    "error_count": 1,
    "errors": ["102: RFID etiketi veya barkod bu firmada başka bir ürüne tanımlanmış"],
    "error_details": [
      {"index": 1, "external_id": "102", "error": "RFID etiketi veya barkod bu firmada başka bir ürüne tanımlanmış"}
    ]
  }
}
```

Hatalı ürünler atlanır, diğerleri kaydedilir. `index`, ürünün gönderdiğiniz listedeki sırasıdır (0'dan başlar).

## Olayları çekme

```http
POST /api/v1/events
```

```json
{"action": "list", "limit": 100}
```

```json
{
  "success": true,
  "total": 2,
  "has_more": false,
  "next_after_id": 1235,
  "data": [
    {
      "event_id": 1234,
      "event_type": "sales",
      "device_serial": "FLC0001A2B3",
      "created_at": "2026-12-01T10:20:31+03:00",
      "payload": {}
    }
  ]
}
```

Liste yalnızca onaylanmamış olayları verir, eskiden yeniye sıralıdır. `has_more` true ise aynı çekişte `"after_id": next_after_id` ile sonraki sayfayı isteyin.

Her yeni çekişe `after_id` göndermeden baştan başlayın. Onaylamadığınız olaylar listede kalır, böylece hiçbir olay kaçmaz.

## Olayları onaylama

```http
POST /api/v1/events
```

```json
{"action": "ack", "event_ids": [1234, 1235]}
```

```json
{"success": true, "data": {"requested_count": 2, "acked_count": 2}}
```

Olayı kendi sisteminize kaydettikten sonra onaylayın. Aynı olayı tekrar onaylamak hata vermez.

## Olay türleri

Her olayda `event_id`, `event_type`, `device_serial`, `created_at` ve `payload` bulunur. Aşağıda yalnızca `payload` gösterilmiştir. `product_id` Depogram'daki kopyanın numarasıdır; kendi sisteminizde `external_product_id` ile eşleştirin.

### assign_rfid

Terminalde ürüne etiket bağlandı.

```json
{
  "device_event_id": "FLC0001A2B3-label-1764585631000-4f1c2a9b7d3e5f60",
  "product_id": 58,
  "external_product_id": "101",
  "product_code": "TRK-006",
  "product_name": "Turkuaz Yüzük 6",
  "rfid_code": "E28011700000020C5A2B1C3D",
  "user_id": 12
}
```

### sales

Terminalde satış yapıldı. Ürün Depogram'da satıldı olarak işaretlenir.

```json
{
  "device_event_id": "FLC0001A2B3-sale-1764585700000-9a2b7c1d4e5f6a70",
  "product_id": 58,
  "external_product_id": "101",
  "product_code": "TRK-006",
  "product_name": "Turkuaz Yüzük 6",
  "rfid_code": "E28011700000020C5A2B1C3D",
  "user_id": 12,
  "sold_at": "2026-12-01T10:21:40+03:00"
}
```

### counts

Terminalde sayım bitirildi. Okunan her etiket, bağlı olduğu ürünle birlikte gelir. Etiket hiçbir ürüne bağlı değilse ürün alanları `null` olur.

```json
{
  "session_id": "8c1f0c7e-3b0a-4d55-9a51-2f6a1d8e9b10",
  "type": "depo",
  "part": 1,
  "parts": 1,
  "total_count": 3,
  "items": [
    {"rfid_code": "E28011700000020C5A2B1C3D", "external_product_id": "101", "product_code": "TRK-006", "product_name": "Turkuaz Yüzük 6", "product_status": 1},
    {"rfid_code": "E28011700000020C5A2B1C3E", "external_product_id": "102", "product_code": "TRK-007", "product_name": "Turkuaz Yüzük 7", "product_status": 2},
    {"rfid_code": "E28011700000020C5A2B9999", "external_product_id": null, "product_code": null, "product_name": null, "product_status": null}
  ],
  "user_id": 12,
  "matched_count": 1,
  "unknown_count": 2,
  "finalized_at": "2026-12-01T11:02:10+03:00"
}
```

- `matched_count`: aktif bir ürünle eşleşen etiket sayısı. `unknown_count`: kalanlar.
- `product_status` 2 olan satır, satılmış görünen bir ürünün rafta okunduğunu gösterir.
- 1.000'den fazla etiket okunan sayım parçalara bölünür. Aynı `session_id` ile gelen olayları `part` / `parts` alanlarına bakarak birleştirin; `total_count` tüm sayımın etiket sayısıdır.
- Hangi ürünlerin bulunamadığını kendi sisteminizde, beklediğiniz ürün listesiyle karşılaştırarak bulun.

### assign_barcode

Terminalde ürüne barkod bağlandı.

```json
{"product_id": 58, "external_product_id": "101", "barcode": "8690000000016", "user_id": 12}
```

### product_photo

Terminalden ürün fotoğrafı yüklendi.

```json
{"product_id": 58, "external_product_id": "101", "image_url": "https://.../products/3/58.jpg", "user_id": 12}
```

## Anlık bildirim (webhook)

Portalda bir adres girerseniz her olay oluştuğu anda o adrese `POST` edilir. Adres `https://` ile başlamalıdır.

```http
POST https://sisteminiz.com/depogram
Content-Type: application/json
X-Depogram-Event: sales
X-Depogram-Event-Id: 1234
X-Depogram-Timestamp: 1764577291
X-Depogram-Signature: sha256=5b1c...

{"event_id": 1234, "event_type": "sales", "device_serial": "FLC0001A2B3", "created_at": "2026-12-01T10:21:31+03:00", "payload": {...}}
```

İmzayı doğrulamak için `X-Depogram-Timestamp` değeri, bir nokta ve isteğin ham gövdesi birleştirilir, imza anahtarınızla HMAC-SHA256 alınır:

```php
$beklenen = 'sha256=' . hash_hmac('sha256', $zaman . '.' . $govde, $imzaAnahtari);
$gecerli = hash_equals($beklenen, $imza);
```

- Gövdeyi JSON'a çevirmeden önce ham haliyle doğrulayın.
- Zaman damgası 5 dakikadan eskiyse isteği reddedin.
- 5 saniye içinde 2xx dönün. 2xx dönen olay onaylanmış sayılır, ayrıca `ack` göndermeniz gerekmez.
- 2xx dönmezseniz olay 2, 4, 8 ve 16 dakika sonra yeniden gönderilir (toplam 5 deneme). Yine alınamazsa çekme listesinde kalır; portaldaki **Yeniden dene** düğmesiyle tekrar gönderilebilir.
- Aynı olay birden fazla gelebilir. `event_id` ile daha önce işlediğiniz olayları atlayın.

## Depogram Bulut hesapları

Bu bölüm ürünlerini Depogram'da yöneten, API erişimi açılmış Bulut hesapları içindir. Bu uç noktalar entegrasyon hesaplarında, yukarıdaki ürün ve olay uç noktaları da Bulut hesaplarında `403` döner.

### Stok listesi

```http
GET /api/v1/stock?per_page=100&page=1&status=0,1&branch_id=0
```

- `per_page` en fazla 500. `status` virgülle ayrılır: `0` depoda, `1` tezgahta / satış alanında, `2` satıldı, `3` tamirde. `branch_id` 0 ise tüm şubeler.
- Alanlar: `id`, `code`, `name`, `barcode`, `rfid`, `status`, `status_name`, `branch_id`, `branch_name`, `category_id`, `category_name`, `sale_price`, `purchase_price`, `created_at`. Kuyumcu hesaplarında ayrıca `karat`, `gram`, `pure_gram`, `labor_price`.
- Sayfalamak için `meta.page`, `meta.last_page` ve `meta.total` alanlarını kullanın.

### Satışlar

```http
GET /api/v1/sales?from=2026-11-01&to=2026-11-30&page=1&include_cancelled=0
```

- Tarih aralığı en fazla 93 gün, sayfa başına en fazla 200 satış.
- Alanlar: `id`, `code`, `date`, `branch`, `customer` (`id`, `name`), `total`, `paid` (`cash`, `card`, `transfer`), `remaining_debt`, `payment_type`, `returned_total`, `cancelled`, `items`.
