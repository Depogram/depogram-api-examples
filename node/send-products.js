import { depogramPost, printJson } from './config.js';

const products = [
  {
    external_id: '101',
    name: 'Turkuaz Yüzük 6',
    code: 'TRK-006',
    barcode: '8690000000016',
    status: 1,
  },
  {
    external_id: '102',
    name: 'Turkuaz Yüzük 7',
    code: 'TRK-007',
    status: 1,
  },
];

const result = await depogramPost('/api/v1/products', { products });
printJson(result);

for (const error of result.data?.error_details ?? []) {
  console.log(`Aktarılamadı: ${error.external_id} - ${error.error}`);
}
