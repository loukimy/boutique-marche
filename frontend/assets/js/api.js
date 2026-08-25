/**
 * Doukkane — API Client
 * Wrapper fetch() avec gestion CSRF, erreurs, session.
 */
const API = (() => {
  const BASE = '/backend/public/index.php';
  let csrfToken = null;

  async function getToken() {
    if (csrfToken) return csrfToken;
    try {
      const res = await fetch(`${BASE}/api/csrf-token`, { credentials: 'same-origin' });
      const data = await res.json();
      csrfToken = data?.data?.token || '';
    } catch { csrfToken = ''; }
    return csrfToken;
  }

  function clearToken() { csrfToken = null; }

  async function request(method, path, body = null) {
    const url = path.startsWith('http') ? path : `${BASE}${path}`;
    const opts = {
      method,
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
    };

    if (['POST', 'PUT', 'DELETE'].includes(method)) {
      const token = await getToken();
      if (token) opts.headers['X-CSRF-Token'] = token;
    }

    if (body !== null) {
      opts.body = JSON.stringify(body);
    }

    try {
      const res = await fetch(url, opts);
      const text = await res.text();
      let data;
      try { data = JSON.parse(text); } catch { data = { error: text }; }

      if (res.status === 401) {
        clearToken();
        window.location.href = '/frontend/pages/login.html';
        return null;
      }

      if (!res.ok) {
        throw { status: res.status, message: data.error || 'Erreur serveur', errors: data.errors || {} };
      }

      return data;
    } catch (err) {
      if (err.status) throw err;
      throw { status: 0, message: 'Erreur réseau', errors: {} };
    }
  }

  return {
    get:    (path) => request('GET', path),
    post:   (path, body) => request('POST', path, body),
    put:    (path, body) => request('PUT', path, body),
    delete: (path) => request('DELETE', path),
    clearToken,
  };
})();
