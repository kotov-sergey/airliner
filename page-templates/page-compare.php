<?php
/* Template Name: Сравнение авиалайнеров */

// Получение ID страницы
$page_id = get_queried_object_id();

// Получение SEO-текста
$compare_seo = get_field( 'compare_seo', $page_id );

// Получение изображения-заглушки
$placeholder = get_template_directory_uri() . '/public/images/empty-placeholder.png';

// Получение ID авиалайнеров из адресной строки
$ids_param = isset( $_GET['ids'] ) && is_string( $_GET['ids'] )
    ? sanitize_text_field( wp_unslash( $_GET['ids'] ) )
    : '';

$plane_ids = ! empty( $ids_param )
    ? array_map( 'absint', explode( ',', $ids_param ) )
    : [];

// Удаление нулевых и повторяющихся ID
$plane_ids = array_filter( $plane_ids );
$plane_ids = array_unique( $plane_ids );
$plane_ids = array_values( $plane_ids );

// Ограничение максимального количества авиалайнеров
$plane_ids = array_slice( $plane_ids, 0, 4 );

// Подготовка данных сравнения
$compare_query = null;
$winners = [];

if ( count( $plane_ids ) >= 1 ) {

    // Запрос данных авиалайнеров
    $compare_query = new WP_Query( [
        'post_type'      => 'airliner',
        'post_status'    => 'publish',
        'post__in'       => $plane_ids,
        'orderby'        => 'post__in',
        'posts_per_page' => count( $plane_ids ),
    ] );

    // Проверка найденных авиалайнеров
    if ( $compare_query->found_posts >= 1 ) {

        // Получение ID найденных авиалайнеров
        $valid_plane_ids = wp_list_pluck( $compare_query->posts, 'ID' );

        // Данные лучших характеристик авиалайнеров
        $winners = get_airliner_compare_winners( $valid_plane_ids );
    }
}

get_header();
?>

<main class="site-main page-compare">

    <!-- Hero-секция -->
    <?php
        get_template_part( 'template-parts/components/pages/page-header', null, [
            'title'            => 'Сравнение авиалайнеров',
            'description'      => 'Сопоставляйте технические характеристики пассажирских самолётов и изучайте их особенности, преимущества и различия.',
            'show_breadcrumbs' => true,
        ] );
    ?>

    <section class="section page-compare__content">
        <div class="container">

            <?php if ( $compare_query && $compare_query->found_posts >= 1 ) : ?>

                <!-- Заголовок секции -->
                <?php
                    get_template_part( 'template-parts/components/ui/section-header', null, [
                        'data' => [
                            'header_title' => 'Результаты сравнения авиалайнеров',
                        ],
                    ] );
                ?>

                <!-- Таблица сравнения авиалайнеров -->
                <?php
                    get_template_part( 'template-parts/components/comparison/compare-table', null, [
                        'query'   => $compare_query,
                        'winners' => $winners,
                    ] );
                ?>

                <?php wp_reset_postdata(); ?>

            <?php else : ?>

                <!-- Заглушка, если авиалайнеры не найдены -->
                <div class="empty-state">

                    <img src="<?php echo esc_url( $placeholder ); ?>" class="empty-state__img" alt="" />

                    <?php if ( ! empty( $plane_ids ) ) : ?>
                        <p class="empty-state__text">Не удалось найти выбранные авиалайнеры для сравнения.</p>
                    
                    <?php else : ?>
                         <p class="empty-state__text">Вы пока не выбрали авиалайнеры для сравнения.</p>
                    <?php endif; ?>

                    <a href="<?php echo esc_url( home_url( '/airliners/' ) ); ?>" class="btn btn--primary">
                        Перейти в каталог
                    </a>
                    
                </div>

            <?php endif; ?>

        </div>
    </section>

    <!-- SEO-текст сравнения -->
    <?php if ( ! empty( $compare_seo ) ) : ?>
        <section class="section section--alt page-compare__seo">
            <div class="container container--narrow">
                <div class="entry-content">
                    <?php echo wp_kses_post( $compare_seo ); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</main>

<?php get_footer(); ?>