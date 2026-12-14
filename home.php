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
            'show_breadcrumbs' => true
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

                    $index = 0; // Счётчик выведенных секций

                    foreach ( $categories as $category ) :

                        $is_bento = ( $index % 2 === 0 );
                        $grid_modifier = $is_bento ? 'blog-section__list blog-section__list--bento' : 'blog-section__list';

                        // Запрос последних постов текущей рубрики и её подрубрик
                        $posts_query = new WP_Query( [ 
                            'post_type' => 'post',
                            'posts_per_page' => 3,
                            'cat' => $category->term_id,
                            'ignore_sticky_posts' => true,

                        ] );

                        if ( $posts_query->have_posts() ) :
                        ?>
                            <!-- Основная секция с сеткой рубрик -->
                            <div class="blog-section">

                                <!-- Заголовок секции -->
                                <div class="blog-section__header">
                                    <h2 class="blog-section__title">
                                        <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
                                            <?php echo esc_html( $category->name ); ?>
                                        </a>
                                    </h2>
                                </div>

                                <!-- Сетка постов -->
                                <div class="<?php echo esc_attr( $grid_modifier ); ?>">
                                    <?php 
                                        while( $posts_query->have_posts() ) :
                                        $posts_query->the_post();

                                            get_template_part( 'template-parts/components/cards/card-post' );

                                        endwhile;
                                    ?>
                                </div>

                                <div class="blog-section__action">
                                    <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="btn btn--secondary blog-section__button">
                                        Перейти в рубрику
                                    </a>
                                </div>

                            </div>

                            <?php $index ++;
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
            'page_id' => $page_id
        ] ); 
    ?>
        
</main>

<?php get_footer(); ?>