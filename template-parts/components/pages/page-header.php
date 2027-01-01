<?php
// Универсальная шапка страницы (Page-header)

$title = $args['title'] ?? get_the_title(); // Заголовок секции
$description = $args['description'] ?? ''; // Описание секции
$bg_image = $args['bg_image'] ?? null; // Фон секции

$cta_text = $args['cta_text'] ?? ''; // Текст CTA-кнопки
$cta_url = $args['cta_url'] ?? ''; // Ссылка CTA-кнопки
$cta_target = $args['cta_target'] ?? '_self'; // Способ перехода CTA-кнопки

$aside = $args['aside'] ?? ''; // Дополнительный блок
$show_meta = $args['show_meta'] ?? false; // Мета-данные секции (для записей)
$show_breadcrumbs = $args['show_breadcrumbs'] ?? false; // Хлебные крошки
$scroll_target = $args['scroll_target'] ?? ''; // Кнопка-якорь секции

$placeholder = get_template_directory_uri() . '/public/images/page-header-background.png';

$modifier = $args['modifier'] ?? 'default'; // Модификатор секции

$allowed_modifiers = [ 'hero', 'split', 'default' ];

if ( ! in_array( $modifier, $allowed_modifiers, true ) ) {
    $modifier = 'default';
}

$page_header_classes = [
    'page-header',
    'page-header--' . $modifier,
];
?>

<header class="<?php echo esc_attr( implode( ' ', $page_header_classes ) ); ?>">

    <!-- Фоновое изображение секции -->
    <div class="page-header__background">

        <!-- Если есть изображение — берем его, если нет — ставим заглушку -->
		<?php if ( $bg_image ) : ?>
		    <?php 
                echo wp_get_attachment_image( $bg_image, 'full', false, [
                    'class' => 'page-header__image',
                    'alt' => '',
                    'loading' => 'eager',
                    'fetchpriority' => 'high'
                ] ); 
        ?>

        <?php elseif ( is_singular( 'post' ) && has_post_thumbnail() ) : ?>

            <!-- Текущее изображение записи -->
            <?php
                the_post_thumbnail( 'full', [
                    'class'=> 'page-header__image',
                    'alt' => '',
                    'loading' => 'eager',
                    'fetchpriority'=>'high'
                ] );
            ?>

        <?php else : ?>

            <!-- Вывод картинки фона-заглушки -->
            <img 
                src="<?php echo esc_url( $placeholder ); ?>"
                alt=""
                class="page-header__image"
                loading="eager"
                fetchpriority="high"
            />

        <?php endif; ?>

        <div class="page-header__overlay"></div>

     </div>
 
    <div class="container page-header__container">

        <!-- Контент секции -->
        <div class="page-header__content">

            <!-- Хлебные крошки -->
            <?php if ( $show_breadcrumbs && function_exists( 'rank_math_the_breadcrumbs' ) ) : ?>
                <div class="breadcrumbs breadcrumbs--inverse page-header__breadcrumbs">
                    <?php rank_math_the_breadcrumbs(); ?>
                </div>
            <?php endif; ?>           

            <!-- Мета-данные секции (для записей) -->
            <?php if ( $show_meta && is_singular( 'post' ) ) : ?>
                <div class="page-header__meta">
                    <?php get_template_part( 'template-parts/components/posts/post-category' ); ?>
                    <?php get_template_part( 'template-parts/components/posts/post-meta' ); ?>
                </div>
            <?php endif; ?>

            <!-- Заголовок секции -->
            <h1 class="page-header__title"><?php echo esc_html( $title ); ?></h1>

            <!-- Описание секции -->
            <?php if ( ! empty( $description ) ) : ?>
                <div class="page-header__description">
                    <?php echo wp_kses_post( wpautop( $description ) ); ?>
                </div>
            <?php endif; ?>

            <!-- CTA-кнопка -->
            <?php if ( ! empty( $cta_text ) && ! empty( $cta_url ) ) : ?>
                <div class="page-header__actions">
                    <a
                        href="<?php echo esc_url( $cta_url ); ?>"
                        class="btn btn--lg btn--primary"
                        <?php if ( $cta_target ) : ?>
                            target="<?php echo esc_attr( $cta_target ); ?>"
                        <?php endif; ?>
                        <?php if ( $cta_target === '_blank' ) : ?>
                            rel="noopener noreferrer"
                        <?php endif; ?>
                    >
                        <?php echo esc_html( $cta_text ); ?>
                    </a>
                </div>
            <?php endif; ?>

        </div>

        <!-- Дополнительный блок -->
        <?php if ( is_array( $aside) && ! empty( $aside['template'] ) ) : ?>
            <div class="page-header__aside">
                <?php
                    get_template_part(
                        $aside['template'],
                        null,
                        $aside['args'] ?? []
                    );
                ?>
            </div>
        <?php endif; ?>

   </div>

    <!-- Кнопка-якорь секции -->
    <?php if ( $scroll_target ) : ?>
        <button 
            type="button" 
            class="page-header__scroll-btn" 
            data-target="<?php echo esc_attr( $scroll_target ); ?>"
            aria-label="Прокрутить к следующей секции"
        >
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    <?php endif; ?>

</header>