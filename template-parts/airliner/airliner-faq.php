<?php
// Шаблон авиалайнера: Часто задаваемые вопросы

// Получение поля повторителя
$faq_items = get_field( 'airliner_faq' );

if ( empty( $faq_items ) ) {
    return;
}
?>

<!-- Секция: Часто задаваемые вопросы -->
<section class="section airliner-faq">
    <div class="container">

        <!-- Заголовок секции -->
        <?php
            get_template_part( 'template-parts/components/ui/section-header', null, [
                'number' => '05',
                'data' => [
                    'header_label' => 'Вопросы',
                    'header_title' => 'Часто задаваемые вопросы',
                    'header_description' => 'Ответы на популярные вопросы об истории, конструкции, характеристиках и эксплуатации этого авиалайнера.',
                ],
            ]);
        ?>

        <!-- Частые вопросы секции -->
        <?php
            get_template_part( 'template-parts/components/ui/accordion', null, [
                'items' => $faq_items,
                'classes' => 'airliner-faq__grid',
            ] );
        ?>

    </div>
</section>