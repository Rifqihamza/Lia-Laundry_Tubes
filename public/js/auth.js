document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('login-form');
    if (!loginForm) return;

    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const errorBox = document.getElementById('login-error');
        const btnSubmit = document.getElementById('btn-submit');

        errorBox.classList.add('hidden');
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Processing...';

        const res = await fetchApi('/auth/login', {
            method: 'POST',
            body: JSON.stringify({
                email: document.getElementById('email').value,
                password: document.getElementById('password').value,
            }),
        });

        btnSubmit.disabled = false;
        btnSubmit.textContent = 'Sign In to Application';

        if (!res.ok) {
            errorBox.textContent = res.message || 'Email atau kata sandi salah.';
            errorBox.classList.remove('hidden');
            return;
        }

        localStorage.setItem('lia_token', res.data.token);
        localStorage.setItem('lia_user', JSON.stringify(res.data.user));

        const dashboardByRole = {
            admin: '/admin/dashboard',
            cashier: '/cashier/dashboard',
            employee: '/employee/dashboard',
        };

        window.location.href = dashboardByRole[res.data.user.role] || '/login';
    });
});