<?php 
// Компонент мета-данных карточки

// Получение названия категории поста
$categories = get_the_category();
$category_name = ! empty( $categories ) ? $categories[0]->name : '';

// Получение даты поста
$date = get_the_date('j M, Y');
$datetime = get_the_date('c');

// Получение время чтения поста
$read_time = airliner_get_reading_time();

// Классы и модификаторы компонента
$modifier = $args['modifier'] ?? '';

$classes = 'post-meta';
if ( $modifier ) {
    $classes .= ' ' . $modifier;
}
?>

<div class="<?php echo esc_attr( $classes ); ?>">

    <!-- Категория поста -->
    <?php if ( $category_name ) : ?>
        <span class="pill pill--solid post-meta__category">
            <?php echo esc_html( $category_name ); ?>
        </span>
    <?php endif; ?>

    <!-- Дата публикации поста -->
    <time class="post-meta__date" datetime="<?php echo esc_attr( $datetime ); ?>">
        <svg 
            xmlns="http://www.w3.org/2000/svg" 
            width="24" height="24" 
            viewBox="0 0 24 24" 
            fill="none" 
            stroke="currentColor" 
            stroke-width="2" 
            stroke-linecap="round" 
            stroke-linejoin="round" 
            class="post-meta__icon"
        >
            <path d="M8 2v3"/>
            <path d="M16 2v3"/>
            <rect x="3" y="3" width="18" height="18" rx="2"/>
            <path d="M3 9h18"/><path d="M8 13h.01"/>
            <path d="M12 13h.01"/><path d="M16 13h.01"/>
            <path d="M8 17h.01"/><path d="M12 17h.01"/>
            <path d="M16 17h.01"/>
        </svg>

        <?php echo esc_html( $date ); ?>
    </time>
    
    <!-- Время чтения поста -->
    <?php if ( $read_time ) : ?>
        <span class="post-meta__read-time">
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
                class="post-meta__icon"
            >
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 6v6l4 2"/>
            </svg>

            <?php echo esc_html( $read_time ); ?>
        </span>
    <?php endif; ?>

</div>