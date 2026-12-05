// Мобильная навигация сайта

document.addEventListener('DOMContentLoaded', () => {
    const burger = document.querySelector('.header__burger');
    const burgerText = burger?.querySelector('.header__burger-text');
    const nav = document.querySelector('.header__nav');

    if (!burger || !burgerText || !nav) return;

    const desktopMedia = window.matchMedia('(min-width: 1024px)');

    // Открытие и закрытие меню
    const toggleMenu = (isOpen) => {
        burger.classList.toggle('active', isOpen);
        nav.classList.toggle('active', isOpen);

        burger.setAttribute('aria-expanded', String(isOpen));
        burgerText.textContent = isOpen ? 'Закрыть меню' : 'Открыть меню';

        nav.inert = !isOpen;
    };

    // Синхронизация состояния при изменении ширины экрана
    const syncMenu = () => {
        if (desktopMedia.matches) {
            toggleMenu(false);
            nav.inert = false;
        } else {
            toggleMenu(false);
        }
    };

    // Открытие и закрытие по клику
    burger.addEventListener('click', () => {
        if (desktopMedia.matches) return;

        const isOpen = burger.getAttribute('aria-expanded') === 'true';

        toggleMenu(!isOpen);
    });

    // Закрытие по Escape
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && burger.classList.contains('active')) {
            toggleMenu(false);
            burger.focus();
        }
    });

    // Закрытие после перехода по ссылке
    nav.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            toggleMenu(false);
        }
    });

    desktopMedia.addEventListener('change', syncMenu);

    syncMenu();
});