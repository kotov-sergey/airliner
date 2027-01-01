<?php
// Компонент основных данных проекта

$specs = $args['specs'] ?? [];

// Проверка данных
if ( ! is_array( $specs ) || empty( $specs ) ) {
    return;
}
?>

<!-- Основные данные проекта -->
<div class="page-header-specs">

    <?php foreach( $specs as $spec ) : 
        if ( ! is_array( $spec) || ! isset( $spec['count'], $spec['label'] ) ) {
            continue;
        }
    ?>
        <!-- Отдельная характеристика проекта -->
        <div class="page-header-specs__item">

            <!-- Счётчик характеристики -->
            <div class="page-header-specs__count">
                <?php echo esc_html( $spec['count'] ); ?>
            </div>

            <!-- Подпись характеристики -->
            <span class="page-header-specs__label">
                <?php echo esc_html( $spec['label'] ); ?>
            </span>

        </div>
    <?php endforeach; ?>

</div>