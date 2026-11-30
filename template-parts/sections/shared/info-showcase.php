<?php
// Секция: Информация + Инфографика

// Заголовок и номер секции
$section_index = $args['index'] ?? '';
$section_header = get_sub_field( 'section_header' );

// Описание секции
$section_description = get_sub_field( 'section_description' );

if ( ! $section_header && ! $section_description && ! have_rows( 'section_cards' ) ) {
    return;
}

// Цвет фона секции
$section_background = get_sub_field( 'section_background' );

if ( $section_background === 'default' || ! $section_background ) {
	$section_background = '';
}

// Формирование классов секции
$classes = trim( 'section info-showcase ' . $section_background );
?>

<!-- Информационная секция (с карточками) -->
<section class="<?php echo esc_attr( $classes ); ?>">
    <div class="container">

        <!-- Сетка разделения контента -->
        <div class="info-showcase__grid">

            <?php if ( $section_header || $section_description ) : ?>
                <div class="info-showcase__content">

                    <!-- Заголовок секции -->
                    <?php
                        get_template_part( 'template-parts/components/ui/section-header', null, [
                            'data' => $section_header,
                            'number' => $section_index
                        ] );
                    ?>

                    <!-- Описание секции -->
                    <?php if ( $section_description ) : ?>
                        <div class="info-showcase__description entry-content">
                            <?php echo wp_kses_post( wpautop( $section_description ) ); ?>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

            <!-- Блок с карточками преимуществ -->
            <?php if ( have_rows( 'section_cards' ) ) : ?>
                <div class="info-showcase__infographic">
                    <?php while ( have_rows( 'section_cards') ) : the_row(); ?>

                        <!-- Карточка преимуществ -->
                        <?php 
                            get_template_part( 'template-parts/components/cards/card-advantage', null, [
                                'card_icon' => get_sub_field( 'card_icon' ),
                                'card_title' => get_sub_field( 'card_title' ),
                                'card_description' => get_sub_field( 'card_description' ),
                                'modifier' => 'card-advantage--horizontal'
                            ]);
                        ?>
            
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        
        </div>

    </div>
</section>