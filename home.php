<?php
// Шаблон страницы Блога

// Получение ID страницы блога
$page_id = get_option( 'page_for_posts' );

// Получение заголовка страницы блога
$blog_title = get_field( 'blog_title', $page_id ) ?: 'Блог';

// Получение описания страницы блога
$blog_description = get_field( 'blog_description', $page_id ) ?? '';

get_header();
?>

<main class="site-main page-blog">

    <!-- Шапка страницы -->
    <?php
        get_template_part( 'template-parts/components/pages/page-header', null, [
            'title' => $blog_title,
            'description' => $blog_description,
            'show_breadcrumbs' => true,
        ] );
    ?>

    <!-- Основной контент страницы -->
    <div class="page-blog__content">
        <div class="container">

            <?php
                // Получение родительских рубрик верхнего уровня
                $categories = get_categories( [
                    'taxonomy' => 'category',
                    'parent' => 0,
                    'hide_empty' => true,
                    'orderby' => 'name',
                    'order' => 'ASC',
                ] );

                if ( ! empty( $categories ) ) :

                    $index = 0;

                    foreach ( $categories as $category ) :

                        // Определение раскладки секции
                        $is_bento = ( $index % 2 === 0 );

                        $grid_modifier = $is_bento
                            ? 'l-grid l-grid--4 l-grid--bento blog-section__list'
                            : 'l-grid l-grid--4 blog-section__list';

                        $posts_per_page = $is_bento ? 5 : 4;

                        // Запрос последних постов рубрики и её подрубрик
                        $posts_query = new WP_Query( [
                            'post_type' => 'post',
                            'posts_per_page' => $posts_per_page,
                            'cat' => $category->term_id,
                            'ignore_sticky_posts' => true,
                            'no_found_rows' => true,
                        ] );

                        if ( $posts_query->have_posts() ) :
                        ?>

                            <!-- Секция рубрики -->
                            <section
                                class="blog-section"
                                aria-labelledby="blog-category-<?php echo esc_attr( $category->term_id ); ?>"
                            >

                                <!-- Заголовок секции -->
                                <div class="blog-section__header">
                                    <h2
                                        class="blog-section__title"
                                        id="blog-category-<?php echo esc_attr( $category->term_id ); ?>"
                                    >
                                        <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
                                            <?php echo esc_html( $category->name ); ?>
                                        </a>
                                    </h2>
                                </div>

                                <!-- Сетка постов -->
                                <div class="<?php echo esc_attr( $grid_modifier ); ?>">
                                    <?php
                                        while ( $posts_query->have_posts() ) :
                                            $posts_query->the_post();

                                            get_template_part( 'template-parts/components/cards/card-post' );

                                        endwhile;
                                    ?>
                                </div>

                                <!-- Переход в рубрику -->
                                <div class="blog-section__action">
                                    <a
                                        href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"
                                        class="btn btn--secondary blog-section__button"
                                    >
                                        Перейти в рубрику
                                    </a>
                                </div>

                            </section>

                            <?php
                                $index++;
                        endif;

                        wp_reset_postdata();

                    endforeach;
                endif;
            ?>

        </div>
    </div>

    <!-- Секции конструктора страницы -->
    <?php
        get_template_part( 'template-parts/builder', null, [
            'page_id' => $page_id,
        ] );
    ?>

</main>

<?php get_footer(); ?>