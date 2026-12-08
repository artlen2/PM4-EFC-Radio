document.querySelectorAll('.identite-palette-item').forEach((item) => {
item.addEventListener('click', async () => {
const status = item.closest('article').querySelector('.identite-palette-status');

try {
    await navigator.clipboard.writeText(item.dataset.color);
        status.textContent = `${item.dataset.name} (${item.dataset.color}) copié dans le presse-papiers.`;
    } catch (error) {
        status.textContent = `Impossible de copier ${item.dataset.color}.`;
    }
    });
});