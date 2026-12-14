(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    function toast(message, type = 'success') {
        let stack = document.getElementById('toast-stack');

        if (! stack) {
            stack = document.createElement('div');
            stack.id = 'toast-stack';
            stack.className = 'toast-stack';
            document.body.appendChild(stack);
        }

        const item = document.createElement('div');
        item.className = 'toast show' + (type === 'error' ? ' error' : '');
        item.textContent = message;
        stack.appendChild(item);

        window.setTimeout(() => item.classList.remove('show'), 4000);
    }

    async function request(url, options = {}) {
        const headers = new Headers(options.headers || {});
        headers.set('Accept', 'application/json');

        if (csrfToken) {
            headers.set('X-CSRF-TOKEN', csrfToken);
        }

        let body = options.body;

        if (body && ! (body instanceof FormData) && typeof body !== 'string') {
            headers.set('Content-Type', 'application/json');
            body = JSON.stringify(body);
        }

        const response = await fetch(url, {
            credentials: 'same-origin',
            ...options,
            headers,
            body,
        });

        const text = await response.text();
        let data = null;

        if (text) {
            try {
                data = JSON.parse(text);
            } catch {
                data = text;
            }
        }

        if (! response.ok) {
            const error = new Error(data?.message || `Permintaan gagal (${response.status}).`);
            error.status = response.status;
            error.data = data;
            throw error;
        }

        return data;
    }

    window.KolabooApi = {
        request,
        get: (url) => request(url),
        post: (url, body) => request(url, { method: 'POST', body }),
        patch: (url, body) => request(url, { method: 'PATCH', body }),
        delete: (url) => request(url, { method: 'DELETE' }),
        favorite: (slug) => request(`/api/projects/${encodeURIComponent(slug)}/favorite`, { method: 'POST' }),
    };

    window.KolabooToast = toast;
})();
