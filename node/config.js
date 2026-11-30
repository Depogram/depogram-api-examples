export const DEPOGRAM_BASE_URL = 'https://depogram.com';
export const DEPOGRAM_COMPANY_ID = 'DPG-XXXXXXXXXXXX';
export const DEPOGRAM_API_KEY = 'API_ANAHTARINIZ';
export const DEPOGRAM_WEBHOOK_SECRET = 'IMZA_ANAHTARINIZ';

export async function depogramPost(path, payload = {}) {
  const response = await fetch(DEPOGRAM_BASE_URL.replace(/\/$/, '') + path, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json; charset=utf-8',
      Accept: 'application/json',
      Authorization: `Bearer ${DEPOGRAM_API_KEY}`,
      'X-Depogram-Company-Id': DEPOGRAM_COMPANY_ID,
    },
    body: JSON.stringify(payload),
  });

  const text = await response.text();
  try {
    return { ...JSON.parse(text), http_code: response.status };
  } catch {
    return { success: false, error: 'JSON olmayan yanıt', http_code: response.status, body: text };
  }
}

export function printJson(data) {
  console.log(JSON.stringify(data, null, 2));
}
