// Search from any page: results show while the visitor types. Enter opens the full list.
const finder = document.getElementById('finder');
const input = finder.querySelector('input');
const list = finder.querySelector('.finder-list');
const groups = finder.querySelector('.chips');
const status = finder.querySelector('[role=status]');
let timer;
let request;

const show = (results) => {
    list.replaceChildren(...results.map(({ title, note, url, image }) => {
        const link = document.createElement('a');
        const text = document.createElement('span');
        const name = document.createElement('strong');
        link.href = url;
        name.textContent = title;
        text.append(name, note);
        if (image) link.append(Object.assign(new Image(56, 56), { src: image, alt: '' }));
        link.append(text);
        return link;
    }));
};
const find = async () => {
    const term = input.value.trim();
    request?.abort();
    groups.hidden = term.length > 1;
    if (term.length < 2) {
        show([]);
        status.textContent = '';
        return;
    }
    const mine = (request = new AbortController());
    try {
        const response = await fetch(`${finder.dataset.url}?q=${encodeURIComponent(term)}`, { signal: mine.signal, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        if (!response.ok) throw new Error(response.status);
        const results = await response.json();
        show(results);
        status.textContent = results.length > 5 ? 'Press Search to see all results.' : results.length ? '' : 'Nothing found. Try a shorter word.';
    } catch (error) {
        if (error.name === 'AbortError') return;
        show([]);
        status.textContent = 'Press Search to see the results.';
    }
};

document.querySelector('[data-find]').addEventListener('click', (event) => {
    event.preventDefault();
    finder.showModal();
    input.select();
});
input.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(find, 180);
});
finder.querySelector('.finder-close').addEventListener('click', () => finder.close());
// Else the panel is still open when the visitor comes back with the Back button.
addEventListener('pagehide', () => finder.close());
finder.addEventListener('click', (event) => event.target === finder && finder.close());
