document.addEventListener('submit', function (event) {
    const message = event.target.dataset.confirm || event.submitter?.dataset.confirm;
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});
