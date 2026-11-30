<?php
// Секция: Изображение + Текст

// Заголовок и номер секции
$section_index = $args['index'] ?? '';
$section_header = get_sub_field( 'section_header' );

// Изображение секции
$section_image = get_sub_field( 'section_image' );

// Описание секции
$section_description = get_sub_field( 'section_description' );

// Основная кнопка секции
$button_primary = get_sub_field( 'button_primary' );

// Второстепенная кнопка секции
$button_secondary = get_sub_field( 'button_secondary' );

// Настройка изображения секции
$image_position = get_sub_field( 'image_position' ) ?: 'left';

if ( ! in_array( $image_position, ['left', 'right'], true ) ) {
    $image_position = 'left';
}

$css_class = 'image-text__grid image-text__grid--image-' . $image_position;

// Цвет фона секции
$section_background = get_sub_field( 'section_background' );

if ( $section_background === 'default' || ! $section_background ) {
	$section_background = '';
}

// Формирование классов секции
$classes = trim( 'section image-text ' . $section_background );

if ( ! $section_image && ! $section_header ) return;
?>

<!-- Секция Изображение с текстом -->
<section class="<?php echo esc_attr( $classes ); ?>">
    <div class="container">

        <div class="<?php echo esc_attr( $css_class ); ?>">

            <!-- Изображение секции -->
            <?php if ( $section_image ) : ?>
                <div class="image-text__media">
                        <?php echo wp_get_attachment_image( $section_image, 'full', false, [
                            'class' => 'image-text__image'
                        ] ); ?>
                </div>
            <?php endif; ?>

            <!-- Основной контент секции -->
            <div class="image-text__content">
                
                <!-- Заголовок секции -->
                <?php
                    get_template_part( 'template-parts/components/ui/section-header', null, [
                        'data' => $section_header,
                        'number' => $section_index
                    ] );
                ?>

                <!-- Описание секции -->
                <?php if ( $section_description ) : ?>
                    <div class="image-text__description entry-content">
                        <?php echo wp_kses_post( wpautop( $section_description ) ); ?>
                    </div>
                <?php endif; ?>

                <?php
                    $has_primary_button = (
                        is_array( $button_primary )
                        && ! empty( $button_primary['url'] )
                        && ! empty( $button_primary['title'] )
                    );

                    $has_secondary_button = (
                        is_array( $button_secondary )
                        && ! empty( $button_secondary['url'] )
                        && ! empty( $button_secondary['title'] )
                    );
                ?>

                <?php if ( $has_primary_button || $has_secondary_button ) : ?>
                    
                    <!-- Блок с кнопками -->
                    <div class="image-text__actions">

                        <!-- Основная кнопка -->
                        <?php if ( $has_primary_button ) :
                            $primary_target = ! empty( $button_primary['target'] )
                                ? $button_primary['target']
                                : '_self';
                        ?>
                            <a class="btn btn--primary image-text__btn"
                                href="<?php echo esc_url( $button_primary['url']); ?>" 
                                target="<?php echo esc_attr(  $primary_target ); ?>"
                                <?php if ( $primary_target === '_blank' ) : ?>
                                    rel="noopener noreferrer"
                                <?php endif; ?>
                            >
                                    <?php echo esc_html( $button_primary['title'] ); ?>
                            </a>
                        <?php endif; ?>
                    
                        <!-- Второстепенная кнопка -->
                        <?php if ( $has_secondary_button ) :
                            $secondary_target = ! empty( $button_secondary['target'] )
                                ? $button_secondary['target']
                                : '_self';
                        ?>
                            <a class="btn btn--secondary image-text__btn"
                                href="<?php echo esc_url( $button_secondary['url']); ?>" 
                                target="<?php echo esc_attr( $secondary_target ); ?>"
                                <?php if ( $secondary_target === '_blank' ) : ?>
                                    rel="noopener noreferrer"
                                <?php endif; ?>
                            >
                                    <?php echo esc_html( $button_secondary['title'] ); ?>
                            </a>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>

            </div>

        </div>

    </div>
</section>