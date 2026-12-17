<?php
    // CTA-секция блога и категорий

    get_template_part( 'template-parts/sections/shared/cta-block', null, [
        'section_image' => get_template_directory_uri() . '/public/images/cta-bg.webp',
        'section_title' => 'Будьте в курсе мира авиации!',
        'section_description' => 'Подписывайтесь на наши обновления, следите за новыми публикациями и открывайте для себя ещё больше интересного о гражданской авиации.',
        'section_button' => [
            'url' => '/airliners/',
            'title' => 'Подписаться на рассылку',
            'target' => '_self',
        ],
    ] );
?>