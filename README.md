# Depogram API örnekleri

Depogram Falcon el terminalini kendi yazılımınıza bağlamak için hazırlanmış küçük örnekler. PHP, Node.js ve Python ile aynı işler yapılır; hangisi işinize yarıyorsa onu alın.

Entegrasyon şöyle çalışır:

- Ürünlerinizi Depogram'a gönderirsiniz. Terminal bu listeyle çalışır.
- Terminalde etiketleme, satış ya da sayım yapıldığında Depogram bunu bir olay olarak kaydeder.
- Olayları ya anlık bildirimle (webhook) alırsınız ya da belirli aralıklarla çekip onaylarsınız.

Ürünlerinizin asıl kaydı sizin sisteminizde kalır. Depogram yalnızca terminalin kullandığı kopyayı tutar.

## Başlamadan önce

Depogram portalında **Entegrasyon** sayfasını açın:

1. API erişimini açıp kaydedin. **Firma kimliği** (`DPG-...`) burada görünür.
2. **Yeni Anahtar Oluştur** ile API anahtarını alın. Anahtar yalnızca bir kez gösterilir, güvenli bir yere kaydedin.
3. Anlık bildirim kullanacaksanız adresinizi girin ve imza anahtarını alın.

Sonra kullanacağınız dilin `config` dosyasına bu bilgileri yazın.

## Sıra

1. `ping` ile bağlantıyı deneyin.
2. `send-products` ile ürünlerinizi gönderin.
3. Terminalde ürünleri etiketleyin, satış ya da sayım yapın.
4. Olayları alın: `webhook` örneğini sunucunuza koyun ya da `fetch-events` ile çekin.
5. Çektiğiniz olayları işledikten sonra `ack-events` ile onaylayın. Anlık bildirimle gelen olaylar ayrıca onaylanmaz.

## Çalıştırma

PHP (7.4 ve üstü, curl eklentisi):

```
php php/ping.php
php php/send-products.php
php php/fetch-events.php
php php/ack-events.php 12 13
php -S 0.0.0.0:8080 php/webhook.php
```

Node.js (18 ve üstü, ek paket gerekmez):

```
cd node
node ping.js
node send-products.js
node fetch-events.js
node ack-events.js 12 13
node webhook.js
```

Python (3.8 ve üstü, ek paket gerekmez):

```
python python/ping.py
python python/send_products.py
python python/fetch_events.py
python python/ack_events.py 12 13
python python/webhook.py
```

Webhook örnekleri yerelde 8080 portunu dinler. Depogram yalnızca `https://` adreslere gönderim yapar; canlıda bu kodu kendi web sunucunuzun arkasına koyun.

## RFID etiketleri

Etiketleri iki şekilde bağlayabilirsiniz:

- **Terminalde:** Falcon'da *Etiket Tanımla* ile ürün seçilip etiket okutulur. Bu durumda sisteminizin RFID kodu tutmasına gerek yoktur; satış ve sayım olayları zaten sizin ürün kimliğinizle (`external_product_id`) gelir.
- **Sisteminizden:** Etiketleriniz kendi sisteminizde basılıyorsa ürün gönderirken `rfid` alanını doldurun. Terminalde etiket tanımlamaya gerek kalmaz.

Tüm alanlar, olay türleri ve hata mesajları için: [docs/api-kilavuzu.md](docs/api-kilavuzu.md)
