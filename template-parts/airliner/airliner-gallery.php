<?php
// Шаблон авиалайнера: Галерея

// Получение поля галереи
$gallery = get_field( 'airliner_gallery' );

// Ограничение максимального кол-ва изображений
if ( ! empty( $gallery ) && is_array( $gallery ) ) :
    $gallery = array_slice( $gallery, 0, 10 );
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

            <!-- Сетка галереи -->
            <div class="l-grid l-grid--auto-lg airliner-gallery__grid">
                
                <?php foreach ( $gallery as $image ) :

                    // Получение данных изображения
                    $image_id = absint( $image['ID'] ?? 0 ); // ID-изображения
                    $image_url = $image['url'] ?? '';  // Полный путь к изображению
                    $image_alt = $image['alt'] ?? ''; // Alt-атрибут
                    $image_caption = $image['caption'] ?? ''; // Подпись

                    // Проверка наличия изображения
                    if ( ! $image_id || ! $image_url ) {
                        continue;
                    }
                ?>

                    <!-- Карточка изображения -->
                    <a 
                        href="<?php echo esc_url( $image_url ); ?>"
                        class="card-gallery glightbox"
                        data-gallery="plane-gallery"
                        data-description="<?php echo esc_attr( $image_caption ); ?>"
                    >

                        <!-- Изображение -->
                        <?php 
                            echo wp_get_attachment_image( 
                                $image_id,
                                'large',
                                false,
                                [
                                    'alt' => $image_alt,
                                    'loading' => 'lazy',
                                    'decoding' => 'async',
                                
                                ]
                            );
                        ?>

                        <!-- Оверлей с иконкой -->
                        <div class="card-gallery__overlay">
                            <svg 
                                xmlns="http://www.w3.org/2000/svg" 
                                width="24" 
                                height="24" 
                                viewBox="0 0 24 24" 
                                fill="none" 
                                stroke="currentColor" 
                                stroke-width="2" 
                                stroke-linecap="round" 
                                stroke-linejoin="round"
                            >
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                <line x1="11" y1="8" x2="11" y2="14"></line>
                                <line x1="8" y1="11" x2="14" y2="11"></line>
                            </svg>
                        </div>

                    </a>

                <?php endforeach; ?>

            </div>

        </div>
    </section>

<?php endif; ?>