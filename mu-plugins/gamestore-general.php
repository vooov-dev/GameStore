<?php
/*
 * Plugin Name: Gamestore General
 * Description: General plugin for the Gamestore site.
 * Version: 0.0.1
 * Author: GKVSO
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: gamestore-general
 * Domain Path: /languages
*/

// TODO: Добавить комментарий, а так-же переместить эту функцию в мой репозиторий для функций wordpress
// По сути бесполезная функция, потому что можно просто отключить виджеты в админке
// TODO: Возможно стоит убрать
function gkvso_remove_dashboard_widgets() {
	global $wp_meta_boxes;

	unset( $wp_meta_boxes['dashboard']['normal']['core']['dashboard_activity'] ); // Activity
	unset( $wp_meta_boxes['dashboard']['side']['core']['dashboard_quick_press'] ); // Quick Draft
	unset( $wp_meta_boxes['dashboard']['normal']['core']['dashboard_incoming_links'] ); // Incoming Links
	unset( $wp_meta_boxes['dashboard']['normal']['core']['dashboard_right_now'] );
	unset( $wp_meta_boxes['dashboard']['normal']['core']['dashboard_plugins'] ); // Plugins
	unset( $wp_meta_boxes['dashboard']['side']['core']['dashboard_recent_drafts'] ); // Recent Drafts
	unset( $wp_meta_boxes['dashboard']['normal']['core']['dashboard_recent_comments'] ); // Recent Comments
	unset( $wp_meta_boxes['dashboard']['side']['core']['dashboard_primary'] ); // WordPress Events and News
	unset( $wp_meta_boxes['dashboard']['side']['core']['dashboard_secondary'] ); // Other WordPress News
	unset( $wp_meta_boxes['dashboard']['side']['core']['dashboard_right_now'] ); // At a Glance
	unset( $wp_meta_boxes['dashboard']['normal']['core']['yoast_db_widget'] ); // Yoast SEO
	unset( $wp_meta_boxes['dashboard']['normal']['core']['dashboard_site_health'] ); //
}
add_action( 'wp_dashboard_setup', 'gkvso_remove_dashboard_widgets' );

// TODO: Переместить эти функции в отдельный файл для поддержки SVG
/**
 * Разрешить загрузку SVG файлов
 * Добавляет поддержку SVG в медиабиблиотеку WordPress
 */
function gkvso_allow_svg_upload( $mimes ) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'gkvso_allow_svg_upload' );

/**
 * Исправить отображение SVG в медиабиблиотеке
 * Добавляет корректное отображение миниатюр SVG файлов
 */
function gkvso_fix_svg_display_for_media_uploader( $response, $attachment, $meta ) {
	if ( $response['type'] === 'image' && $response['subtype'] === 'svg+xml' ) {
		$response['image'] = array(
			'src' => $response['url'],
		);
	}
	return $response;
}
add_filter( 'wp_prepare_attachment_for_js', 'gkvso_fix_svg_display_for_media_uploader', 10, 3 );

/**
 * Добавить размеры для SVG файлов
 * Устанавливает размеры по умолчанию для SVG изображений
 */
function gkvso_svg_dimensions( $svg ) {
	$svg = simplexml_load_file( $svg );
	if ( $svg ) {
		$width  = (string) $svg['width'];
		$height = (string) $svg['height'];
		return array( 'width' => intval( $width ), 'height' => intval( $height ) );
	}
	// Размеры по умолчанию, если не удается определить
	return array( 'width' => 150, 'height' => 150 );
}

/**
 * Безопасность SVG - очистка содержимого
 * Проверяет SVG файлы на наличие потенциально опасного кода
 */
function gkvso_sanitize_svg( $file ) {
	// Проверяем, что это SVG файл
	if ( $file['type'] !== 'image/svg+xml' ) {
		return $file;
	}

	// Читаем содержимое файла
	$svg_content = file_get_contents( $file['tmp_name'] );
	
	// Список запрещенных тегов и атрибутов для безопасности
	$dangerous_tags = array( 'script', 'object', 'embed', 'iframe', 'link' );
	$dangerous_attrs = array( 'onload', 'onerror', 'onclick', 'onmouseover' );
	
	// Проверяем наличие опасных элементов
	foreach ( $dangerous_tags as $tag ) {
		if ( strpos( $svg_content, '<' . $tag ) !== false ) {
			$file['error'] = 'SVG файл содержит потенциально опасные элементы.';
			return $file;
		}
	}
	
	foreach ( $dangerous_attrs as $attr ) {
		if ( strpos( $svg_content, $attr . '=' ) !== false ) {
			$file['error'] = 'SVG файл содержит потенциально опасные атрибуты.';
			return $file;
		}
	}
	
	return $file;
}
add_filter( 'wp_handle_upload_prefilter', 'gkvso_sanitize_svg' );

/**
 * Добавить CSS для корректного отображения SVG в админке
 */
function gkvso_svg_admin_styles() {
	echo '<style>
		.attachment-info .thumbnail img[src$=".svg"] {
			width: 100% !important;
			height: auto !important;
		}
		.media-icon img[src$=".svg"] {
			width: 100%;
			height: auto;
		}
	</style>';
}
add_action( 'admin_head', 'gkvso_svg_admin_styles' );

