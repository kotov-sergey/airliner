<?php
// Секция: Наши преимущества

// Заголовок и номер секции
$section_index = $args['index'] ?? '';
$section_header = get_sub_field( 'section_header' );

// Стиль оформления карточки
$card_style = get_sub_field( 'card_style' ) ?: 'default';

// Цвет фона секции
$section_background = get_sub_field( 'section_background' );

if ( $section_background === 'default' || ! $section_background ) {
	$section_background = '';
}

// Формирование классов секции
$classes = trim( 'section advantages-showcase ' . $section_background );

$grid_class    = 'l-grid l-grid--auto'; 
$card_modifier = ''; 

if ( $card_style === 'default' ) {
    $grid_class = 'l-grid l-grid--3';
    $card_modifier = '';
}
elseif ( $card_style === 'compact' ) {
    $grid_class = 'l-grid l-grid--auto';
    $card_modifier = 'card-advantage--compact';
}
elseif ( $card_style === 'horizontal' ) {
    $grid_class = 'l-grid l-grid--2';
    $card_modifier = 'card-advantage--horizontal';
}
?>

<!-- Секция основных преимуществ -->
<section id="advantages-showcase" class="<?php echo esc_attr( $classes ); ?>">
    <div class="container">

        <!-- Заголовок секции -->
        <?php 
            get_template_part( 'template-parts/components/ui/section-header', null, [
                'data' => $section_header,
                'number' => $section_index
            ]);
        ?>
        
        <?php if ( have_rows( 'section_cards' ) ) : ?>

            <!-- Сетка карточек преимуществ -->
            <div class="<?php echo esc_attr( $grid_class ); ?>">

                <?php while ( have_rows( 'section_cards' ) ) : the_row(); ?>
                   
                    <?php 
                        get_template_part( 'template-parts/components/cards/card-advantage', null, [
                            'card_icon' => get_sub_field( 'card_icon' ),
                            'card_title' => get_sub_field( 'card_title' ),
                            'card_description' => get_sub_field( 'card_description' ),
                            'modifier' => $card_modifier
                        ] );
                    ?>
                
                <?php endwhile; ?>

            </div>

        <?php else : ?>

            <!-- Пустое состояние -->
            <div class="empty-state">
                <p class="empty-state__text">Пока не было добавлено карточек преимуществ.</p>
            </div>

        <?php endif; ?>

    </div>
</section>