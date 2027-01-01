<?php
/* Template Name: Каталог самолётов */

// Получение ID страницы
$page_id = get_queried_object_id();

// Получение заголовка страницы
$catalog_title = get_field( 'catalog_title', $page_id ) ?: get_the_title( $page_id );

// Получение описания страницы
$catalog_description = get_field( 'catalog_description', $page_id ) ?: '';

// Получение SEO-текста
$catalog_seo = get_field( 'catalog_seo', $page_id ) ?: '';

get_header();  
?>

<main class="site-main page-catalog">

	<?php while ( have_posts() ) : the_post(); ?>

        <!-- Шапка страницы -->
        <?php
            get_template_part( 'template-parts/components/pages/page-header', null, [
                'title' => $catalog_title,
                'description' => $catalog_description,
                'modifier' => 'split',
                'show_breadcrumbs' => true,
            ] );
        ?>

        <!-- Компонент каталога самолётов -->
        <?php
            get_template_part( 'template-parts/sections/catalog/catalog', null, 
                [
                    'query_args' => [
                        'post_type' => 'airliner',
                        'posts_per_page' => 9,
                        'post_status' => 'publish',
                    ],

                    'show_toolbar' => true,
                    'show_filters' => true,
                    'show_load_more' => true,

                    'card_view' => 'grid',
                ] 
            );
        ?>

        <!-- SEO-текст каталога -->
        <?php if ( ! empty( $catalog_seo ) ) : ?>
            <section class="section section--alt page-catalog__seo">
                <div class="container container--narrow">
                    <div class="entry-content">
                        <?php echo wp_kses_post( $catalog_seo ); ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- Вывод кастомных секций -->
        <?php get_template_part( 'template-parts/builder' ); ?>
    
    <?php endwhile; ?>

</main>

<?php get_footer(); ?>