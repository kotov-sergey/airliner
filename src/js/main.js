// Импорт стилей (Vite сам выделит их в отдельный CSS файл при билде)
import '../scss/main.scss';

import './components/burger-menu.js'; // Скрипт бургер-меню
import './components/scroll-button.js'; // Скрипт кнопки hero-секции
import './components/gallery.js'; // Скрипт подключения галереи Glightbox
import './components/catalog-filter.js'; // Скрипт для подключения AJAX-фильтров
import './components/catalog-filter-accordion.js'; // Скрипт аккардеона блока фильтрации
import './components/cookie-banner.js'; // Уведомление о cookie

import {initCatalogView } from './components/catalog-view.js' // Скрипт панели поиска и сортировки каталога

import { initCompare } from './components/compare.js'; // Скрипт обработки и вывода авиалайнеров для сравнения

import { initFavorites } from './components/favorites.js'; // Скрипт обработки и вывода избранных авиалайнеров

import { initNotificationToast } from './components/notification-toast.js'; // Скрипт обработки авиалайнеров для сравнения и избранных

document.addEventListener('DOMContentLoaded', () => {
    initCompare();
    initFavorites();
    initCatalogView();
    initNotificationToast();
});
