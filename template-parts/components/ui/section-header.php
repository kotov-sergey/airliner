<?php
// Компонент заголовка секции

$section_number = $args['number'] ?? '';
$header_data = $args['data'] ?? null;

// Проверка наличия данных
if ( ! is_array( $header_data ) || empty( $header_data['header_title'] ) ) {
    return;
}

// Основные данные
$section_label = $header_data['header_label'] ?? '';
$section_title = $header_data['header_title'];
$section_description = $header_data['header_description'] ?? '';
$section_link = $header_data['header_link'] ?? [];

// Варианты оформления
$section_theme = $header_data['header_theme'] ?? 'default';
$section_alignment = $header_data['header_alignment'] ?? 'left';
$section_tag = $header_data['header_tag'] ?? 'h2';

// Разрешенные значения
$allowed_themes = [ 'default', 'inverse' ];
$allowed_alignments = [ 'left', 'center' ];
$allowed_tags = [ 'h2', 'h3', 'h4', 'h5', 'h6' ];

// Проверка темы оформления
if ( ! in_array( $section_theme, $allowed_themes, true ) ) {
    $section_theme = 'default';
}

// Проверка выравнивания
if ( ! in_array( $section_alignment, $allowed_alignments, true ) ) {
    $section_alignment = 'left';
}

// Проверка HTML-тега
if ( ! in_array( $section_tag, $allowed_tags, true ) ) {
    $section_tag = 'h2';
}

// Данные ссылки
$link_url = is_array( $section_link ) ? ( $section_link['url'] ?? '' ) : '';
$link_title = is_array( $section_link ) ? ( $section_link['title'] ?? '' ) : '';
$link_target = is_array( $section_link ) ? ( $section_link['target'] ?? '_self' ) : '_self';

// Формирование классов
$section_classes = [
    'section-header',
    'section-header--' . $section_theme,
    'section-header--' . $section_alignment,
];
?>

<div class="<?php echo esc_attr( implode( ' ', $section_classes ) ); ?>">

	<!-- Мета-данные -->
	<?php if ( $section_number && $section_label ) : ?>
		<div class="section-header__meta">
			
			<?php if ( $section_number ) : ?>
				<span class="section-header__number"><?php echo esc_html( $section_number ); ?></span>
			<?php endif; ?>

			<?php if ( $section_label ) : ?>
				<span class="section-header__label"><?php echo esc_html( $section_label ); ?></span>
			<?php endif; ?>

		</div>
	<?php endif; ?>

	<!-- Основной контент секции -->
	<div class="section-header__wrapper">

		<!-- Заголовок и описание секции -->
		<div class="section-header__content">

			<!-- Заголовок секции -->
			<<?php echo $section_tag; ?> class="section-header__title">
				<?php echo esc_html( $section_title ); ?>
			</<?php echo $section_tag; ?>>

			<!-- Описание секции -->
			<?php if ( $section_description ) : ?>
				<p class="section-header__description"><?php echo esc_html( $section_description ); ?></p>
			<?php endif; ?>
		
		</div>

		<!-- Ссылка действия секции -->
		<?php if ( $link_url && $link_title ) : ?>
			<div class="section-header__action">
				<a 
					class="section-header__link"
					href="<?php echo esc_url( $link_url ); ?>"
					target="<?php echo esc_attr( $link_target ); ?>"
					<?php echo $link_target === '_blank' ? 'rel="noopener noreferrer"' : ''; ?>
				>
					<?php echo esc_html( $link_title ); ?>

					<!-- Иконка ссылки -->
					<svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" viewBox="0 0 20 16" fill="none" aria-hidden="true">
						<path d="M2 8H18M18 8L13.5 3.5M18 8L13.5 12.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
		<?php endif; ?>

	</div>

</div>