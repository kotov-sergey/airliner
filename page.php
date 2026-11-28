<?php
// Общий шаблон страницы

get_header();
?>

<main class="site-main page-default">

    <?php while ( have_posts() ) : the_post(); ?>

        <!-- Шапка страницы -->
        <?php 
            get_template_part( 'template-parts/components/pages/page-header', null, [
                'show_breadcrumbs' => true
            ] ); 
        ?>

        <!-- Основной контент -->
        <section class="section page-content">
            <div class="container">

                <!-- Контент страницы -->
                <?php if ( trim( get_the_content() ) ) : ?>
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                <?php endif; ?>
            
            </div>
        </section>

        <!-- Произвольные секции -->
        <?php get_template_part( 'template-parts/builder' ); ?>

  <?php endwhile; ?>

</main>

<?php get_footer(); ?>