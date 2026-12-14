document.querySelectorAll('[data-flash]').forEach((flash) => {
    window.setTimeout(() => {
        flash.classList.remove('show');
    }, 4000);
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (! window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('[data-add-row]').forEach((button) => {
    button.addEventListener('click', () => {
        const container = document.querySelector(`[data-rows="${button.dataset.addRow}"]`);
        const template = document.getElementById(button.dataset.template);

        if (! container || ! template) {
            return;
        }

        const index = Date.now();
        const html = template.innerHTML.replaceAll('__INDEX__', String(index));
        container.insertAdjacentHTML('beforeend', html);
    });
});

document.addEventListener('click', (event) => {
    const remove = event.target.closest('[data-remove-row]');

    if (remove) {
        remove.closest('[data-row]')?.remove();
    }
});

document.querySelectorAll('form[data-favorite-form]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const button = form.querySelector('[data-favorite-button]');

        if (! button || ! window.KolabooApi) {
            form.submit();
            return;
        }

        const original = button.textContent;
        button.disabled = true;
        button.textContent = 'Menyimpan...';

        try {
            const result = await window.KolabooApi.favorite(form.dataset.slug);
            button.textContent = result.favorited ? 'Hapus dari favorit' : 'Tambah ke favorit';
            window.KolabooToast(result.favorited ? 'Proyek ditambahkan ke favorit.' : 'Proyek dihapus dari favorit.');
        } catch (error) {
            button.textContent = original;
            window.KolabooToast(error.message, 'error');
        } finally {
            button.disabled = false;
        }
    });
});
