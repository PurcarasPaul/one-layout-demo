<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', [ 'gallery', 'caption', 'style', 'script' ] );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'one-layout', get_stylesheet_uri(), [], filemtime( __DIR__ . '/style.css' ) );
} );

function ol_site() {
	static $site;
	return $site ?? $site = require __DIR__ . '/site.php';
}

/** Section and menu entry of the page being shown, or null. */
function ol_here() {
	$slug = is_home() ? 'blog' : ( is_page() ? get_post_field( 'post_name', get_queried_object_id() ) : '' );
	foreach ( ol_site()['menu'] as $section => $links ) {
		if ( isset( $links[ $slug ] ) ) {
			return [ 'section' => $section, 'slug' => $slug, 'label' => $links[ $slug ][0], 'type' => $links[ $slug ][1] ];
		}
	}
	return null;
}

function ol_phone_links() {
	foreach ( ol_site()['phones'] as $p ) {
		printf( '<a href="tel:%s">%s %s</a> ', esc_attr( $p['tel'] ), esc_html( $p['label'] ), esc_html( $p['text'] ) );
	}
}

/** Shared by the form and its handler: values typed so far, errors, state. */
function ol_quote( $set = null ) {
	static $q = [ 'values' => [], 'errors' => [], 'failed' => false ];
	return $set ? $q = array_merge( $q, $set ) : $q;
}

// No nonce on purpose: page caches serve old ones and real customers get rejected. The form only sends mail.
add_action( 'template_redirect', function () {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] || ! isset( $_POST['ol_quote'] ) ) {
		return;
	}
	$in   = wp_unslash( $_POST );
	$back = home_url( strtok( wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) );
	$get  = function ( $key ) use ( $in ) {
		return is_string( $in[ $key ] ?? null ) ? $in[ $key ] : '';
	};
	$v    = [
		'name'    => sanitize_text_field( $get( 'ol_name' ) ),
		'email'   => sanitize_text_field( $get( 'ol_email' ) ),
		'phone'   => sanitize_text_field( $get( 'ol_phone' ) ),
		'type'    => sanitize_text_field( $get( 'ol_type' ) ),
		'message' => sanitize_textarea_field( $get( 'ol_message' ) ),
	];
	if ( '' !== $get( 'ol_website' ) ) { // Trap field: people never see it. Bots get the same answer as people.
		wp_safe_redirect( $back . '?sent=1#quote', 303 );
		exit;
	}
	$errors = [];
	if ( '' === $v['name'] ) {
		$errors['name'] = 'Please enter your name.';
	}
	if ( ! is_email( $v['email'] ) ) {
		$errors['email'] = 'Please check the email address.';
	}
	if ( ! in_array( $v['type'], ol_site()['types'], true ) ) {
		$errors['type'] = 'Please choose one.';
	}
	if ( $errors ) {
		ol_quote( [ 'values' => $v, 'errors' => $errors ] );
		return;
	}
	$sent = wp_mail(
		get_option( 'admin_email' ),
		sprintf( 'Quote request: %s, %s', $v['type'], $v['name'] ),
		"Name: {$v['name']}\nEmail: {$v['email']}\nPhone: {$v['phone']}\nRequest: {$v['type']}\nSent from: $back\n\n{$v['message']}",
		[ 'Reply-To: ' . $v['email'] ]
	);
	if ( $sent ) {
		wp_safe_redirect( $back . '?sent=1#quote', 303 );
		exit;
	}
	ol_quote( [ 'values' => $v, 'failed' => true ] );
} );

/** One text field with its label and error. */
function ol_field( $key, $label, $type, $auto, $required = false ) {
	$q   = ol_quote();
	$err = $q['errors'][ $key ] ?? '';
	printf(
		'<div><label for="ol_%1$s">%2$s</label><input id="ol_%1$s" name="ol_%1$s" type="%3$s" autocomplete="%4$s" value="%5$s"%6$s%7$s>%8$s</div>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_attr( $type ),
		esc_attr( $auto ),
		esc_attr( $q['values'][ $key ] ?? '' ),
		$required ? ' required' : '',
		$err ? ' aria-invalid="true" aria-describedby="ol_' . esc_attr( $key ) . '_err"' : '',
		$err ? '<p class="err" id="ol_' . esc_attr( $key ) . '_err">' . esc_html( $err ) . '</p>' : ''
	);
}
