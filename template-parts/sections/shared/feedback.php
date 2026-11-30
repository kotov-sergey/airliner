<?php
// Секция: Обратная связь

// Заголовок и номер секции
$section_index = $args['index'] ?? '';
$section_header = get_sub_field( 'section_header' );

// Шорткод формы обратной связи
$shortcode = get_sub_field( 'shortcode' );

// Фоновое изображение секции
$section_image = get_sub_field( 'section_image' );

// Цвет фона секции
$section_background = get_sub_field( 'section_background' );

if ( $section_background === 'default' || ! $section_background ) {
	$section_background = '';
}

// Формирование классов секции
$classes = trim( 'section feedback ' . $section_background );
?>

<!-- Секция форма обратной связи -->
<section id="feedback" class="<?php echo esc_attr( $classes ); ?>">
    <div class="container">

        <!-- Заголовок секции -->
        <?php 
            get_template_part( 'template-parts/components/ui/section-header', null, [
                'data' => $section_header,
                'number' => $section_index
            ] );
        ?>

        <div class="feedback__layout">
            
            <!-- Обёртка контактной формы -->
            <div class="feedback__form custom-form-wrapper">
                <?php
                    $form_shortcode = $shortcode ?: '[fluentform id="3"]';
                    echo do_shortcode( $form_shortcode );
                ?>
            </div>

            <!-- Изображение контактной формы -->
            <div class="feedback__media">
                <?php if ( $section_image ) : ?>

                    <?php echo wp_get_attachment_image( $section_image, 'full', false, ['class' => 'feedback__image'] ); ?>
                
                <?php else : ?>

                    <img src="<?php echo esc_url( get_template_directory_uri() . '/public/images/placeholder-image.svg' ); ?>" 
                        class="feedback__image"
                        alt=""
                        loading="lazy" 
                    />
                    
                <?php endif; ?>     
            </div>

        </div>
    </div>
</section>