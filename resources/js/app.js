import './bootstrap';

// Підтвердження небезпечних дій (видалення / архівування дисципліни)
document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
});
