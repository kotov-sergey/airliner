<?php
// Общий шаблон таксономии

// Получение общего объекта таксономии
$current_term = get_queried_object();

// Проверка на соответствие тип класса термина
if ( ! ( $current_term instanceof WP_Term ) ) {
    get_header();
    get_footer();
    return;
}

// Получение заголовка таксономии
$hero_title = $current_term->name;

// Получение описания таксономии
$hero_description = $current_term->description;

// Получение поля SEO-текста
$seo_text = get_field( 'seo_text', 'term_' . $current_term->term_id );

get_header();
?>

<main class="site-main page-taxonomy">

    <!-- Hero-секция -->
    <?php
        get_template_part( 'template-parts/components/pages/page-header', null, [
            'title' => $hero_title,
            'description' => $hero_description,
            'modifier' => 'page-header--large',
            'show_breadcrumbs' => true
        ] );
    ?>

    <!-- Компонент каталога авиалайнеров -->
    <?php
        global $wp_query;

        get_template_part( 'template-parts/sections/catalog/catalog', null, 
            [
                'query' => $wp_query,

                'show_toolbar' => true,
                'show_filters' => true,
                'show_load_more' => true,

                'card_view' => 'grid',
                'empty_message' => 'В этой категории пока нет авиалайнеров.',
            ]
        );
    ?>

    <!-- Связанные статьи таксономии -->
    <?php 
        get_template_part( 'template-parts/sections/post/post-related-by-term', null, [
            'term' =>$current_term
        ] );
    ?>

    <!-- SEO-текст таксономии -->
    <?php if ( ! empty( $seo_text ) ) : ?>
        <section class="section taxonomy-seo">
            <div class="container container--narrow">
                <div class="entry-content">
                    <?php echo wp_kses_post( $seo_text ); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</main>

<?php get_footer(); ?>