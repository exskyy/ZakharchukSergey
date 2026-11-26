<?php
defined( 'ABSPATH' ) || exit;

function vg_phone( $value ) {
	return preg_match( '/^\+?[0-9 ()\-]{4,30}$/D', $value ) ? $value : '';
}

add_action( 'customize_register', function ( $customizer ) {
	$customizer->add_section( 'vg_portfolio', array( 'title' => 'Портфолио видеографа', 'priority' => 30 ) );
	$settings = array(
		'vg_name'       => array( 'Имя в шапке и подвале', 'text', 'sanitize_text_field', '' ),
		'vg_role'       => array( 'Профессия', 'text', 'sanitize_text_field', 'Videographer' ),
		'vg_email'      => array( 'Контактный email', 'email', 'sanitize_email', '' ),
		'vg_phone'      => array( 'Телефон', 'text', 'vg_phone', '' ),
		'vg_telegram'   => array( 'Ссылка на Telegram', 'url', 'esc_url_raw', '' ),
		'vg_show_stills' => array( 'Показывать макет, пока нет опубликованных работ', 'checkbox', 'rest_sanitize_boolean', true ),
	);
	foreach ( $settings as $name => $options ) {
		list( $label, $type, $sanitize, $default ) = $options;
		$customizer->add_setting( $name, array( 'sanitize_callback' => $sanitize, 'default' => $default ) );
		$customizer->add_control( $name, array( 'label' => $label, 'section' => 'vg_portfolio', 'type' => $type ) );
	}
} );

function vg_name() {
	return get_theme_mod( 'vg_name' ) ?: '[Имя видеографа]';
}

add_action( 'acf/init', function () {
	$about = get_page_by_path( 'about' );
	if ( ! $about ) {
		return;
	}
	acf_add_local_field_group( array(
		'key' => 'group_vg_about', 'title' => 'Дополнительно об авторе',
		'fields' => array(
			array( 'key' => 'field_vg_approach', 'name' => 'vg_approach', 'label' => 'Подход к работе', 'type' => 'textarea' ),
			array( 'key' => 'field_vg_clients', 'name' => 'vg_clients', 'label' => 'Клиенты и сотрудничество', 'type' => 'textarea' ),
		),
		'location' => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $about->ID ) ) ),
	) );
} );

function vg_contacts() {
	$email    = sanitize_email( get_theme_mod( 'vg_email', '' ) );
	$phone    = vg_phone( get_theme_mod( 'vg_phone', '' ) );
	$telegram = esc_url_raw( get_theme_mod( 'vg_telegram', '' ), array( 'http', 'https' ) );
	$links    = array();
	if ( is_email( $email ) ) {
		$links['Email'] = array( $email, 'mailto:' . $email );
	}
	if ( $phone ) {
		$links['Телефон'] = array( $phone, 'tel:' . preg_replace( '/[^+0-9]/', '', $phone ) );
	}
	if ( $telegram ) {
		$links['Telegram'] = array( 'Telegram', $telegram );
	}
	return $links;
}
