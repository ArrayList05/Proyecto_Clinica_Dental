'use strict';

(() => {
  const apiBaseUrl = `${window.location.protocol}//${window.location.hostname}:8000`;
  let csrfToken = '';
  let resolveReady;
  const ready = new Promise((resolve) => {
    resolveReady = resolve;
  });

  function request(path, options = {}) {
    const headers = new Headers(options.headers || {});
    headers.set('Accept', 'application/json');
    if (options.body && !headers.has('Content-Type')) {
      headers.set('Content-Type', 'application/json');
    }
    if (csrfToken) headers.set('X-CSRF-TOKEN', csrfToken);

    return fetch(`${apiBaseUrl}${path}`, {
      ...options,
      credentials: 'include',
      headers,
    });
  }

  async function refreshCsrfToken() {
    const response = await request('/api/csrf-token');
    if (!response.ok) throw new Error(`El servidor respondió ${response.status}.`);
    const result = await response.json();
    csrfToken = result.csrf_token;
  }

  function showMessage(element, message, isError = false) {
    if (!element) return;
    element.textContent = message;
    element.hidden = !message;
    element.classList.toggle('is-error', isError);
  }

  window.DienteFelizAuth = { request, ready };

  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    const loginError = document.getElementById('loginError');
    const submitButton = loginForm.querySelector('button[type="submit"]');
    document.getElementById('cancelLogin').addEventListener('click', () => {
      if (!window.confirm('¿Estás seguro de querer cancelar? Esto borrará los campos rellenados.')) return;
      loginForm.reset();
      showMessage(loginError, '');
    });

    async function prepareLogin() {
      try {
        const response = await request('/api/session');
        if (!response.ok) throw new Error(`El servidor respondió ${response.status}.`);
        const result = await response.json();
        if (result.authenticated) {
          window.location.replace('index.html');
          return;
        }
        await refreshCsrfToken();
      } catch (error) {
        showMessage(loginError, 'No se pudo conectar con el servidor. Verifica que Laravel esté iniciado.', true);
      }
    }

    loginForm.addEventListener('submit', async (event) => {
      event.preventDefault();
      showMessage(loginError, '');
      submitButton.disabled = true;
      submitButton.textContent = 'Ingresando...';

      try {
        if (!csrfToken) await refreshCsrfToken();
        const response = await request('/api/login', {
          method: 'POST',
          body: JSON.stringify({
            email: loginForm.elements.email.value.trim(),
            password: loginForm.elements.password.value,
            remember: loginForm.elements.remember.checked,
          }),
        });
        const result = await response.json();
        if (!response.ok) throw new Error(result.message || 'No se pudo iniciar sesión.');
        csrfToken = result.csrf_token;
        window.location.replace('index.html');
      } catch (error) {
        showMessage(loginError, error.message || 'No se pudo iniciar sesión.', true);
      } finally {
        submitButton.disabled = false;
        submitButton.textContent = 'Iniciar sesión';
      }
    });

    prepareLogin();
    return;
  }

  const appShell = document.getElementById('appShell');
  const authLoading = document.getElementById('authLoading');
  const authLoadingMessage = document.getElementById('authLoadingMessage');
  const authRetry = document.getElementById('authRetry');
  if (!appShell) return;

  async function protectApp() {
    authRetry.hidden = true;
    showMessage(authLoadingMessage, 'Verificando el acceso...');

    try {
      const response = await request('/api/session');
      if (!response.ok) throw new Error(`El servidor respondió ${response.status}.`);
      const result = await response.json();
      if (!result.authenticated) {
        resolveReady(null);
        window.location.replace('login.html');
        return;
      }

      await refreshCsrfToken();
      const user = result.user;
      const roleNames = {
        admin: 'Administrador',
        reception: 'Recepcionista',
        professional: 'Profesional',
      };
      document.getElementById('userName').textContent = user.name;
      document.getElementById('homeUser').textContent = user.name;
      document.getElementById('userAvatar').textContent = user.name
        .split(/\s+/)
        .slice(0, 2)
        .map((part) => part[0] || '')
        .join('')
        .toUpperCase();
      document.getElementById('userRole').textContent = roleNames[user.role] || user.email;

      const canManageUsers = user.role === 'admin';
      document.querySelector('[data-view="users"]').hidden = !canManageUsers;
      document.querySelector('[data-section="users"]').hidden = !canManageUsers;
      document.querySelector('[data-view="branches"]').hidden = !canManageUsers;
      document.querySelector('[data-section="branches"]').hidden = !canManageUsers;

      authLoading.hidden = true;
      appShell.hidden = false;
      resolveReady(user);
    } catch (error) {
      showMessage(authLoadingMessage, 'No se pudo validar la sesión. Verifica que Laravel esté iniciado y vuelve a intentar.', true);
      authRetry.hidden = false;
    }
  }

  authRetry.addEventListener('click', protectApp);
  protectApp();
})();
