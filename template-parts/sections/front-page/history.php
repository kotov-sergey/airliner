<?php
// Секция: История авиалайнеров

// Заголовок и номер секции
$section_index = $args['index'] ?? '';
$section_header = get_sub_field( 'section_header' );

// Получение поля таймлайна
$timeline = get_sub_field( 'timeline' );

// Получение фонового изображения таймлайна
$section_image = get_sub_field( 'section_image' );

// Цвет фона секции
$section_background = get_sub_field( 'section_background' );

if ( $section_background === 'default' || ! $section_background ) {
	$section_background = '';
}

// Формирование классов секции
$classes = trim( 'section section-history ' . $section_background );

if ( empty( $timeline ) ) return;
?>

<!-- Секция эволюция гражданской авиации -->
<section id="history" class="<?php echo esc_attr( $classes ); ?>">
    
	<!-- Фоновое изображение секции -->
	<?php if ( ! empty( $section_image['ID'] ) ) : ?>
		<div class="section-history__bg">

        	<?php 
            echo wp_get_attachment_image( $section_image['ID'], 'full', false, array(
                'class' => 'section-history__bg-image',
                'alt'   => '',
                'aria-hidden' => 'true'
            ) ); 
            ?>
			
		</div>
	<?php endif; ?>

		<div class="container">
			
			<!-- Заголовок секции -->
			<?php 
				get_template_part( 'template-parts/components/ui/section-header', null, [
					'data' => $section_header,
					'number' => $section_index
				] );
			?>
			
			<!-- Таймлайн секции -->
			<?php if ( ! empty( $timeline ) ): ?>

				<div class="timeline">
				
					<?php 
						$i = 0;

						foreach ( $timeline as $timeline_item ) :
							$i++;
							$row_class = $i % 2 === 0 ? 'timeline__row--even' : 'timeline__row--odd';
					?>
					
						<!-- Отдельная строка таймлайна -->
						<div class="timeline__row <?php echo esc_attr( $row_class ); ?>">

							<div class="timeline__content">

							<!-- Год события -->
							<?php if ( ! empty( $timeline_item['year'] ) ) : ?>
								<div class="pill pill--solid timeline__date">
									<?php echo esc_html( $timeline_item['year'] ); ?>
								</div>
							<?php endif; ?>

							<!-- Заголовок события -->
							<?php if ( ! empty( $timeline_item['title'] ) ) : ?>
								<h3 class="timeline__title">
									<?php echo esc_html( $timeline_item['title'] ); ?>
								</h3>
							<?php endif; ?>

							<!-- Описание события -->
							<?php if ( ! empty( $timeline_item['description'] ) ) : ?>
								<p class="timeline__description">
									<?php echo esc_html( $timeline_item['description'] ); ?>
								</p>
							<?php endif; ?>

							</div>

							<!-- Декоративный элемент (точка) события -->
							<div class="timeline__dot"></div>

							<!-- Отступ события -->
							<div class="timeline__spacer"></div>

						</div>
						
					<?php endforeach; ?>

				</div>

			<?php endif; ?>

		</div>
</section>