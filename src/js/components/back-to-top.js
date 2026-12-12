// Кнопка возвращения наверх

function initBackToTop() {
    const button = document.getElementById('backToTop');

    if (!button) return;

    const SCROLL_THRESHOLD = 400;

    // Проверка положения страницы
    const updateButtonVisibility = () => {
        button.classList.toggle(
            'is-visible',
            window.scrollY > SCROLL_THRESHOLD
        );
    };

    // Возвращение в начало страницы
    const scrollToTop = () => {
        const prefersReducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        window.scrollTo({
            top: 0,
            behavior: prefersReducedMotion ? 'auto' : 'smooth',
        });
    };

    // Обработчики событий
    window.addEventListener('scroll', updateButtonVisibility, {
        passive: true,
    });

    button.addEventListener('click', scrollToTop);

    // Проверка при первоначальной загрузке
    updateButtonVisibility();
}

// Инициализация после загрузки DOM
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initBackToTop);
} else {
    initBackToTop();
}