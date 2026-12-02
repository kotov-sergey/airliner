<?php
/* Template Name: Каталог авиалайнеров */

// Получение ID страницы
$page_id = get_queried_object_id();

// Получение заголовка страницы
$catalog_title = get_field( 'catalog_title', $page_id ) ?: get_the_title( $page_id );

// Получение описания страницы
$catalog_description = get_field( 'catalog_description', $page_id ) ?: '';

// Краткий текст-описание каталога
$catalog_text = get_field( 'catalog_text', $page_id ) ?: '';

get_header();  
?>

<main class="site-main page-catalog">

	<?php while ( have_posts() ) : the_post(); ?>

        <!-- Шапка страницы -->
        <?php
            get_template_part( 'template-parts/components/pages/page-header', null, [
                'title' => $catalog_title,
                'description' => $catalog_description,
                'show_breadcrumbs' => true
            ] );
        ?>

        <!-- Компонент каталога авиалайнеров -->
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

        <!-- Краткий текст-описание каталога -->
        <?php if ( ! empty( $catalog_text ) ) : ?>
            <section class="section section--alt page-catalog__text">
                <div class="container container--narrow">

                    <!-- Заголовок секции -->
                    <?php 
                        get_template_part( 'template-parts/components/ui/section-header', null, [
                            'data' => [
                                'header_title' => 'О каталоге гражданских авиалайнеров',
                                'header_alignment' => 'column',
                            ]
                        ] );
                    ?>
                    
                    <!-- Текст секции -->
                    <div class="entry-content">
                        <?php echo wp_kses_post( $catalog_text ); ?>
                    </div>
                    
                </div>
            </section>
        <?php endif; ?>

        <!-- Вывод кастомных секций -->
        <?php get_template_part( 'template-parts/builder' ); ?>
    
    <?php endwhile; ?>

</main>

<?php get_footer(); ?>