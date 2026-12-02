<?php
// Шаблон страницы категории

// Получение объекта категории
$category = get_queried_object();

// Получение заголовка категории
$category_title = $category->name;

// Получение описания категории
$category_description = $category->description;

// Определение номера текущей страницы категории
$paged = max( 1, (int) get_query_var( 'paged' ) );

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

    <!-- Навигация по категориям блога -->
    <div class="category-tags">
        <div class="container">
            <?php get_template_part( 'template-parts/components/navigation/blog-nav' ); ?>
        </div>
    </div>    

    <!-- Featured-пост -->
    <?php if ( $paged === 1 && have_posts() ) : the_post(); ?>
        <section class="section category-featured">
            <div class="container">

                <!-- Заголовок секции Featured-поста -->
                <?php
                    get_template_part( 'template-parts/components/ui/section-header', null, [
                        'number' => '01',
                        'data' => [
                            'header_label' => 'Редакция',
                            'header_title' => 'Выбор редакции',
                            'header_description' => 'Ознакомьтесь с выбором нашей редакции',
                        ]
                    ] );
                ?>

                <!-- Главная карточка поста -->
                <?php 
                    get_template_part( 'template-parts/components/cards/card-post', null, [
                        'layout' => 'featured'
                    ]);
                ?>

            </div>
        </section>
    <?php endif; ?>

    <!-- Все статьи категории -->
    <?php if ( have_posts() ) : ?>
        <section class="section category-archive section--alt">
            <div class="container">

                <!-- Заголовок секции всех статей -->
                <?php
                    get_template_part( 'template-parts/components/ui/section-header', null, [
                        'number' => '02',
                        'data' => [
                            'header_label' => 'Рубрики',
                            'header_title' => 'Все статьи рубрики',
                            'header_description' => 'Ознакомьтесь со всеми статьями данной рубрики',
                        ]
                    ] );
                ?>               

                <!-- Сетка записей -->
                <div class="l-grid l-grid--3">
                    <?php 
                        while ( have_posts() ) : the_post();
                            get_template_part( 'template-parts/components/cards/card-post');
                        endwhile;
                    ?>
                </div>

                <!-- Пагинация архива статей -->
                <div class="page-category__pagination">
                    <?php
                        the_posts_pagination( [
                            'prev_text' => '← Назад',
                            'next_text' => 'Вперёд →',
                            'class'     => 'pagination',
                        ] );
                    ?>
                </div>

            </div>
        </section>

    <?php else : ?>

        <!-- Пустое состояние -->
        <section class="section empty-state category-empty">
            <div class="container">
                <p class="empty-state__text">В этой рубрике пока нет записей.</p>
            </div>
        </section>

    <?php endif; ?>

    <!-- Секции конструктора категории -->
    <?php
        get_template_part( 'template-parts/builder', null, [
            'page_id' => 'category_' . $category->term_id,
        ] ); 
    ?>

</main>

<?php get_footer(); ?>