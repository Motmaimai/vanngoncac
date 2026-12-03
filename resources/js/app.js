import './literary-library.js';
if (document.querySelector('[data-random-reading]')) import('./random-reading.js');
import '@fontsource-variable/noto-serif';
import '@fontsource/be-vietnam-pro/400.css';
import '@fontsource/be-vietnam-pro/600.css';

const root = document.documentElement;
const themeButton = document.querySelector('[data-theme-toggle]');
const systemTheme = matchMedia('(prefers-color-scheme: dark)');

function setTheme(dark) {
    root.dataset.theme = dark ? 'dark' : 'light';
    themeButton?.setAttribute('aria-pressed', String(dark));
}

setTheme(root.dataset.theme === 'dark');
let explicitTheme = false;
try { explicitTheme = localStorage.getItem('vnc-theme') !== null; } catch {}
systemTheme.addEventListener('change', ({ matches }) => {
    if (!explicitTheme) setTheme(matches);
});
themeButton?.addEventListener('click', () => {
    setTheme(root.dataset.theme !== 'dark');
    explicitTheme = true;
    try { localStorage.setItem('vnc-theme', root.dataset.theme); } catch {}
});

const menu = document.querySelector('.mobile-nav');
menu?.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu.open) {
        menu.open = false;
        menu.querySelector('summary').focus();
    }
});

for (const actions of document.querySelectorAll('[data-quote-actions]')) {
    const status = actions.querySelector('[role=status]');
    const quote = actions.querySelector('[data-quote-text]')?.content ?? document.querySelector('#quote-content');
    const url = actions.dataset.url;
    actions.hidden = false;

    async function copy(text, message) {
        try {
            await navigator.clipboard.writeText(text);
            status.textContent = message;
        } catch {
            const field = document.createElement('input');
            field.className = 'vnc-input';
            field.readOnly = true;
            field.setAttribute('aria-label', 'Nội dung để sao chép');
            field.value = text;
            status.replaceChildren('Sao chép nội dung trong ô bên dưới.', field);
            field.focus();
            field.select();
        }
    }

    actions.querySelector('[data-copy]').addEventListener('click', () =>
        copy(quote.textContent.trim(), 'Đã sao chép câu văn.'));
    actions.querySelector('[data-share]').addEventListener('click', async () => {
        if (navigator.share) {
            try {
                await navigator.share({ title: document.title, url });
                return;
            } catch (error) {
                if (error.name === 'AbortError') return;
            }
        }
        await copy(url, 'Đã sao chép liên kết.');
    });
}
