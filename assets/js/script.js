
document.addEventListener('DOMContentLoaded', function () {

    const button = document.getElementById('accessibility-toggle');

    // Проверяем, был ли ранее включён режим
    let enabled = false;

    try {
        enabled = localStorage.getItem('accessibility-mode') === '1';
    } catch (error) {
        enabled = false;
    }

    // Восстанавливаем выбранный режим при открытии каждой страницы
    document.body.classList.toggle('accessibility-mode', enabled);

    function updateButton() {
        if (button) {
            button.textContent = document.body.classList.contains('accessibility-mode')
                ? 'Обычная версия'
                : 'Версия для слабовидящих';

            button.setAttribute(
                'aria-pressed',
                document.body.classList.contains('accessibility-mode')
            );
        }
    }

    updateButton();

    if (button) {
        button.addEventListener('click', function () {

            document.body.classList.toggle('accessibility-mode');

            const modeEnabled =
                document.body.classList.contains('accessibility-mode');

            // Запоминаем выбор пользователя
            try {
                localStorage.setItem(
                    'accessibility-mode',
                    modeEnabled ? '1' : '0'
                );
            } catch (error) {
                console.error('Не удалось сохранить режим доступности');
            }

            updateButton();
        });
    }

});

// Закрытие окна успешной отправки сообщения
function closePopup() {
    const popup = document.getElementById('successPopup');

    if (popup) {
        popup.style.display = 'none';
    }
}
