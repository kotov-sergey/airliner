<?php
// Шаблон авиалайнера: Связанные самолёты

// Получение ID текущего поста
$post_id = get_the_ID();

// Массив для хранения связанных авиалайнеров
$related_posts = [];

// Ручной выбор связанных авиалайнеров
$manual_related = get_field( 'manual_related' );

if ( ! empty( $manual_related ) ) {
    $related_posts = $manual_related;
} else {

    // Получение типа фюзеляжа текущего самолета
    $term_ids = wp_get_post_terms( $post_id, 'body-type', [
        'fields' => 'ids',
    ] );

    if ( ! empty( $term_ids ) && ! is_wp_error( $term_ids ) ) {

        // Параметры автоматического подбора
        $args = [
            'post_type' => 'airliner',
            'post_status' => 'publish',
            'posts_per_page' => 4,
            'orderby' => 'rand',
            'post__not_in' => [$post_id],
            'tax_query' => [ 
                [
                'taxonomy' => 'body-type',
                'field' => 'term_id',
                'terms' => $term_ids,
                ],
            ],
        ];

        $related_query = new WP_Query( $args );

        if ( $related_query->have_posts() ) {
            $related_posts = $related_query->posts;
        }
    }
}
?>

<!-- Секция: Связанные авиалайнеры -->
<?php if ( ! empty( $related_posts ) ) : ?>
    <section class="section airliner-related section--alt">
        <div class="container">

            <!-- Заголовок секции -->
            <?php
                get_template_part( 'template-parts/components/ui/section-header', null, [
                    'number' => '06',
                    'data' => [
                        'header_label' => 'Похожие модели',
                        'header_title' => 'Другие самолёты этого типа',
                        'header_description' => 'Познакомьтесь с другими самолётами аналогичного типа фюзеляжа и сравните их конструктивные особенности и технические характеристики.'                    
                    ]
                ]);
            ?>

            <!-- Сетка карточек авиалайнеров -->
            <div class="l-grid l-grid--4 airliner-related__grid">

                <?php
                    global $post;

                    foreach ( $related_posts as $post ) :

                    setup_postdata( $post );

                        // Компонент карточки авиалайнера
                        get_template_part( 'template-parts/components/cards/card-aircraft' );

                    endforeach;

                    wp_reset_postdata();
                ?>

            </div>

        </div>
    </section>
<?php endif; ?>