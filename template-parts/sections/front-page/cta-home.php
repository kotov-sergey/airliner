<?php 
// Секция: CTA-блок на главной странице

// Фоновое изображение секции
$section_image = get_sub_field( 'section_background' );

// Заголовок секции
$section_title = get_sub_field( 'section_title' );

// Описание секции
$section_description = get_sub_field( 'section_description' );

// Кнопка секции
$section_button = get_sub_field( 'section_button' );

if ( ! $section_title && ! $section_description ) return;
?>

<!-- Секция призыва к действию -->
<section class="section cta-home">

    <div class="cta-home__background">

        <?php if ( ! empty( $section_image['ID'] ) ) : ?>

            <!-- Фоновое изображение секции -->
            <?php
                echo wp_get_attachment_image( $section_image['ID'], 'full', false, array(
                    'class' => 'cta-home__image',
                    'loading' => 'lazy',
                ) );
            ?>

            <?php else : ?>

            <!-- Фоновое изображение-заглушка -->
            <img 
                src="<?php echo esc_url( get_template_directory_uri() . '/public/images/cta-home-bg.webp' ); ?>" 
                class="cta-home__image" 
                alt=""
                loading="lazy" 
            />

        <?php endif; ?>

        <!-- Затемнение фонового изображения секции -->
        <div class="cta-home__overlay"></div>

    </div>

    <div class="container cta-home__inner">

        <!-- Общий контент секции -->
        <div class="cta-home__content">

            <!-- Заголовок секции -->
            <?php if ( $section_title ) : ?>
                <h2 class="cta-home__title"><?php echo esc_html( $section_title ); ?></h2>
            <?php endif; ?>

            <!-- Описание секции -->
            <?php if ( $section_description ) : ?>
                <div class="cta-home__description">
                    <?php echo wp_kses_post( wpautop( $section_description ) ); ?>
                </div>
            <?php endif; ?>

            <!-- Кнопка секции -->
            <?php if ( is_array( $section_button ) ) :
                $button_url = $section_button['url'] ?? '';
                $button_title = $section_button['title'] ?? '';
                $button_target = $section_button['target'] ?? '_self';
            ?>

                <?php if ( ! empty( $button_url ) && ! empty( $button_title ) ) : ?>

                    <a 
                        class="btn btn--primary cta-home__btn"
                        href="<?php echo esc_url( $button_url ); ?>" 
                        target="<?php echo esc_attr( $button_target ); ?>"
                        <?php echo $button_target === '_blank' ? 'rel="noopener noreferrer"' : ''; ?>
                    >
                        <?php echo esc_html( $button_title ); ?>
                    </a>

                <?php endif; ?>

            <?php endif; ?>

        </div>

    </div>

</section>