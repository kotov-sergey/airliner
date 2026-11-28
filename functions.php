<?php 
	// Настройки темы (поддержка логотипа и меню)
	require get_template_directory() . '/inc/theme-setup.php';

	// Подключение стилей и скриптов (Vite / CSS / JS)
	require get_template_directory() . '/inc/enqueue-scripts.php';

	// Регистрация типов записей и таксономий
	require get_template_directory() . '/inc/post-types.php';	
	
	// Функции-помощники
	require get_template_directory() . '/inc/theme-functions.php';

	// Функции вывода на экран
	require get_template_directory() . '/inc/template-tags.php';	

	// Данные для авиалайнеров
	require get_template_directory() . '/inc/data-airliners.php';

	// AJAX-фильтры для страницы каталога
	require get_template_directory() . '/inc/ajax-filters.php';