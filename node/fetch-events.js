import { depogramPost, printJson } from './config.js';

const events = [];
let afterId = 0;
let result;

do {
  const request = { action: 'list', limit: 100 };
  if (afterId > 0) {
    request.after_id = afterId;
  }

  result = await depogramPost('/api/v1/events', request);
  if (!result.success) {
    printJson(result);
    process.exit(1);
  }

  events.push(...result.data);
  afterId = result.next_after_id;
} while (result.has_more);

for (const event of events) {
  const product = event.payload.external_product_id ?? '-';
  console.log(`${event.event_id}\t${event.event_type}\t${product}\t${event.created_at}`);
}

console.log(`${events.length} olay bekliyor.`);
if (events.length > 0) {
  console.log(`İşledikten sonra onaylayın: node ack-events.js ${events.map((event) => event.event_id).join(' ')}`);
}
