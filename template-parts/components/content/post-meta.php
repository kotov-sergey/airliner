<?php 
// Компонент: Мета-данные поста

// Получение даты поста
$date = get_the_date('j M, Y');
$datetime = get_the_date('c');

// Получение время чтения поста
$read_time = airliner_get_reading_time();
?>

<!-- Дата публикации поста -->
<time class="post-date" datetime="<?php echo esc_attr( $datetime ); ?>">
    <?php echo esc_html( $date ); ?>
</time>

<!-- Время чтения поста -->
<?php if ( $read_time ) : ?>
    <span class="post-read-time">
        <?php echo esc_html( $read_time ); ?>
    </span>
<?php endif; ?>