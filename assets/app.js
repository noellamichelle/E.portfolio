import './stimulus_bootstrap.js';
import './styles/app.css';

/* ---------- Thème clair / nuit (mémorisé dans le navigateur) ---------- */
const THEME_KEY = 'np-theme';

function readTheme() {
    try { return localStorage.getItem(THEME_KEY); } catch (e) { return null; }
}

function saveTheme(theme) {
    try { localStorage.setItem(THEME_KEY, theme); } catch (e) { /* stockage indisponible */ }
}

function applyTheme(theme) {
    document.documentElement.dataset.theme = theme === 'nuit' ? 'nuit' : 'clair';
}

applyTheme(readTheme());
document.addEventListener('turbo:load', () => {
    applyTheme(readTheme());
    document.body.classList.remove('menu-open');
});

/* ---------- Clics : thème, menu mobile, détails des AC, impression ---------- */
document.addEventListener('click', (event) => {
    const themeButton = event.target.closest('[data-theme-toggle]');
    if (themeButton) {
        const next = document.documentElement.dataset.theme === 'nuit' ? 'clair' : 'nuit';
        applyTheme(next);
        saveTheme(next);
        return;
    }

    const menuButton = event.target.closest('[data-menu-toggle]');
    if (menuButton) {
        document.body.classList.toggle('menu-open');
        return;
    }

    const acButton = event.target.closest('[data-ac-toggle]');
    if (acButton) {
        const card = acButton.closest('.ac-card');
        const open = card.classList.toggle('is-open');
        acButton.setAttribute('aria-expanded', String(open));
        acButton.querySelector('span').textContent = open ? 'Masquer le détail' : 'Voir le détail';
        return;
    }

    if (event.target.closest('[data-print]')) {
        window.print();
        return;
    }

    // Fermer le menu mobile quand on clique en dehors
    if (document.body.classList.contains('menu-open') && !event.target.closest('.nav-links')) {
        document.body.classList.remove('menu-open');
    }
});

/* ---------- Formulaire de contact : ouvre la messagerie ---------- */
document.addEventListener('submit', (event) => {
    const form = event.target.closest('[data-mailto-form]');
    if (!form) {
        return;
    }

    event.preventDefault();
    const data = new FormData(form);
    const subject = data.get('objet') || 'Message depuis ton e-portfolio';
    const body = `${data.get('message')}\n\n— ${data.get('nom')} (${data.get('email')})`;

    window.location.href = `mailto:${form.dataset.mailtoForm}`
        + `?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
});
