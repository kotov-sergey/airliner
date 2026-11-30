<?php
// Секция: Похожие статьи

// Получение ID поста
$post_id = get_the_ID();

// Получение выбранных категорий для постов
$category_ids = wp_get_post_categories( $post_id, ['fields' => 'ids'] );

if ( empty( $category_ids ) || is_wp_error( $category_ids ) ) return;

// Формирование основного запроса
$args = [
	'category__in' => $category_ids,
	'post__not_in' => [$post_id],
	'orderby' => 'rand',
	'posts_per_page' => 3,
	'ignore_sticky_posts' => 1,
];

$related_query = new WP_Query( $args );

if ( $related_query->have_posts() ) :
?>

<!-- Секция похожих постов -->
<section class="section related-posts section--alt">
	<div class="container">

		<!-- Заголовок секции -->
		<?php
			get_template_part( 'template-parts/components/ui/section-header', null, [
				'data' => [
					'header_label' => 'Похожие записи',
					'header_title' => 'Смотрите также',
					'header_description' => 'Изучите другие статьи на похожую тему.'			
				]
			]);
		?>

		<!-- Сетка похожих записей -->
		<div class="l-grid l-grid--3">

			<?php
				while ( $related_query->have_posts() ) :
					
					$related_query->the_post();

					get_template_part( 'template-parts/components/cards/card-post' );

				endwhile;

				wp_reset_postdata();
			?>

		</div>
	</div>
</section>

<?php endif; ?>