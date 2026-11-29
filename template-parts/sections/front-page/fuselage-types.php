<?php
// Секция: Типы фюзеляжа

// Получение типов фюзеляжей
$fuselage_types = get_sub_field( 'fuselage_type' );

// Заголовок и номер секции
$section_index = $args['index'] ?? '';
$section_header = get_sub_field( 'section_header' );

// Цвет фона секции
$section_background = get_sub_field( 'section_background' );

if ( $section_background === 'default' || ! $section_background ) {
	$section_background = '';
}

// Формирование классов секции
$classes = trim( 'section section-fuselage-types ' . $section_background );

if ( empty( $fuselage_types ) ) return;
?>

<!-- Секция тип фюзеляжа -->
<section id="fuselage-types" class="<?php echo esc_attr( $classes ); ?>">
    <div class="container">
		
        <!-- Заголовок секции -->
        <?php 
            get_template_part( 'template-parts/components/ui/section-header', null, [
                'data' => $section_header,
                'number' => $section_index
            ] );
        ?>

        <!-- Сетка карточек типов фюзеляжа -->
        <div class="l-grid l-grid--3">

            <?php foreach ( $fuselage_types as $fuselage_type ) : ?>
                <?php 
                    get_template_part( 'template-parts/components/cards/card-fuselage', null, [
                        'current_type' => $fuselage_type
                    ] );
                ?>
            <?php endforeach; ?>

        </div>
		
    </div>
</section>