/**
 * Doukkane — Auth Module
 * Gère le login, logout, session.
 */
const Auth = (() => {
  async function login(email, password) {
    return API.post('/api/auth/login', { email, password });
  }

  async function logout() {
    await API.post('/api/auth/logout');
    API.clearToken();
    window.location.href = '/frontend/pages/login.html';
  }

  async function me() {
    return API.get('/api/auth/me');
  }

  function getUser() {
    try {
      return JSON.parse(sessionStorage.getItem('user'));
    } catch { return null; }
  }

  function setUser(user) {
    sessionStorage.setItem('user', JSON.stringify(user));
  }

  function clearUser() {
    sessionStorage.removeItem('user');
  }

  function hasPermission(perm) {
    const user = getUser();
    return user?.permissions?.includes(perm) ?? false;
  }

  function isAdmin() {
    const user = getUser();
    return user?.role_nom === 'Administrateur';
  }

  function getInitials() {
    const user = getUser();
    if (!user) return '??';
    return ((user.prenom?.[0] || '') + (user.nom?.[0] || '')).toUpperCase();
  }

  function requireAuth() {
    if (!getUser()) {
      window.location.href = '/frontend/pages/login.html';
      return false;
    }
    return true;
  }

  return { login, logout, me, getUser, setUser, clearUser, hasPermission, isAdmin, getInitials, requireAuth };
})();
