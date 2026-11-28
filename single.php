<?php
// Шаблон страницы одной записи

get_header(); ?>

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

		<!-- CTA-секция -->
		<?php get_template_part( 'template-parts/sections/shared/cta-block', null, [
				'section_title' => 'Подпишитесь на нашу рассылку',
				'section_description' => 'Получайте свежие статьи о мире авиации, обзоры новых самолетов и эксклюзивные материалы прямо на вашу почту.',
				'section_button' => [
					'title' => 'Перейти в каталог',
					'url' => home_url( '/airliners/' ),
					'target' => '_self'
				],
				'section_image' => get_template_directory_uri() . '/public/images/cta-bg.webp',
			] );
		?>

	<?php endwhile; ?>

</main>

<?php get_footer(); ?>