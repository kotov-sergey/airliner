<?php 
// Шаблон детальной страницы авиалайнера

get_header();
?>

<main class="page-airliner">

	<?php while ( have_posts() ) : the_post(); ?>
		
		<!-- Hero-секция -->
		<?php get_template_part( 'template-parts/airliner/airliner', 'hero' ); ?>

		<!-- Галерея -->
		<?php get_template_part( 'template-parts/airliner/airliner', 'gallery' ); ?>

		<!-- Технические характеристики -->
		<?php get_template_part( 'template-parts/airliner/airliner', 'specs' ); ?>

		<!-- Основной контент -->
		<?php get_template_part( 'template-parts/airliner/airliner', 'content' ); ?>

		<!-- Частые вопросы -->
		<?php get_template_part( 'template-parts/airliner/airliner', 'faq' ); ?>

		<!-- Похожие авиалайнеры -->
		<?php get_template_part( 'template-parts/airliner/airliner', 'related' ); ?>
	
	<?php endwhile; ?>
	
</main>

<?php get_footer(); ?>