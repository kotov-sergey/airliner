<?php
// Карточка статьи

// Alt-аттрибут для изображения
$alt_text = get_the_title();

// Путь к картинке-заглушке
$placeholder = get_template_directory_uri() . '/public/images/placeholder-image.svg';
?>

<!-- Простая карточка статьи -->
<article class="card-post">

	<!-- Главное изображение статьи -->
	<div class="card-post__media">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'large', [ 'class' => 'card-post__image', 'alt' => $alt_text ] ); ?>
		<?php else : ?>
			<img src="<?php echo esc_url( $placeholder );?>" class="card-post__image" alt="Изображение самолёта" />
		<?php endif; ?>
	</div>

	<!-- Контент статьи -->
	<div class="card-post__content">

		<!-- Заголовок статьи -->
		<h3 class="card-post__title">
			<a href="<?php the_permalink(); ?>" class="card-post__link" title="<?php the_title_attribute(); ?>">
				<?php the_title(); ?>
			</a>
		</h3>
	</div>

</article>