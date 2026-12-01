<?php
// Карточка преимуществ

// Иконка карточки
$card_icon = $args['card_icon'] ?? '';

// Заголовок карточки
$card_title = $args['card_title'] ?? '';

// Описание карточки
$card_description = $args['card_description'] ?? '';

// Формирование классов карточки
$modifier = $args['modifier'] ?? '';

$classes = 'card-advantage';

if ( is_string( $modifier ) && $modifier ) {
    $classes .= ' ' . $modifier;
}
?>

<!-- Карточка преимущества -->
<article class="<?php echo esc_attr( $classes ); ?>">

    <!-- Иконка карточки -->
    <?php if ( $card_icon ) : ?>
        <div class="card-advantage__media">
            <?php echo airliner_get_svg( 'advantages/' . $card_icon ); ?>
        </div>
    <?php endif; ?>

    <!-- Контент карточки -->
    <div class="card-advantage__content">

        <!-- Заголовок карточки -->
        <?php if ( $card_title ) : ?>
            <h3 class="card-advantage__title"><?php echo esc_html( $card_title ); ?></h3>
        <?php endif; ?>

        <!-- Описание карточки -->
        <?php if ( $card_description ) : ?>
            <div class="card-advantage__description"><?php echo wp_kses_post( wpautop( $card_description ) ); ?></div>
        <?php endif; ?>
    </div>

</article>