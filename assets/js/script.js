
document.addEventListener('DOMContentLoaded', function () {
    const button = document.getElementById('accessibility-toggle');

    if (!button) {
        return;
    }

    button.addEventListener('click', function () {
        document.body.classList.toggle('accessibility-mode');

        const enabled = document.body.classList.contains('accessibility-mode');

        button.textContent = enabled
            ? 'Обычная версия'
            : 'Версия для слабовидящих';
    });
});

function closePopup() {
    const popup = document.getElementById('successPopup');

    if (popup) {
        popup.style.display = 'none';
    }
}