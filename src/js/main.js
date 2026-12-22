// Импорт основных стилей сайта
import '../scss/main.scss';

import './components/glightbox.js'; // Подключение Glightbox для изображений
import './components/swiper.js'; // Подключение Swiper для галереи

import './components/scroll-button.js'; // Кнопка перехода к секции (скролл)
import './components/back-to-top.js'; // Кнопка прокрутки вверх
import './components/cookie-banner.js'; // Уведомление о cookie

import './components/burger-menu.js'; // Бургер-меню сайта
import './components/catalog-filter.js'; // Подключение AJAX-фильтров
import './components/catalog-filter-accordion.js'; // Аккордеон для блока фильтрации

import {initCatalogView } from './components/catalog-view.js' // Панель поиска и сортировки каталога
import { initCompare } from './components/compare.js'; // Вывод авиалайнеров для сравнения
import { initFavorites } from './components/favorites.js'; // Вывод избранных авиалайнеров
import { initNotificationToast } from './components/notification-toast.js'; // Уведомление о добавленных/удаленных авиалайнерах

document.addEventListener( 'DOMContentLoaded', () => {
    initCompare();
    initFavorites();
    initCatalogView();
    initNotificationToast();
} );