document.addEventListener('click', (event) => {
    const toggle = event.target.closest('.menu-toggle');
    if (toggle) {
        document.body.classList.toggle('nav-open');
    }

    const confirmButton = event.target.closest('[data-confirm]');
    if (confirmButton && !window.confirm(confirmButton.dataset.confirm)) {
        event.preventDefault();
    }
});

document.querySelectorAll('input[type="date"]').forEach((input) => {
    if (!input.value) {
        input.valueAsDate = new Date();
    }
});
