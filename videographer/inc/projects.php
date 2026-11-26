<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'project', array(
		'labels'       => array( 'name' => 'Видеоработы', 'singular_name' => 'Видеоработа', 'add_new_item' => 'Добавить видеоработу' ),
		'show_ui'      => true,
		'show_in_rest' => true,
		'public'       => false,
		'menu_icon'    => 'dashicons-video-alt2',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
	) );
} );

add_action( 'acf/init', function () {
	$fields = array(
		array( 'name' => 'vg_preview', 'label' => 'Короткое превью', 'type' => 'file', 'mime_types' => 'mp4', 'return_format' => 'id' ),
		array( 'name' => 'vg_film', 'label' => 'Полное видео', 'type' => 'file', 'mime_types' => 'mp4', 'return_format' => 'id' ),
		array( 'name' => 'vg_cover', 'label' => 'Обложка', 'type' => 'image', 'return_format' => 'id' ),
		array( 'name' => 'vg_category', 'label' => 'Категория', 'type' => 'text' ),
		array( 'name' => 'vg_featured', 'label' => 'Главная работа', 'type' => 'true_false' ),
		array( 'name' => 'vg_position', 'label' => 'Положение кадра', 'type' => 'select', 'choices' => array( 'center' => 'По центру', 'top' => 'Сверху', 'bottom' => 'Снизу', 'left' => 'Слева', 'right' => 'Справа' ) ),
	);
	foreach ( $fields as &$field ) {
		$field['key'] = 'field_' . $field['name'];
	}
	unset( $field );
	acf_add_local_field_group( array(
		'key'      => 'group_vg_project',
		'title'    => 'Материалы проекта',
		'fields'   => $fields,
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'project' ) ) ),
	) );
} );

function vg_demo_projects() {
	// Рабочие названия с утверждённого макета. Записи в базе не создаются.
	$stills = array( 'Solaris', 'Drive', 'Horizon', 'Reverie', 'Altitude', 'Solace' );
	$projects = array();
	foreach ( $stills as $title ) {
		$projects[] = array(
			'title' => $title, 'cover' => get_theme_file_uri( 'assets/images/' . strtolower( $title ) . '.jpg' ),
			'category' => 'Макет', 'preview' => '', 'film' => '', 'position' => 'center', 'demo' => true,
		);
	}
	return $projects;
}

function vg_project_video( $post_id, $key ) {
	$attachment = absint( get_post_meta( $post_id, $key, true ) );
	return $attachment && 'video/mp4' === get_post_mime_type( $attachment ) ? wp_get_attachment_url( $attachment ) : '';
}

function vg_projects() {
	$posts = get_posts( array(
		'post_type' => 'project', 'post_status' => 'publish', 'numberposts' => -1,
		'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
	) );
	if ( ! $posts && get_theme_mod( 'vg_show_stills', true ) ) {
		return vg_demo_projects();
	}
	$projects = array();
	$featured = null;
	foreach ( $posts as $post ) {
		$id = $post->ID;
		$cover = wp_get_attachment_image_url( absint( get_post_meta( $id, 'vg_cover', true ) ), 'full' ) ?: get_the_post_thumbnail_url( $post, 'full' );
		$project = array(
			'title' => get_the_title( $post ), 'category' => get_post_meta( $id, 'vg_category', true ),
			'cover' => $cover, 'preview' => vg_project_video( $id, 'vg_preview' ), 'film' => vg_project_video( $id, 'vg_film' ),
			'position' => get_post_meta( $id, 'vg_position', true ) ?: 'center', 'demo' => false,
		);
		if ( ! $project['cover'] && ! $project['preview'] && ! $project['film'] ) {
			continue;
		}
		if ( null === $featured && get_post_meta( $id, 'vg_featured', true ) ) {
			$featured = $project;
		} else {
			$projects[] = $project;
		}
	}
	if ( null !== $featured ) {
		array_unshift( $projects, $featured );
	}
	return $projects;
}

add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( ! $screen || 'project' !== $screen->post_type ) {
		return;
	}
	$featured = get_posts( array( 'post_type' => 'project', 'post_status' => 'publish', 'meta_key' => 'vg_featured', 'meta_value' => '1', 'fields' => 'ids', 'numberposts' => 2 ) );
	if ( count( $featured ) > 1 ) {
		echo '<div class="notice notice-warning"><p>Несколько главных работ. На главной показывается первая из них по порядку.</p></div>';
	}
} );
