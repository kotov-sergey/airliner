<?php
// Шаблон авиалайнера: Характеристики

// Получение основного списка характеристик
$config = get_airliner_specs_config();

// Переменная наличия характеристик самолёта
$has_specs_data = false;

// Проверка на наличие характеристик
foreach ( $config as $group_key => $group_data ) {
    $acf_group_values = get_field( $group_key );

    if ( is_array( $acf_group_values ) && ! empty( array_filter( $acf_group_values ) ) ) {
        $has_specs_data = true;
        break;
    }
}
?>

<!-- Секция: Технические характеристики -->
<?php if ( $has_specs_data ) : ?>
    <section class="section airliner-specs">
        <div class="container">
    
            <!-- Заголовок секции -->
            <?php
                get_template_part( 'template-parts/components/ui/section-header', null, [
                    'number' => '03',
                    'data' => [
                        'header_label' => 'Характеристики',
                        'header_title' => 'Технические характеристики',
                        'header_description' => 'Основные технические и эксплуатационные характеристики самолёта ' . get_the_title() . '.',
                    ]
                ]);
            ?>

            <!-- Таблица технических характеристик -->
            <div class="l-grid l-grid--2 airliner-specs__grid">

                <!-- Группа технических характеристик -->
                <?php get_template_part( 'template-parts/components/data-display/specs-group' ); ?>

            </div>
        
        </div>
    </section>
<?php endif; ?>