<?php
// Компонент аккордеона (вопрос-ответ)

$items = $args['items'] ?? [];
$classes = trim( 'accordion l-grid l-grid--2 ' . ( $args['classes'] ?? '' ) );

if ( empty( $items ) ) {
    return;
}
?>

<!-- Аккордеон (вопрос-ответ) -->
<div class="<?php echo esc_attr( $classes ); ?>">

    <?php foreach ( $items as $item ) : ?>
        <?php
            $question = $item['question'] ?? '';
            $answer = $item['answer'] ?? '';

            if ( ! $question || ! $answer ) {
                continue;
            }
        ?>

        <!-- Элемент аккордеона -->
        <details class="accordion__item">

            <!-- Вопрос -->
            <summary class="accordion__trigger">
                <span class="accordion__title">
                    <?php echo esc_html( $item['question'] ); ?>
                </span>
            </summary>

            <!-- Ответ -->
            <div class="accordion__content">
                <?php echo wp_kses_post( wpautop( $item['answer'] ) ); ?>
            </div>

        </details>

    <?php endforeach; ?>

</div>