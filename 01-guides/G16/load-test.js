import http from 'k6/http';
import { check, sleep } from 'k6';
export const options = { vus: 2, duration: '20s', thresholds: { http_req_failed: ['rate<0.01'], http_req_duration: ['p(95)<500'] } };
export default function () {
  const r = http.get('http://127.0.0.1:8000/up', { redirects: 0 });
  check(r, { 'status 200': x => x.status === 200 });
  sleep(1);
}
