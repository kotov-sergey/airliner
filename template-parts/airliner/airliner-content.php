<?php 
// Шаблон авиалайнера: Контент

$content = get_the_content();
    if ( ! empty( trim( $content ) ) ) :
?>
    <!-- Верстка секции Контента -->
    <section class="section section-content section--alt">
        <div class="container container--narrow">
  
            <!-- Заголовок секции -->
            <?php
                get_template_part( 'template-parts/components/ui/section-header', null, [
                    'number' => '04',
                    'data' => [
                        'header_label' => 'История',
                        'header_title' => 'История самолета',
                        'header_description' => 'Познакомьтесь с конструктивными особенностями, инновациями в аэродинамике и уровнем комфорта, которые делают этот лайнер уникальным.',
                        'header_alignment' => 'column',                   
                    ]
                ]);
            ?>

            <!-- Контент записи -->
            <div class="entry-content">
                <?php the_content(); ?>
            </div>

        </div>
    </section>
<?php endif; ?>