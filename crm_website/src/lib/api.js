// Always use same-origin relative /api and /health:
// - In local dev (`vite dev`): forwarded by Vite proxy (vite.config.js)
// - On Hostinger `public_html/`: forwarded by api_proxy.php (.htaccess) -> ZERO CORS / ZGS preflight errors!
const API_BASE = (import.meta.env.VITE_API_URL || '/api').replace(/\/+$/, '');
const HEALTH_URL = import.meta.env.VITE_HEALTH_URL || '/health';

export const TOKEN_KEY = 'asca_crm_token';
export const USER_KEY = 'asca_crm_user';

export function getToken() {
  try {
    return localStorage.getItem(TOKEN_KEY) || '';
  } catch {
    return '';
  }
}

export async function apiRequest(path, { method = 'GET', body, auth = true } = {}) {
  const clean = path.replace(/^\/+/, '');
  const headers = {
    Accept: 'application/json',
  };
  if (body !== undefined) headers['Content-Type'] = 'application/json';
  const token = auth ? getToken() : '';
  if (token) headers.Authorization = `Bearer ${token}`;

  let res;
  try {
    res = await fetch(`${API_BASE}/${clean}`, {
      method,
      headers,
      body: body !== undefined ? JSON.stringify(body) : undefined,
    });
  } catch (err) {
    return {
      ok: false,
      status: 0,
      message: `Cannot reach Catalyst backend API (${err.message || 'network error'}).`,
      data: null,
    };
  }

  let json = null;
  try {
    json = await res.json();
  } catch {
    json = null;
  }

  if (!res.ok || json?.success === false) {
    return {
      ok: false,
      status: res.status,
      message: json?.message || `Server returned HTTP ${res.status}`,
      data: json?.data ?? null,
      raw: json,
    };
  }

  return {
    ok: true,
    status: res.status,
    message: json?.message || 'OK',
    data: json?.data ?? json,
    raw: json,
  };
}

export async function checkHealth() {
  try {
    const res = await fetch(HEALTH_URL, { headers: { Accept: 'application/json' } });
    const json = await res.json().catch(() => ({}));
    return {
      reachable: true,
      httpStatus: res.status,
      healthy: res.ok && json.db === 'connected',
      db: json.db || 'unreachable',
      qb_db: json.qb_db || 'unreachable',
      error: json.error || '',
      uptimeSec: json.uptimeSec ?? null,
      cache: json.cache ?? null,
    };
  } catch (err) {
    return {
      reachable: false,
      httpStatus: 0,
      healthy: false,
      db: 'unreachable',
      qb_db: 'unreachable',
      error: err.message || 'Network unreachable',
    };
  }
}

export const api = {
  baseUrl: API_BASE,
  healthUrl: HEALTH_URL,
  get: (path, opts) => apiRequest(path, { ...opts, method: 'GET' }),
  post: (path, body, opts) => apiRequest(path, { ...opts, method: 'POST', body }),
  put: (path, body, opts) => apiRequest(path, { ...opts, method: 'PUT', body }),
  patch: (path, body, opts) => apiRequest(path, { ...opts, method: 'PATCH', body }),
  del: (path, opts) => apiRequest(path, { ...opts, method: 'DELETE' }),
};
