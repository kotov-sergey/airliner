<?php
/* Template Name: Производители самолётов */

// Получение заголовка страницы
$page_title = get_field( 'page_title' ) ?: get_the_title();

// Получение описания страницы
$page_description = get_field( 'page_description' ) ?: '';

// Получение SEO-текста страницы
$page_text = get_field( 'page_text' ) ?: '';

// Получение производителей
$brands = get_terms( [
    'taxonomy' => 'manufacturer',
    'hide_empty' => true,
    'orderby' => 'name',
    'order' => 'ASC',
] );

// Получение стран
$countries = get_terms( [
    'taxonomy' => 'country',
    'hide_empty' => false,
    'orderby' => 'name',
    'order' => 'ASC',
] );

get_header();
?>

<main class="site-main page-brands">

    <!-- Шапка страницы -->
    <?php
        get_template_part( 'template-parts/components/pages/page-header', null, [
            'title' => $page_title,
            'description' => $page_description,
            'show_breadcrumbs' => true,
            'modifier' => 'split',
            'aside' => [
                'template' => 'template-parts/components/data-display/page-header-specs',
                'args' => [
                    'specs' => [
                        [
                            'count' => '44',
                            'label' => 'Производителя',
                        ],
                        [
                            'count' => '591',
                            'label' => 'Модель',
                        ],
                        [
                            'count' => '18',
                            'label' => 'Стран',
                        ],
                    ],
                ],
            ],
        ] );
    ?>

    <!-- Сетка производителей -->
    <?php if ( ! empty( $brands ) && ! is_wp_error( $brands ) ) : ?>
        <section class="section page-brands__brands">
            <div class="container">
                
                <div class="l-grid l-grid--4 page-brands__grid">

                    <?php foreach( $brands as $brand ) : ?>
                        <?php 
                            get_template_part( 'template-parts/components/cards/card-brand', null, [
                                'current_brand' => $brand,
                            ] ); 
                        ?>
                    <?php endforeach; ?>

                </div>

            </div>
        </section>
    <?php endif; ?>

    <?php
    // Группировка производителей по ID страны
    $brands_by_country = [];

    if ( ! empty( $brands) && ! is_wp_error( $brands ) ) {
        foreach ( $brands as $brand ) {
            // Получение поля стран производителя
            $brand_countries = get_field( 'brand_country', $brand );

            if ( empty( $brand_countries ) ) {
                continue;
            }

            if ( ! is_array( $brand_countries ) ) {
                $brand_countries = [ $brand_countries ];
            }

            foreach( $brand_countries as $country_item ) {
                // Получение ID страны производителя
                $country_id = ( $country_item instanceof WP_Term ) ? $country_item->term_id : (int) $country_item;

                if ( $country_id ) {
                    $brands_by_country[ $country_id ][] = $brand;
                }
            }
        }
    }

    // Проверка наличия стран и сгруппированных производителей
    $has_country_brands = (
        ! empty( $countries )
        && ! is_wp_error( $countries )
        && ! empty( $brands_by_country )
    );
    ?>

    <?php if ( $has_country_brands ) : ?>

        <!-- Данные производителей по странам -->
        <section class="section section--alt page-brands__countries">
            <div class="container">

                <!-- Заголовок секции -->
                <?php
                    get_template_part( 'template-parts/components/ui/section-header', null, [
                        'number' => '02',
                        'data' => [
                            'header_label' => 'География авиастроения',
                            'header_title' => 'Производители по странам',
                            'header_description' => 'Познакомьтесь с авиастроительными компаниями разных стран и узнайте, какие пассажирские самолёты они разработали.',
                        ]
                    ]);
                ?>

                <!-- Сетка производителей по странам -->
                <div class="l-grid l-grid--2 countries-brands">

                    <?php foreach( $countries as $country ) : 
                        $country_brands = $brands_by_country[ $country->term_id ] ?? [];

                        if ( empty( $country_brands ) ) {
                            continue;
                        }
                    ?>
                        
                        <!-- Группа производителей по стране -->
                        <div class="country-group">

                            <div class="country-group__header">

                                <!-- Заголовок группы -->
                                <h3 class="country-group__title">
                                    <?php echo esc_html( $country->name ); ?>
                                </h3>

                                <!-- Счётчик группы -->
                                <span class="country-group__count">
                                    <?php 
                                        echo esc_html( 
                                            count( $country_brands) . ' ' . airliner_declension(
                                            count( $country_brands),
                                                [ 'производитель', 'производителя', 'производителей' ]
                                            )
                                        );
                                    ?>
                                </span>
                            </div>

                            <!-- Список производителей группы -->
                            <ul class="brands-list">

                                <?php foreach( $country_brands as $brand ) : 
                                
                                    $brand_url = get_term_link( $brand );

                                    if ( is_wp_error( $brand_url ) ) {
                                        continue;
                                    }
                                ?>

                                    <li class="brands-list__item">
                                        <a class="pill pill--solid brands-list__pill" href="<?php echo esc_url( $brand_url ); ?>">
                                            <?php echo esc_html( $brand->name ); ?>
                                        </a>
                                    </li>

                                <?php endforeach; ?>

                            </ul>
                        </div>

                    <?php endforeach; ?>
                    
                </div>

            </div>
        </section>

    <?php endif; ?>


    <!-- SEO-текст страницы -->
    <?php if ( ! empty( $page_text ) ) : ?>
        <section class="section page-brands__text">
            <div class="container container--narrow">
                <div class="entry-content">
                    <?php echo wp_kses_post( $page_text ); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Вывод кастомных секций -->
    <?php get_template_part( 'template-parts/builder' ); ?>

</main>

<?php get_footer(); ?>