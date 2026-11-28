<?php

// Настройка темы и регистрация функционала
if ( ! function_exists( 'airliner_setup' ) ) {
	
	function airliner_setup() {
		
        // Автоматический вывод тега <title>
        add_theme_support( 'title-tag' );

		// Поддержка миниатюр (Post Thumbnails)
		add_theme_support( 'post-thumbnails' );

		// Поддержка кастомного логотипа
		add_theme_support( 'custom-logo', array(
			'height'      => 40,
			'width'       => 150,
			'flex-height' => true,
			'flex-width'  => true,
		) );

		// Поддержка HTML5 разметки
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		) );

		// Регистрация областей меню
		register_nav_menus( array(
			'primary'   => 'Главное меню',
			'secondary' => 'Служебное меню',
		) );
	}
}

add_action( 'after_setup_theme', 'airliner_setup' );


// Очистка WordPress от лишнего мусора (Emojis)
function airliner_cleanup_head() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' ); 
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' ); 
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'after_setup_theme', 'airliner_cleanup_head' );

// Вспомогательные настройки

// Добавление SVG в список разрешенных файлов для загрузки
function svg_upload_allow( $mimes ) {
	$mimes['svg']  = 'image/svg+xml';

	return $mimes;
}

add_filter( 'upload_mimes', 'svg_upload_allow' );

// Скрытие админ-панели на фронтенде (черная полоса сверху)
show_admin_bar( false );

// Изменение окончания отрывка [...] на троеточие
add_filter( 'excerpt_more', fn() => '...' );

// Ограничение главного запроса на страницах таксономий авиалайнеров
function airliner_restrict_taxonomy_archives( $query ) {

    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }

    if ( $query->is_tax( [
        'manufacturer',
        'body-type',
        'airliner-status',
        'range',
        'engine',
        'country',
    ] ) ) {
        $query->set( 'post_type', 'airliner' );
    }
}
add_action( 'pre_get_posts', 'airliner_restrict_taxonomy_archives' );

// Ограничение главного поискового запроса авиалайнерами и публикациями
function airliner_search_post_types( $query ) {

    if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
        return;
    }

    $query->set( 'post_type', [ 'airliner', 'post' ] );
}
add_action( 'pre_get_posts', 'airliner_search_post_types' );