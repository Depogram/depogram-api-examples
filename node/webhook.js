import { createHmac, timingSafeEqual } from 'node:crypto';
import { appendFileSync } from 'node:fs';
import { createServer } from 'node:http';
import { DEPOGRAM_WEBHOOK_SECRET } from './config.js';

function validSignature(body, timestamp, signature) {
  const expected = Buffer.from('sha256=' + createHmac('sha256', DEPOGRAM_WEBHOOK_SECRET).update(`${timestamp}.${body}`).digest('hex'));
  const received = Buffer.from(signature ?? '');
  const fresh = Math.abs(Date.now() / 1000 - Number(timestamp)) <= 300;

  return fresh && expected.length === received.length && timingSafeEqual(expected, received);
}

function describe(event) {
  const payload = event.payload ?? {};

  switch (event.event_type) {
    case 'assign_rfid':
      return `Etiket: ${payload.external_product_id} => ${payload.rfid_code}`;
    case 'sales':
      return `Satış: ${payload.external_product_id}`;
    case 'counts': {
      const found = payload.items.filter((item) => item.external_product_id !== null).length;
      return `Sayım ${payload.session_id} (${payload.part}/${payload.parts}): ${found} ürün`;
    }
    default:
      return `${event.event_type}: ${payload.external_product_id ?? ''}`;
  }
}

createServer((request, response) => {
  const chunks = [];
  request.on('data', (chunk) => chunks.push(chunk));
  request.on('end', () => {
    const body = Buffer.concat(chunks).toString('utf8');
    if (!validSignature(body, request.headers['x-depogram-timestamp'], request.headers['x-depogram-signature'])) {
      response.writeHead(401).end();
      return;
    }

    const event = JSON.parse(body);
    appendFileSync('webhook.log', `${new Date().toISOString()} #${event.event_id} ${describe(event)}\n`);
    response.writeHead(200).end('ok');
  });
}).listen(8080, () => console.log('http://localhost:8080 dinleniyor'));
