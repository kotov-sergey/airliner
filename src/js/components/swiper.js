import Swiper from 'swiper';
import { Navigation, Thumbs, FreeMode } from 'swiper/modules';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/thumbs';
import 'swiper/css/free-mode';

// Инициализируем слайдер с миниатюрами
const thumbsSwiper = new Swiper('.thumbs-swiper', {
    modules: [FreeMode],
    spaceBetween: 10,
    slidesPerView: 4,
    freeMode: true,
    watchSlidesProgress: true,
});

// Инициализируем основной слайдер, передавая ему миниатюры
const mainSwiper = new Swiper( '.main-swiper', {
    modules: [Navigation, Thumbs],
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    thumbs: {
        swiper: thumbsSwiper,
    },
} );