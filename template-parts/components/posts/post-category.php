<?php 
// Компонент: Категория поста

// Получение категорий поста
$categories = get_the_category( get_the_ID() );

// Получение первой категории
$category = ! empty( $categories ) ? $categories[0]->name : '';

if ( ! $category ) {
    return;
}
?>

<span class="pill pill--solid post-category">
    <?php echo esc_html( $category ); ?>
</span>