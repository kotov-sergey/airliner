<?php
// Шаблон страницы Блога

// Получение ID страницы для блога
$blog_page_id = get_option( 'page_for_posts' );

// Получение заголовка страницы блога
$blog_title = get_field( 'blog_title', $blog_page_id ) ?: 'Блог';

// Получение описания страницы блога
$blog_description = get_field( 'blog_description', $blog_page_id ) ?? '';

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

    <!-- Навигация по категориям блога -->
    <div class="blog-categories">
        <div class="container">
            <?php get_template_part( 'template-parts/components/navigation/blog-nav' ); ?>
        </div>
    </div>    

    <?php if ( have_posts() ) : the_post(); ?>

        <!-- Featured-пост -->
        <section class="section blog-featured section--alt">
            <div class="container">

                <!-- Заголовок Featured-поста -->
                <?php
                    get_template_part( 'template-parts/components/ui/section-header', null, [
                        'number' => '01',
                        'data' => [
                            'header_label' => 'Редакция',
                            'header_title' => 'Выбор редакции',
                            'header_description' => 'Ознакомьтесь с выбором нашей редакции'
                        ]
                    ] );
                ?>

                <!-- Карточка Featured-поста -->
                <?php 
                    get_template_part( 'template-parts/components/cards/card-post', null, [
                        'layout' => 'featured'
                    ] );
                ?>
            </div>
        </section>

        <!-- Свежие материалы -->
        <?php if ( have_posts() ) : ?>
            <section class="section blog-fresh">
                <div class="container">

                    <!-- Заголовок секции свежие материалы -->
                    <?php
                        get_template_part( 'template-parts/components/ui/section-header', null, [
                            'number' => '02',
                            'data' => [
                                'header_label' => 'Материалы',
                                'header_title' => 'Свежие материалы',
                                'header_description' => 'Ознакомьтесь со свежими материалами'
                            ]
                        ] );
                    ?>
                    
                    <!-- Bento-сетка постов -->
                    <div class="l-bento-grid">
                        <?php
                            for ( $i = 0; $i < 3; $i++ ) {
                                if ( ! have_posts() ) break;
                                $card_variant = ( $i === 0 ) ? 'featured' : 'compact';

                                the_post();
                                get_template_part( 'template-parts/components/cards/card-post', null, [
                                    'layout' => 'overlay',
                                    'variant' => $card_variant
                                ] );
                            }
                        ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- Все публикации -->
        <?php if ( have_posts() ) : ?>
            <section class="section blog-archive section--alt">
                <div class="container">

                    <!-- Заголовок секции все публикации -->
                    <?php
                        get_template_part( 'template-parts/components/ui/section-header', null, [
                            'number' => '03',
                            'data' => [
                                'header_label' => 'Публикации',
                                'header_title' => 'Все публикации',
                                'header_description' => 'Ознакомьтесь со всеми публикациями'
                            ]
                        ] );
                    ?>

                    <!-- Сетка записей -->
                    <div class="l-grid l-grid--3">
                        <?php 
                            while ( have_posts() ) : the_post();
                                get_template_part( 'template-parts/components/cards/card-post' );
                            endwhile;
                        ?>
                    </div>

                    <!-- Пагинация -->
                    <div class="blog-pagination">
                        <?php
                            the_posts_pagination( [
                                'prev_text' => '← Назад',
                                'next_text' => 'Вперед →',
                                'class'     => 'pagination',
                            ] );
                        ?>
                    </div>


                </div>
            </section>
        <?php endif; ?>

    <?php else : ?>

        <!-- Пустое состояние -->
        <section class="section blog-empty empty-state">
            <div class="container">
                <p class="empty-state__text">Извините, на данный момент публикаций не найдено.</p>
            </div>
        </section>

    <?php endif; ?>

    <!-- Секции конструктора страницы -->
    <?php
        get_template_part( 'template-parts/builder', null, [
            'page_id' => $blog_page_id
        ] ); 
    ?>
        
</main>

<?php get_footer(); ?>