<?php
/* Template Name: Производители самолётов */

// Получение заголовка страницы
$page_title = get_field( 'page_title' ) ?: get_the_title();

// Получение описания страницы
$page_description = get_field( 'page_description' ) ?: '';

// Получение SEO-текста страницы
$page_text = get_field( 'page_text' ) ?: '';

$brands = get_terms( [
    'taxonomy' => 'manufacturer',
    'hide_empty' => true,
    'orderby' => 'name',
    'order' => 'ASC',
] );

get_header();
?>

<main class="site-main page-brands">

    <!-- Шапка страницы -->
    <?php
        get_template_part( 'template-parts/components/pages/page-header', null, [
            'title' => $page_title,
            'description' => $page_description,
            'show_breadcrumbs' => true,
        ] );
    ?>

    <!-- Сетка производителей -->
    <?php if ( ! empty( $brands ) && ! is_wp_error( $brands ) ) : ?>
        <section class="section page-brands__brands">
            <div class="container">
                
                <div class="l-grid l-grid--4 page-brands__grid">

                    <?php foreach( $brands as $brand ) : ?>
                        <?php 
                            get_template_part( 'template-parts/components/cards/card-brand', null, [
                                'current_brand' => $brand,
                            ] ); 
                        ?>
                    <?php endforeach; ?>

                </div>

            </div>
        </section>
    <?php endif; ?>

    <!-- SEO-текст страницы -->
    <?php if ( ! empty( $page_text ) ) : ?>
        <section class="section section--alt page-brands__text">
            <div class="container container--narrow">
                <div class="entry-content">
                    <?php echo wp_kses_post( $page_text ); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Вывод кастомных секций -->
    <?php get_template_part( 'template-parts/builder' ); ?>

</main>

<?php get_footer(); ?>