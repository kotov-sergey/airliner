<?php
// Шаблон авиалайнера: Hero-секция

// Получение ID текущего авиалайнера
$plane_id = get_the_ID();

// Получение изображение-заглушки
$placeholder = get_template_directory_uri() . '/public/images/placeholder-image.svg';
?>

<!-- Секция: Hero-блок -->
<section class="section airliner-hero">
	<div class="container">

		<!-- Хлебные крошки -->
		<?php if ( function_exists( 'rank_math_the_breadcrumbs' ) ) : ?>
			<div class="breadcrumbs airliner-hero__breadcrumbs">
				<?php rank_math_the_breadcrumbs(); ?>
			</div>
		<?php endif; ?>

		<!-- Карточка авиалайнера -->
		<div class="airliner-hero__grid">
			
			<!-- Изображение авиалайнера -->
			<div class="airliner-hero__picture">
				
				<?php if ( has_post_thumbnail() ) : ?>
					<?php
						the_post_thumbnail( 'large', [ 
							'class' => 'airliner-hero__image',
						] );
					?>
				<?php else : ?>
					<!-- Изображение-заглушка -->
					<img 
						src="<?php echo esc_url( $placeholder ); ?>"
						class="airliner-hero__image" 
						alt="" 
					/>
				<?php endif; ?>

			</div>

			<div class="airliner-hero__content">
				<div class="airliner-hero__card">

					<!-- Мета-данные авиалайнера -->
					<div class="airliner-hero__meta">
						<?php 
							the_airliner_badges( 
								[ 'manufacturer', 'body-type', 'airliner-status' ],
								'',
								'pill--solid' 
							);
						?>
					</div>

					<!-- Название авиалайнера -->
					<h1 class="airliner-hero__title">
						<?php the_title(); ?>
					</h1>

					<!-- Описание авиалайнера -->
					<?php $excerpt = get_the_excerpt(); ?>

					<?php if ( ! empty( $excerpt ) ) : ?>
						<p class="airliner-hero__description">
							<?php echo esc_html( $excerpt ); ?>
						</p>
					<?php endif; ?>

					<!-- Основные характеристики авиалайнера -->
					<div class="l-grid l-grid--2 airliner-hero__specs">

						<?php
							get_template_part( 'template-parts/components/data-display/specs-key', null, [
								'plane_id' => $plane_id,
								'context' => 'detail',
								'css_mod' => 'vertical',
							] );
						?>

					</div>

				</div>
			</div>
		
		</div>

	</div>
</section>