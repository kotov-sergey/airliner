<?php
// Секция: Часто задаваемые вопросы (FAQ)

// Заголовок и номер секции
$section_index = $args['index'] ?? '';
$section_header = get_sub_field( 'section_header' );

// Цвет фона секции
$section_background = get_sub_field( 'section_background' );

if ( $section_background === 'default' || ! $section_background ) {
	$section_background = '';
}

// Формирование классов секции
$classes = trim( 'section faq-block ' . $section_background );

// Получение заполненных вопросов и ответов
$accordion_items = [];
if ( have_rows( 'accordion' ) ) {
    while ( have_rows( 'accordion' ) ) {
        the_row();

        $question = get_sub_field( 'accordion_question' );
        $answer = get_sub_field( 'accordion_answer' );

        if ( ! $question || ! $answer ) {
            continue;
        }

        $accordion_items[] = [
            'question' => $question,
            'answer' => $answer,
        ];
    }
} 

if ( empty( $accordion_items ) ) return;
?>

<!-- Секция частых вопросов (FAQ) -->
<section id="faq-block" class="<?php echo esc_attr( $classes ); ?>">
    <div class="container">

        <!-- Заголовок секции -->
        <?php 
            get_template_part( 'template-parts/components/ui/section-header', null, [
                'data' => $section_header,
                'number' => $section_index
            ]);
        ?>

        <!-- Аккордеон (вопрос-ответ) -->
        <div class="accordion l-grid l-grid--2 faq-block__accordion">

            <?php foreach ( $accordion_items as $item ) : ?>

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

    </div>
</section>