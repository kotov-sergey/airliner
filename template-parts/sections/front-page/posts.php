<?php
// Секция: Последние публикации

// Заголовок и номер секции
$section_index = $args['index'] ?? '';
$section_header = get_sub_field( 'section_header' );

// Цвет фона секции
$section_background = get_sub_field( 'section_background' );

if ( $section_background === 'default' || ! $section_background ) {
	$section_background = '';
}

// Формирование классов секции
$classes = trim( 'section section-recent-posts ' . $section_background );

// Основной запрос последних публикаций
$posts_query = new WP_Query( [
	'post_type'           => 'post',
	'posts_per_page'      => 3,
	'ignore_sticky_posts' => true,
	'orderby'             => 'DATE',
	'order'               => 'DESC'
] );

if ( ! $posts_query->have_posts() ) return;
?>

<!-- Секция последние публикации -->
<section id="posts" class="<?php echo esc_attr( $classes ); ?>">
  <div class="container">

	<!-- Заголовок секции -->
    <?php 
		get_template_part('template-parts/components/ui/section-header', null, [
			'data' => $section_header,
			'number' => $section_index
		] ); 
	?>

	<!-- Сетка последних публикаций -->
	<?php if ( $posts_query && $posts_query->have_posts() ) : ?>

		<div class="l-bento-grid">

			<?php
				$post_index = 0;
				while ( $posts_query->have_posts() ) : 
					$posts_query->the_post();

					$card_variant = ( $post_index === 0 ) ? 'featured' : 'compact';
				
					get_template_part( 'template-parts/components/cards/card-post', null, [
						'layout' => 'overlay',
						'variant' => $card_variant,
					] );

					$post_index++;

				endwhile; 
			?>
		
		</div>

	<?php wp_reset_postdata(); ?>
	
	<?php endif; ?>

  </div>
</section>