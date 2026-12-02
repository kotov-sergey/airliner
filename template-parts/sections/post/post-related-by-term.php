<?php
// Секция: Статьи по конкретным таксономиям

// Формирование основного запроса
$term = $args['term'] ?? null;
if ( !$term ) return;

$query_args = [
    'post_type' => 'post',
    'posts_per_page' => 3,
    'ignore_sticky_posts' => 1,
    'tax_query' => [
        [
            'taxonomy' => $term->taxonomy,
            'field' => 'term_id',
            'terms' => $term->term_id,
        ]
    ]
];

$related_query = new WP_Query( $query_args );
?>

<!-- Секция статей по определенным рубрикам -->
<?php if ( $related_query->have_posts() ) : ?>
    <section class="section related-posts-by-term section--alt">
        <div class="container">
            
            <!-- Заголовок секции -->
            <?php
                get_template_part( 'template-parts/components/ui/section-header', null, [
                    'data' => [
                        'header_title' => 'Статьи о ' . $term->name,
                        'header_description' => 'Посмотрите связанные статьи',
                    ]
                ] );
            ?>

            <!-- Сетка записей -->
            <div class="l-grid l-grid--3">

                <?php
                    while ( $related_query->have_posts() ) : $related_query->the_post();

                        get_template_part( 'template-parts/components/cards/card-post' );
                    
                    endwhile;

                    wp_reset_postdata();
                ?>

            </div>
        </div>
    </section>
<?php endif; ?>