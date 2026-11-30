<?php
defined( 'ABSPATH' ) || exit;

function vg_phone( $value ) {
	if ( ! is_string( $value ) || ! preg_match( '/^\+?[0-9 ()\-]{4,30}$/D', $value ) ) {
		return '';
	}
	$digits = strlen( preg_replace( '/\D/', '', $value ) );
	return $digits >= 4 && $digits <= 15 ? $value : '';
}

function vg_portfolio_settings() {
	return array(
		'vg_name'        => array( 'Имя в шапке и подвале', 'text', 'sanitize_text_field', 'Сергей Захарчук' ),
		'vg_role'        => array( 'Профессия', 'text', 'sanitize_text_field', 'Видеограф, режиссёр монтажа' ),
		'vg_email'       => array( 'Контактный email', 'email', 'sanitize_email', 's_zaxarchuk@bk.ru' ),
		'vg_phone'       => array( 'Телефон', 'text', 'vg_phone', '+79208169057' ),
		'vg_telegram'    => array( 'Ссылка на Telegram', 'url', 'esc_url_raw', 'https://t.me/GREY_DOP' ),
		'vg_instagram'   => array( 'Ссылка на Instagram', 'url', 'esc_url_raw', 'https://www.instagram.com/GREY_DOP/' ),
		'vg_show_stills' => array( 'Показывать макет, пока нет опубликованных работ', 'checkbox', 'rest_sanitize_boolean', true ),
	);
}

function vg_portfolio_setting( $name ) {
	return get_theme_mod( $name, vg_portfolio_settings()[ $name ][3] );
}

add_action( 'customize_register', function ( $customizer ) {
	$customizer->add_section( 'vg_portfolio', array( 'title' => 'Портфолио видеографа', 'priority' => 30 ) );
	foreach ( vg_portfolio_settings() as $name => $options ) {
		list( $label, $type, $sanitize, $default ) = $options;
		$customizer->add_setting( $name, array( 'sanitize_callback' => $sanitize, 'default' => $default ) );
		$customizer->add_control( $name, array( 'label' => $label, 'section' => 'vg_portfolio', 'type' => $type ) );
	}
} );

function vg_name() {
	return vg_portfolio_setting( 'vg_name' ) ?: vg_portfolio_settings()['vg_name'][3];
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
	$email     = sanitize_email( vg_portfolio_setting( 'vg_email' ) );
	$phone     = vg_phone( vg_portfolio_setting( 'vg_phone' ) );
	$telegram  = esc_url_raw( vg_portfolio_setting( 'vg_telegram' ), array( 'http', 'https' ) );
	$instagram = esc_url_raw( vg_portfolio_setting( 'vg_instagram' ), array( 'http', 'https' ) );
	$links     = array();
	if ( is_email( $email ) ) {
		$links['Email'] = array( $email, 'mailto:' . $email );
	}
	if ( $phone ) {
		$links['Телефон'] = array( $phone, 'tel:' . preg_replace( '/[^+0-9]/', '', $phone ) );
	}
	if ( $telegram ) {
		$links['Telegram'] = array( 'Telegram', $telegram );
	}
	if ( $instagram ) {
		$links['Instagram'] = array( 'Instagram', $instagram );
	}
	return $links;
}
