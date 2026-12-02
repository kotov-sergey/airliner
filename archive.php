<?php
// Универсальный шаблон для всех типов архивов

// Получение заголовка страницы архива
$archive_title = get_the_archive_title();

get_header();
?>

<main class="site-main page-archive">
    <div class="container">

        <!-- Шапка страницы архива-->
        <?php
            get_template_part( 'template-parts/components/pages/page-header', null, [
                'title' => $archive_title
            ] );
        ?>

        <?php if ( have_posts() ) : ?>

            <!-- Сетка записей -->
            <div class="l-grid l-grid--3">

                <?php while ( have_posts() ) : the_post(); ?>
                    <?php get_template_part( 'template-parts/components/cards/card-post' ); ?>
                <?php endwhile; ?>

            </div>

            <!-- Пагинация архива -->
            <div class="page-archive__pagination">
                <?php
                    the_posts_pagination( [
                        'prev_text' => '← Назад',
                        'next_text' => 'Вперёд →',
                        'class'     => 'pagination',
                    ] );
                ?>
            </div>
        
        <?php else : ?>

            <!-- Пустое состояние архива -->
            <div class="empty-state page-archive__empty">
                <p class="empty-state__text">В этом разделе пока нет опубликованных статей.</p>
            </div>

        <?php endif; ?>
        
    </div>
</main>

<?php get_footer(); ?>