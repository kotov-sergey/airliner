<?php
// Шаблон авиалайнера: Галерея

// Получение поля галереи
$raw_gallery = get_field( 'airliner_gallery' );

// Проверка на валидность и ограничение до 10 шт.
$gallery = [];
if ( ! empty( $raw_gallery ) && is_array( $raw_gallery ) ) {
    foreach( $raw_gallery as $item ) {
        if ( ! empty( $item['ID']) && ! empty( $item['url'] ) ) {
            $gallery[] = $item;
        }
        if ( count( $gallery ) >= 10 ) {
            break;
        }
    }
}

if ( ! empty( $gallery ) ) :
?>

    <!-- Секция: Галерея -->
    <section class="section airliner-gallery">
        <div class="container">

            <!-- Заголовок секции -->
            <?php
                get_template_part( 'template-parts/components/ui/section-header', null, [
                    'number' => '02',
                    'data' => [
                        'header_label' => 'Галерея',
                        'header_title' => 'Фотографии самолёта',
                        'header_description' => 'Рассмотрите самолёт с разных ракурсов, изучите особенности его внешнего облика, интерьера и конструкции на фотографиях.',
                        'header_theme' => 'inverse',
                    ]
                ]);
            ?>

            <!-- Галерея авиалайнера -->
            <div class="gallery-slider">

                <!-- Основной слайдер -->
                <div class="swiper main-swiper">
                    <div class="swiper-wrapper">

                        <?php foreach( $gallery as $index => $image ) :
                            // Получение данных изображения
                            $image_id = absint( $image['ID'] ); // ID изображения
                            $image_url = $image['url'];  // Полный путь к изображению
                            $image_alt = $image['alt'] ?? ''; // Alt-атрибут изображения
                            $image_caption = $image['caption'] ?? ''; // Подпись изображения
                        ?>

                            <div class="swiper-slide">

                                <!-- Изображение основного слайдера -->
                                <a 
                                    href="<?php echo esc_url( $image_url ); ?>"
                                    class="card-gallery glightbox"
                                    data-gallery="plane-gallery"
                                    data-description="<?php echo esc_attr( $image_caption ); ?>"
                                >

                                    <!-- Вывод изображения -->
                                    <?php 
                                        echo wp_get_attachment_image( 
                                            $image_id,
                                            'large',
                                            false,
                                            [
                                                'alt' => $image_alt,
                                                'loading' => $index === 0 ? 'eager' : 'lazy',
                                                'decoding' => 'async',
                                            
                                            ]
                                        );
                                    ?>

                                </a>

                            </div>

                        <?php endforeach; ?>

                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>

                <!-- Слайдер с миниатюрами -->
                <?php if ( count( $gallery ) > 1 ) : ?>
                    <div class="swiper thumbs-swiper">
                        <div class="swiper-wrapper">
                            
                            <?php foreach( $gallery as $image ) :
                                $image_id = absint( $image['ID'] );
                                $image_alt = $image['alt'] ?? '';
                            ?>

                                <div class="swiper-slide">
                                    <!-- Миниатюра основого изображения -->
                                    <?php 
                                        echo wp_get_attachment_image( 
                                            $image_id,
                                            'medium',
                                            false,
                                            [
                                                'alt'      => $image_alt,
                                                'loading'  => 'lazy',
                                                'decoding' => 'async',
                                            ]
                                        );
                                    ?>
                                </div>
                            
                            <?php endforeach; ?>

                        </div>
                    </div>
                <?php endif; ?>

            </div>

        </div>
    </section>

<?php endif; ?>