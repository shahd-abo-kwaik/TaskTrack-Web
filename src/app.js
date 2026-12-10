document.querySelectorAll('[data-confirm]').forEach((button) => {
    button.addEventListener('click', (event) => {
        const message = button.dataset.confirm;

        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });
});
