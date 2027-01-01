// Hostinger-grade durable File & Media Manager API client (public_html/media_api.php)
const MEDIA_API = import.meta.env.VITE_MEDIA_API_URL || '/media_api.php';

const MEDIA_KEY = import.meta.env.VITE_MEDIA_KEY || 'asca-media-sync-2026';

function mediaHeaders(extra = {}) {
  const token = (() => {
    try {
      return localStorage.getItem('asca_crm_token') || '';
    } catch {
      return '';
    }
  })();
  return {
    'X-Media-Key': MEDIA_KEY,
    ...(token ? { Authorization: `Bearer ${token}` } : {}),
    ...extra,
  };
}

async function parseJson(res) {
  const json = await res.json().catch(() => null);
  if (!res.ok || !json || json.success === false) {
    return {
      ok: false,
      status: res.status,
      message: json?.message || `Media server error (HTTP ${res.status}). Ensure media_api.php is uploaded to Hostinger public_html/.`,
      data: null,
    };
  }
  return { ok: true, status: res.status, message: json.message || 'OK', data: json.data };
}

export const mediaApi = {
  endpoint: MEDIA_API,

  async list(path = '') {
    try {
      const qs = new URLSearchParams({ action: 'list', path });
      const res = await fetch(`${MEDIA_API}?${qs}`, { headers: mediaHeaders() });
      return parseJson(res);
    } catch (err) {
      return { ok: false, status: 0, message: `Cannot reach media_api.php (${err.message}). Upload crm_website/dist/ to Hostinger public_html/.`, data: null };
    }
  },

  async mkdir(parent, name) {
    const res = await fetch(`${MEDIA_API}?action=mkdir`, {
      method: 'POST',
      headers: mediaHeaders({ 'Content-Type': 'application/json' }),
      body: JSON.stringify({ parent, name }),
    });
    return parseJson(res);
  },

  async rename(path, newName) {
    const res = await fetch(`${MEDIA_API}?action=rename`, {
      method: 'POST',
      headers: mediaHeaders({ 'Content-Type': 'application/json' }),
      body: JSON.stringify({ path, newName }),
    });
    return parseJson(res);
  },

  async remove(path) {
    const res = await fetch(`${MEDIA_API}?action=delete`, {
      method: 'POST',
      headers: mediaHeaders({ 'Content-Type': 'application/json' }),
      body: JSON.stringify({ path }),
    });
    return parseJson(res);
  },

  /**
   * Upload single file, multiple files, OR entire folder (webkitRelativePath preserved!).
   */
  async upload(fileList, { folder = '', overwrite = true } = {}) {
    const files = Array.from(fileList || []);
    if (!files.length) return { ok: false, message: 'No files selected.', data: null };

    const fd = new FormData();
    fd.append('action', 'upload');
    fd.append('folder', folder);
    fd.append('overwrite', overwrite ? '1' : '0');

    for (const file of files) {
      fd.append('files[]', file);
      const rel = file.webkitRelativePath || file.name;
      fd.append('relativePaths[]', rel);
    }

    try {
      const res = await fetch(`${MEDIA_API}?action=upload`, {
        method: 'POST',
        headers: mediaHeaders(),
        body: fd,
      });
      return parseJson(res);
    } catch (err) {
      return { ok: false, status: 0, message: `Upload failed (${err.message}).`, data: null };
    }
  },
};

export function formatBytes(bytes = 0) {
  if (!bytes) return '0 B';
  const k = 1024;
  const sizes = ['B', 'KB', 'MB', 'GB'];
  const i = Math.min(Math.floor(Math.log(bytes) / Math.log(k)), sizes.length - 1);
  return `${(bytes / Math.pow(k, i)).toFixed(i === 0 ? 0 : 1)} ${sizes[i]}`;
}
