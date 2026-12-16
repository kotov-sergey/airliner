<?php
// Карточка поста

// Путь к картинке-заглушке
$placeholder = get_template_directory_uri() . '/public/images/placeholder-image.svg';
?>

<!-- Карточка поста -->
<article class="card-post">

	<!-- Изображение поста -->
	<div class="card-post__media">

		<?php if ( has_post_thumbnail() ) : ?>
			<?php 
                the_post_thumbnail( 'large', [
                    'class' => 'card-post__image',
                ] ); 
            ?>
		<?php else : ?>
			<img 
                src="<?php echo esc_url( $placeholder );?>" 
                class="card-post__image"
                alt=""
            />
		<?php endif; ?>

        <!-- Категория поста -->
        <div class="card-post__category">
            <?php get_template_part( 'template-parts/components/content/post-category' ); ?>
        </div>

	</div>

	<!-- Контент поста -->
	<div class="card-post__content">

		<!-- Заголовок поста -->
		<h3 class="card-post__title">
			<a href="<?php the_permalink(); ?>" class="card-post__link">
				<?php the_title(); ?>
			</a>
		</h3>

        <!-- Мета-данные поста -->
        <div class="card-post__footer">
            <?php get_template_part( 'template-parts/components/content/post-meta' ); ?>
        </div>

	</div>

</article>