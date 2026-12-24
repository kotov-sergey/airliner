import Swiper from 'swiper';
import { Navigation, Thumbs, FreeMode, Grid } from 'swiper/modules';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/thumbs';
import 'swiper/css/free-mode';
import 'swiper/css/grid';

// Инициализируем слайдер с миниатюрами
const thumbsSwiper = new Swiper('.thumbs-swiper', {
    modules: [FreeMode, Grid],
    spaceBetween: 10,
    slidesPerView: 3,

    grid: {
        rows: 1,
        fill: 'row',
    },

    freeMode: true,
    watchSlidesProgress: true,

    breakpoints: {

        768: {
            slidesPerView: 4,
        },

        1200: {
            slidesPerView: 2,

            grid: {
                rows: 4,
                fill: 'row',
            },
        },
    },
} );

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