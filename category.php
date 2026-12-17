<?php
// Шаблон страницы категории

// Получение объекта родительской категории
$category = get_queried_object();

// Получение заголовка категории
$category_title = $category->name;

// Получение описания категории
$category_description = $category->description;

get_header();
?>

<main class="site-main page-category">

    <!-- Шапка страницы -->
    <?php
        get_template_part( 'template-parts/components/pages/page-header', null, [
            'title' => $category_title,
            'description' => $category_description,
            'show_breadcrumbs' => true
        ] );
    ?>

    <!-- Основной контент страницы -->
    <div class="blog-content">
        <div class="container">

            <?php
                // Получение всех прямых дочерних подкатегорий
                $subcategories = get_categories( [
                    'parent' => $category->term_id,
                    'hide_empty' => false,
                    'orderby' => 'name',
                    'order' => 'ASC',
                ] );

                // Если есть дочерние категории
                if ( ! empty( $subcategories ) ) :

                    $index = 0;

                    foreach ( $subcategories as $subcategory ) :

                        // Определение раскладки секции
                        $is_bento = ( $index % 2 === 0 );

                        $grid_modifier = $is_bento
                            ? 'l-grid l-grid--4 l-grid--bento blog-section__list'
                            : 'l-grid l-grid--4 blog-section__list';

                        $posts_per_page = $is_bento ? 5 : 4;

                        // Запрос записей конкретной подкатегории
                        $posts_query = new WP_Query( [
                            'post_type' => 'post',
                            'post_status' => 'publish',
                            'category__in' => [ $subcategory->term_id ],
                            'posts_per_page' => $posts_per_page,
                            'ignore_sticky_posts' => true,
                            'no_found_rows' => true,
                        ] );

                        if ( $posts_query->have_posts() ) :
                        ?>

                            <!-- Секция рубрики -->
                            <section class="blog-section" aria-labelledby="blog-category-<?php echo esc_attr( $subcategory->term_id ); ?>">

                                <!-- Заголовок секции -->
                                <div class="blog-section__header">
                                    <h2 class="blog-section__title" id="blog-category-<?php echo esc_attr( $subcategory->term_id ); ?>">
                                        <a href="<?php echo esc_url( get_category_link( $subcategory->term_id ) ); ?>">
                                            <?php echo esc_html( $subcategory->name ); ?>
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

                                <!-- Переход в категорию -->
                                <div class="blog-section__action">
                                    <a href="<?php echo esc_url( get_category_link( $subcategory->term_id ) ); ?>" class="btn btn--secondary blog-section__button">
                                        Перейти в категорию
                                    </a>
                                </div>

                            </section>

                            <?php
                            $index++;
                        endif;

                        wp_reset_postdata();

                    endforeach;

                else :

                    // Запрос записей текущей категории
                    $posts_query = new WP_Query( [
                        'post_type' => 'post',
                        'post_status' => 'publish',
                        'cat' => $category->term_id,
                        'posts_per_page' => 8,
                        'ignore_sticky_posts' => true,
                    ] );

                    if ( $posts_query->have_posts() ) :
                    ?>

                        <!-- Сетка постов конечной категории -->
                        <div class="l-grid l-grid--4 l-grid--bento blog-section__list" data-category-posts>
                            <?php
                                while ( $posts_query->have_posts() ) :
                                    $posts_query->the_post();

                                    get_template_part( 'template-parts/components/cards/card-post' );

                                endwhile;
                            ?>
                        </div>

                        <!-- Кнопка подгрузки -->
                        <?php if ( $posts_query->max_num_pages > 1 ) : ?>
                            <div class="blog-section__action">
                                <button class="btn btn--secondary" type="button" data-load-more>
                                    Показать ещё
                                </button>
                            </div>
                        <?php endif; ?>

                    <?php else : ?>

                        <!-- Пустая категория -->
                        <div class="empty-state">
                            <p class="empty-state__text">В этой категории пока нет публикаций.</p>
                        </div>

                    <?php endif;

                    wp_reset_postdata();

                endif;
            ?>

        </div>
    </div>

    <!-- CTA-секция блога -->
    <?php get_template_part( 'template-parts/components/blog/blog-cta' ); ?>

</main>

<?php get_footer(); ?>