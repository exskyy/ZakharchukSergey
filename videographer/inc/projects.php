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

const VG_PROJECTS_PER_PAGE = 12;

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'vg_start';
	return $vars;
} );

function vg_project_cards( $filters, $offset = 0 ) {
	$query = array(
		'post_type' => 'project', 'post_status' => 'publish', 'numberposts' => VG_PROJECTS_PER_PAGE + 1,
		'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
	) + $filters;
	do {
		$posts = get_posts( $query + array( 'offset' => $offset ) );
		foreach ( $posts as $index => $post ) {
			$id = $post->ID;
			$cover_id = absint( get_post_meta( $id, 'vg_cover', true ) );
			$cover = $cover_id ? wp_get_attachment_image_url( $cover_id, 'large' ) : '';
			if ( ! $cover ) {
				$cover_id = get_post_thumbnail_id( $post );
				$cover = $cover_id ? wp_get_attachment_image_url( $cover_id, 'large' ) : '';
			}
			$preview = vg_project_video( $id, 'vg_preview' );
			$film    = vg_project_video( $id, 'vg_film' );
			if ( $cover || $preview || $film ) {
				// Смещение в исходной выборке учитывает и пропущенные записи без медиа.
				yield $offset + $index => array(
					'id' => $id, 'title' => get_the_title( $post ), 'category' => get_post_meta( $id, 'vg_category', true ),
					'cover_id' => $cover ? $cover_id : 0, 'cover' => $cover, 'preview' => $preview, 'film' => $film,
					'position' => get_post_meta( $id, 'vg_position', true ) ?: 'center', 'demo' => false,
				);
			}
		}
		$offset += count( $posts );
	} while ( count( $posts ) === $query['numberposts'] );
}

function vg_projects( $offset = 0, &$next_offset = null ) {
	$next_offset = null;
	$projects = array();
	$filters  = array();
	foreach ( vg_project_cards( array( 'meta_key' => 'vg_featured', 'meta_value' => '1' ) ) as $featured ) {
		$filters['post__not_in'] = array( $featured['id'] );
		if ( 0 === $offset ) {
			$projects[] = $featured;
		}
		break;
	}
	foreach ( vg_project_cards( $filters, $offset ) as $index => $project ) {
		if ( count( $projects ) === VG_PROJECTS_PER_PAGE ) {
			$next_offset = $index;
			break;
		}
		$projects[] = $project;
	}
	if ( ! $projects && 0 === $offset && get_theme_mod( 'vg_show_stills', true ) && ! wp_count_posts( 'project' )->publish ) {
		return vg_demo_projects();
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
