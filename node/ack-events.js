import { depogramPost, printJson } from './config.js';

const ids = process.argv.slice(2).map(Number).filter((id) => id > 0);
if (ids.length === 0) {
  console.log('Kullanım: node ack-events.js 12 13 14');
  process.exit(1);
}

for (let index = 0; index < ids.length; index += 100) {
  printJson(await depogramPost('/api/v1/events', { action: 'ack', event_ids: ids.slice(index, index + 100) }));
}
