
document.addEventListener('DOMContentLoaded', function () {

    const button = document.getElementById('accessibility-toggle');

    const textControls = document.getElementById('accessibility-text-controls');
    const decreaseButton = document.getElementById('font-decrease');
    const resetButton = document.getElementById('font-reset');
    const increaseButton = document.getElementById('font-increase');

    const body = document.body;

    const MIN_FONT_SCALE = 80;
    const MAX_FONT_SCALE = 200;
    const FONT_STEP = 10;

    let enabled = false;
    let fontScale = 100;

    // Сохраняем исходные настройки размера текста
    const originalStyles = new Map();

    // Читаем настройки пользователя
    try {
        enabled = localStorage.getItem('accessibility-mode') === '1';

        const savedScale = parseInt(
            localStorage.getItem('accessibility-font-scale'),
            10
        );

        if (!isNaN(savedScale)) {
            fontScale = Math.max(
                MIN_FONT_SCALE,
                Math.min(MAX_FONT_SCALE, savedScale)
            );
        }
    } catch (error) {
        console.error('Не удалось загрузить настройки доступности');
    }

    // Запоминаем исходные размеры текста
    function saveOriginalStyles() {

        const elements = [
            body,
            ...body.querySelectorAll('*')
        ];

        elements.forEach(function (element) {

            if (originalStyles.has(element)) {
                return;
            }

            const computed = window.getComputedStyle(element);

            const fontSize = parseFloat(computed.fontSize);
            const lineHeight = parseFloat(computed.lineHeight);

            originalStyles.set(element, {
                fontSize: fontSize,

                lineHeight: lineHeight,

                originalFontSize: element.style.getPropertyValue('font-size'),
                originalFontPriority: element.style.getPropertyPriority('font-size'),

                originalLineHeight: element.style.getPropertyValue('line-height'),
                originalLineHeightPriority: element.style.getPropertyPriority('line-height')
            });
        });
    }

    // Восстанавливаем исходное оформление элементов
    function restoreOriginalStyles() {

        originalStyles.forEach(function (styles, element) {

            if (styles.originalFontSize) {
                element.style.setProperty(
                    'font-size',
                    styles.originalFontSize,
                    styles.originalFontPriority
                );
            } else {
                element.style.removeProperty('font-size');
            }

            if (styles.originalLineHeight) {
                element.style.setProperty(
                    'line-height',
                    styles.originalLineHeight,
                    styles.originalLineHeightPriority
                );
            } else {
                element.style.removeProperty('line-height');
            }
        });
    }

    // Применяем выбранный размер текста
    function applyFontScale() {

        if (!enabled || fontScale === 100) {
            restoreOriginalStyles();
            return;
        }

        saveOriginalStyles();

        const multiplier = fontScale / 100;

        originalStyles.forEach(function (styles, element) {

            if (styles.fontSize > 0) {

                element.style.setProperty(
                    'font-size',
                    (styles.fontSize * multiplier) + 'px',
                    'important'
                );
            }

            if (styles.lineHeight > 0) {

                element.style.setProperty(
                    'line-height',
                    (styles.lineHeight * multiplier) + 'px',
                    'important'
                );
            }
        });
    }

    // Обновляем состояние кнопок
    function updateButtons() {

        if (button) {

            button.textContent = enabled
                ? 'Обычная версия'
                : 'Версия для слабовидящих';

            button.setAttribute('aria-pressed', String(enabled));
        }

        if (textControls) {
            textControls.hidden = !enabled;
        }

        if (decreaseButton) {
            decreaseButton.disabled = fontScale <= MIN_FONT_SCALE;
        }

        if (increaseButton) {
            increaseButton.disabled = fontScale >= MAX_FONT_SCALE;
        }

        if (resetButton) {
            resetButton.setAttribute(
                'aria-label',
                'Обычный размер текста. Сейчас ' + fontScale + '%'
            );
        }
    }

    // Сохраняем выбранный режим
    function saveSettings() {

        try {
            localStorage.setItem(
                'accessibility-mode',
                enabled ? '1' : '0'
            );

            localStorage.setItem(
                'accessibility-font-scale',
                String(fontScale)
            );

        } catch (error) {
            console.error('Не удалось сохранить настройки доступности');
        }
    }

    // Восстанавливаем режим при открытии страницы
    body.classList.toggle('accessibility-mode', enabled);

    applyFontScale();
    updateButtons();

    // Переключение режима для слабовидящих
    if (button) {

        button.addEventListener('click', function () {

            enabled = !enabled;

            body.classList.toggle('accessibility-mode', enabled);

            applyFontScale();
            saveSettings();
            updateButtons();
        });
    }

    // Уменьшение шрифта
    if (decreaseButton) {

        decreaseButton.addEventListener('click', function () {

            if (fontScale > MIN_FONT_SCALE) {

                fontScale = Math.max(
                    MIN_FONT_SCALE,
                    fontScale - FONT_STEP
                );

                applyFontScale();
                saveSettings();
                updateButtons();
            }
        });
    }

    // Возврат к обычному размеру
    if (resetButton) {

        resetButton.addEventListener('click', function () {

            fontScale = 100;

            applyFontScale();
            saveSettings();
            updateButtons();
        });
    }

    // Увеличение шрифта
    if (increaseButton) {

        increaseButton.addEventListener('click', function () {

            if (fontScale < MAX_FONT_SCALE) {

                fontScale = Math.min(
                    MAX_FONT_SCALE,
                    fontScale + FONT_STEP
                );

                applyFontScale();
                saveSettings();
                updateButtons();
            }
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
