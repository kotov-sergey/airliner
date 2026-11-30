<?php
// Шаблон главной страницы

get_header();
?>

<main class="main">

	<!-- Кастомный обработчик секций -->
	<?php get_template_part( 'template-parts/builder' ); ?>
	
</main>

<?php get_footer(); ?>