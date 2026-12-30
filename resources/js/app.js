const form = document.querySelector('#search');
const results = document.querySelector('#results');
const status = document.querySelector('#status');
const token = document.querySelector('meta[name="csrf-token"]').content;
let timer;
let latest = 0;

async function load(url, method = 'GET') {
    const res = await fetch(url, { method, headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token } });
    if (!res.ok) throw new Error(res.status);
    return res.json();
}

async function search() {
    const id = ++latest;
    try {
        const data = await load(form.action + '?' + new URLSearchParams(new FormData(form)));
        if (id === latest) { results.innerHTML = data.html; status.textContent = ''; }
    } catch {
        status.textContent = 'Search failed. Please try again.';
    }
}

form?.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(search, 300); });
form?.addEventListener('submit', e => { e.preventDefault(); search(); });
results?.addEventListener('click', async e => {
    const button = e.target.closest('[data-fav]');
    if (!button) return;
    try {
        const data = await load(button.dataset.fav, 'POST');
        button.textContent = data.favourite ? 'Remove favourite' : 'Add favourite';
    } catch {
        status.textContent = 'Could not update favourites.';
    }
});