<?php
// Карточка авиалайнера

// Получение ID текущей карточки
$plane_id = get_the_ID();

// Определение раскладки карточки
if ( isset( $args['layout'] ) ) {
    $layout = $args['layout'];
} elseif ( isset( $args['view'] ) ) {
    $layout = ( $args['view'] === 'table' ) ? 'horizontal' : 'vertical';
} elseif ( ! empty( $args['wishlist'] ) ) {
    $layout = 'horizontal';
} else {
    $layout = 'vertical';
}

// Проверка допустимых раскладок
$allowed_layouts = ['vertical', 'horizontal'];

if ( ! in_array( $layout, $allowed_layouts, true ) ) {
    $layout = 'vertical';
}

// Базовые классы карточки
$card_classes = [
    'card-aircraft',
    'card-aircraft--' . $layout,
];

// Дополнительные модификаторы
if ( ! empty( $args['modifier'] ) ) {
    $modifiers = (array) $args['modifier'];

    foreach ( $modifiers as $modifier ) {
        $modifier = sanitize_html_class( $modifier );

        if ( $modifier !== '' ) {
            $card_classes[] = 'card-aircraft--' . $modifier;
        }
    }
}

// Итоговый класс карточки
$card_class = implode( ' ', $card_classes );

// Модификаторы для характеристик авиалайнера
$spec_mods = ['clean-icon'];

if ( $layout === 'horizontal' ) {
    $spec_mods[] = 'no-label';
}

$spec_mods_string = implode( ' ', $spec_mods );

// Alt для изображения
$alt_text = 'Авиалайнер ' . get_the_title();

// Путь к картинке-заглушке
$placeholder = get_template_directory_uri() . '/public/images/placeholder-image.svg';
?>

<article class="<?php echo esc_attr( $card_class ); ?>">
	
	<!-- Блок для изображения -->
	<div class="card-aircraft__picture">
		
		<!-- Изображение авиалайнера -->
		<?php if ( has_post_thumbnail() ) : ?>
			<?php 
				the_post_thumbnail( 'large', [ 
					'class' => 'card-aircraft__image',
					'alt' => esc_attr( $alt_text ),
					'loading' => 'lazy' 
				] ); 
			?>
		<?php else : ?>
			<!-- Изображение-заглушка -->
			<img 
				src="<?php echo esc_url( $placeholder); ?>" 
				class="card-aircraft__image" 
				alt="<?php echo esc_attr( $alt_text ); ?>" 
				loading="lazy" 
			/>
		<?php endif; ?>

		<div class="card-aircraft__tools">

			<!-- Кнопка добавления к сравнению -->
			<button 
				type="button"
				data-id="<?php echo esc_attr( $plane_id ); ?>" 
				class="card-aircraft__compare js-compare-btn"
				aria-label="Добавить к сравнению"
				aria-pressed="false"
			>

				<svg xmlns="http://www.w3.org/2000/svg" class="icon-compare" width="24" height="24" fill="none" viewBox="0 0 24 24" aria-hidden="true">
					<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 12H3M16 6H3M16 18H3M18 9v6M21 12h-6"></path>
				</svg>
			</button>

			<!-- Кнопка добавления в избранное -->
			<button 
				type="button"
				data-id="<?php echo esc_attr( $plane_id ); ?>" 
				class="card-aircraft__favorite js-favorite-btn"
				aria-label="Добавить в избранное"
				aria-pressed="false"
			>
				<!-- Иконка избранного -->
				<svg xmlns="http://www.w3.org/2000/svg" class="icon-heart" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
					<path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" />
				</svg>

				<!-- Иконка удаления из избранного -->
                <svg xmlns="http://www.w3.org/2000/svg" class="icon-remove" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6L6 18" />
                    <path d="M6 6l12 12" />
                </svg>

			</button>

		</div>

	</div>

	<!-- Контент карточки -->
	<div class="card-aircraft__body">
		
		<!-- Мета-данные авиалайнера -->
		<div class="card-aircraft__meta">
			<?php the_airliner_badges( ['manufacturer', 'body-type'], '', 'pill--text-only' ); ?>
		</div>

		<!-- Название авиалайнера -->
		<h3 class="card-aircraft__title">
			<a href="<?php echo esc_url( get_permalink() ); ?>" class="card-aircraft__link">
				<?php the_title(); ?>
			</a>
		</h3>

		<!-- Описание карточки -->
		<p class="card-aircraft__description">
			<?php
				$excerpt = get_the_excerpt();
				echo esc_html( wp_trim_words( $excerpt, 10, '...') );
			?>
		</p>

		<!-- Характеристики авиалайнера -->
		<div class="card-aircraft__specs">
			<?php
				get_template_part( 'template-parts/components/data-display/specs-key', null, [
					'plane_id' => $plane_id,
					'context' => 'card',
					'css_mod' => $spec_mods_string,
				] );
			?>
		</div>

		<!-- Кнопка карточки -->
		<div class="card-aircraft__actions">
			<span class="btn btn--secondary card-aircraft__btn">Подробнее</span>
		</div>

	</div>
	
</article>