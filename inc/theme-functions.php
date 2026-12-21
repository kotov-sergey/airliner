<?php
// Универсальные функции-помощники

// Функция склонения для подсчета моделей
function airliner_declension( $number, $titles ) {
    $cases = array( 2, 0, 1, 1, 1, 2 );
    return $titles[ ($number % 100 > 4 && $number % 100 < 20) ? 2 : $cases[min($number % 10, 5)] ];
}

// Функция подсчета времени чтения статьи
function airliner_get_reading_time( $post_id = null ) {
	$post = get_post( $post_id );

	if ( !$post ) {
		return '';
	}
	
	$content = strip_tags( strip_shortcodes( $post->post_content ) );

	$word_count = preg_match_all( '/\S+/u', $content, $matches );

	$words_per_minute = 200;

	$minutes = ceil( $word_count / $words_per_minute );

	if ( $minutes < 1 ) {
		$minutes = 1;
	}

	return $minutes . ' мин чтения';
}

// Функция получения svg иконки для характеристики
function airliner_get_svg( $filename ) {
	$path = get_template_directory() . '/public/icons/' . $filename . '.svg';

	if ( file_exists( $path ) ) {
		return file_get_contents( $path );
	}
	return '';
}

// Ограничиваем поиск WordPress: ищем ТОЛЬКО по заголовкам (post_title)
function airliner_search_by_title_only( $search, $wp_query ) {
    global $wpdb;

    // Если это не поиск, или поисковая строка пуста, ничего не меняем
    if ( empty( $search ) ) {
        return $search;
    }

    // Получаем слова из поискового запроса
    $q = $wp_query->query_vars;
    $n = ! empty( $q['exact'] ) ? '' : '%';
    $search = '';
    $searchand = '';

    // Формируем новый SQL запрос, который смотрит ТОЛЬКО в post_title
    foreach ( (array) $q['search_terms'] as $term ) {
        $term = esc_sql( $wpdb->esc_like( $term ) );
        $search .= "{$searchand}($wpdb->posts.post_title LIKE '{$n}{$term}{$n}')";
        $searchand = ' AND ';
    }

    if ( ! empty( $search ) ) {
        $search = " AND ({$search}) ";
        // Убираем из поиска посты с паролем (стандартная защита WP)
        if ( ! is_user_logged_in() ) {
            $search .= " AND ($wpdb->posts.post_password = '') ";
        }
    }

    return $search;
}
// Добавляем фильтр (Приоритет 500 гарантирует, что мы перебьем стандартные фильтры WP)
add_filter( 'posts_search', 'airliner_search_by_title_only', 500, 2 );

// Настройка хлебных крошек Rank Math для самолетов и производителей
add_filter( 'rank_math/frontend/breadcrumb/items', function( $crumbs, $class ) {
    
    // Для одиночного самолета и его таксономий вставляем "Авиалайнеры"
    if ( is_singular( 'airliner' ) || is_tax( [ 'body-type', 'airliner-status', 'country' ] ) ) {
        $airliners_crumb = [
            'Самолёты',
            home_url( '/planes/' ),
            'hide_in_schema' => false
        ];
        array_splice( $crumbs, 1, 0, [ $airliners_crumb ] );
    }

    // Для отдельного производителя (/manufacturers/boeing/) вставляем "Производители"
    if ( is_tax( 'manufacturer' ) ) {
        $manufacturers_crumb = [
            'Производители',
            home_url( '/manufacturers/' ),
            'hide_in_schema' => false
        ];
        array_splice( $crumbs, 1, 0, [ $manufacturers_crumb ] );
    }
    
    return $crumbs;
}, 10, 2 );