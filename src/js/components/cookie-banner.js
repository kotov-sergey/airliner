// Уведомление о cookie

function initCookieBanner() {
    const banner = document.getElementById('cookieBanner');
    const acceptBtn = document.getElementById('cookieAcceptBtn');
    const declineBtn = document.getElementById('cookieDeclineBtn');

    if (!banner || !acceptBtn || !declineBtn) return;

    const STORAGE_KEY = 'airliner_cookie_consent';

    // Немедленное скрытие баннера
    const hideBannerImmediately = () => {
        banner.hidden = true;
    };

    // Скрытие баннера с анимацией
    const hideBanner = () => {
        banner.classList.add('is-hidden');

        const handleTransitionEnd = (event) => {
            if (event.target !== banner || event.propertyName !== 'opacity') {
                return;
            }

            banner.hidden = true;
            banner.removeEventListener('transitionend', handleTransitionEnd);
        };

        // При отключённой анимации transitionend не сработает
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            hideBannerImmediately();
            return;
        }

        banner.addEventListener('transitionend', handleTransitionEnd);
    };

    // Сохранение выбора пользователя
    const saveConsent = (consent) => {
        try {
            localStorage.setItem(STORAGE_KEY, consent);
        } catch (error) {
            console.error('Не удалось сохранить выбор cookie:', error);
        }

        hideBanner();
    };

    // Проверка ранее сохранённого выбора
    try {
        const savedConsent = localStorage.getItem(STORAGE_KEY);

        if (savedConsent === 'accepted' || savedConsent === 'declined') {
            hideBannerImmediately();
        }
    } catch (error) {
        console.error('Не удалось прочитать настройки cookie:', error);
    }

    // Обработчики кнопок
    acceptBtn.addEventListener('click', () => {
        saveConsent('accepted');
    });

    declineBtn.addEventListener('click', () => {
        saveConsent('declined');
    });
}

// Инициализация после загрузки DOM
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCookieBanner);
} else {
    initCookieBanner();
}