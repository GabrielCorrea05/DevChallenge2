import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const login = document.getElementById('email-login');

login?.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = login.querySelector('button[type="submit"]');
    const error = document.getElementById('login-error');
    error.textContent = '';
    button.disabled = true;

    try {
        const response = await fetch(login.action, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body: new FormData(login),
        });
        const result = await response.json();

        if (response.ok) {
            window.location.assign(result.redirect);
        } else {
            error.textContent = result.errors?.email?.[0] ?? result.errors?.password?.[0] ?? 'No se pudo iniciar sesión. Recarga la página y vuelve a intentarlo.';
        }
    } catch {
        error.textContent = 'No se pudo conectar. Inténtalo de nuevo.';
    } finally {
        button.disabled = false;
    }
});
