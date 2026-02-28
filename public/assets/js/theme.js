const STORAGE_KEY = 'focusos-theme';

const root = document.documentElement;
const toggleButton = document.querySelector('[data-theme-toggle]');
const labelNode = document.querySelector('[data-theme-toggle-label]');

const normalizeTheme = (value) => {
  if (value === 'dark' || value === 'light') {
    return value;
  }

  return 'light';
};

const currentTheme = () => normalizeTheme(root.getAttribute('data-theme'));

const applyTheme = (theme) => {
  const normalized = normalizeTheme(theme);

  root.setAttribute('data-theme', normalized);
  root.setAttribute('data-bs-theme', normalized);

  if (!toggleButton) {
    return;
  }

  const isDark = normalized === 'dark';

  toggleButton.setAttribute('aria-pressed', isDark ? 'true' : 'false');
  toggleButton.dataset.theme = normalized;
  toggleButton.title = isDark ? 'Ativar modo claro' : 'Ativar modo escuro';

  if (labelNode) {
    labelNode.textContent = isDark ? 'Claro' : 'Escuro';
  }
};

applyTheme(currentTheme());

if (toggleButton) {
  toggleButton.addEventListener('click', () => {
    const nextTheme = currentTheme() === 'dark' ? 'light' : 'dark';
    applyTheme(nextTheme);

    try {
      localStorage.setItem(STORAGE_KEY, nextTheme);
    } catch (error) {
    }
  });
}
