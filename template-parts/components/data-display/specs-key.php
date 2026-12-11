<?php
// Компонент вывода ключевых характеристик авиалайнера

// Получение ID-самолёта
$plane_id = $args['plane_id'] ?? get_the_ID();

// Получение массива с характеристиками
$specs = get_airliner_specs_config();

// Получение контекста отображения характеристик (карточка или детальная страница)
$context = $args['context'] ?? 'detail';

// Модификаторы строки характеристики
$css_mod = $args['css_mod'] ?? '';

$visibility_key = 'is_' . $context . '_key';

foreach ( $specs as $group_key => $group_data ) {
    $group_values = get_field( $group_key, $plane_id );

    if ( ! $group_values || empty( array_filter( $group_values ) ) ) continue;

    foreach ( $group_data['fields'] as $field_key => $field_data ) {
        if ( empty( $field_data[$visibility_key] ) ) continue;

        the_airliner_spec( $group_key, $field_key, $group_values, $css_mod );
    }
}
?>