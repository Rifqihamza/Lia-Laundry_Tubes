const API_base = '/api/v1'

async function fetchApi(endpoint, opt = {}) {
    const token = localStorage.getItem('lia_token')

    const headers = {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        ...(opt.headers || {})
    }

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content
    if (csrf) headers['X-CSRF-TOKEN'] = csrf

    if (token) {
        headers['Authorization'] = `Bearer ${token}`
    }

    try {
        const response = await fetch(`${API_base}${endpoint}`, {
            ...opt,
            headers,
        })

        if (response.status === 401 && !endpoint.includes('/auth/login')) {
            localStorage.removeItem('lia_token')
            localStorage.removeItem('lia_user')
            window.location.href = '/login'

            return {
                ok: false,
                message: 'Sesi berakhir, silahkan login ulang.'
            }

        }
        const result = await response.json()

        return {
            ok: response.ok && result.status === 'success',
            status: response.status,
            message: result.message || '',
            data: result.data ?? null,
            errors: result.errors ?? null
        }
    } catch (error) {
        return {
            ok: false,
            status: 0,
            message: 'Gagal terhubung ke server. Periksa koneksi lokal.',
            data: null
        }
    }

}

document.addEventListener('DOMContentLoaded', () => {
    const rawUser = localStorage.getItem('lia_user')
    const header = document.getElementById('app-header')

    if (rawUser && header) {
        const user = JSON.parse(rawUser)
        header.classList.remove('hidden')
        document.getElementById('header-user-info').textContent = `${user.name} (${user.role.toUpperCase()})`
    }

    const btnLogout = document.getElementById('btn-logout')
    if (btnLogout) {
        btnLogout.addEventListener('click', async () => {

            await fetchApi('/auth/logout', {
                method: 'POST'
            })

            localStorage.removeItem('lia_token')
            localStorage.removeItem('lia_user')
            window.location.href = '/login'
        })
    }
})