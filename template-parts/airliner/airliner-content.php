<?php 
// Шаблон авиалайнера: Контент

$content = get_the_content();
if ( trim( wp_strip_all_tags( $content ) ) !== '' ) :
?>
    <!-- Секция: Контент -->
    <section class="section airliner-content section--alt">
        <div class="container container--narrow">
  
            <!-- Заголовок секции -->
            <?php
                get_template_part( 'template-parts/components/ui/section-header', null, [
                    'number' => '04',
                    'data' => [
                        'header_label' => 'О самолёте',
                        'header_title' => 'Знакомство с самолётом',
                        'header_description' => 'Узнайте об истории создания, конструктивных особенностях, технологиях и интересных фактах, которые раскрывают характер и особенности этого самолёта.',
                        'header_alignment' => 'column',                   
                    ]
                ]);
            ?>

            <!-- Основной контент -->
            <div class="entry-content">
                <?php the_content(); ?>
            </div>

        </div>
    </section>
<?php endif; ?>