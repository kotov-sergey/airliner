<?php
// Шаблон страницы записи

get_header(); 
?>

<main class="post-single">

	<?php while( have_posts() ) : the_post(); ?>

		<article class="single-post">
			
			<!-- Hero-секция -->
			<?php
				get_template_part( 'template-parts/components/pages/page-header', null, [
					'title' => get_the_title(),
					'modifier' => 'page-header--large',
					'show_meta' => true,
					'show_breadcrumbs' => true
				] );
			?>

			<!-- Основной контент -->
			<div class="section single-post__content">
				<div class="container container--narrow">
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</div>
			</div>

		</article>

		<!-- Похожие статьи -->
		<?php get_template_part( 'template-parts/sections/post/post-related' ); ?>

	<?php endwhile; ?>

</main>

<?php get_footer(); ?>