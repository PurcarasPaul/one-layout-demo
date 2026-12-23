<?php
/**
 * Plugin Name: One Layout demo content
 * Description: Creates the invented pages of the demo and keeps form mail inside the demo. Not for a real site.
 * Version: 0.1
 * License: GPL-2.0-or-later
 */
defined( 'ABSPATH' ) || exit;

// Nothing leaves the visitor's browser: the last message is stored and shown instead of being sent.
add_filter( 'pre_wp_mail', function ( $sent, $mail ) {
	update_option( 'ol_demo_mail', $mail['subject'] . "\n\n" . $mail['message'], false );
	return true;
}, 10, 2 );

add_filter( 'wp_redirect', function ( $to ) {
	return str_replace( '?sent=1#quote', '?sent=1#demo-mail', $to );
} );

add_filter( 'the_content', function ( $text ) {
	$mail = get_option( 'ol_demo_mail' );
	return isset( $_GET['sent'] ) && $mail ? '<h2 id="demo-mail">Sent. This is the email the owner would get</h2><pre style="white-space:pre-wrap;background:#f4f7f6;padding:1em">' . esc_html( $mail ) . '</pre>' . $text : $text;
} );

// Runs once, on the first request, when the theme is already active.
add_action( 'init', function () {
	if ( get_option( 'ol_demo_ready' ) || 'one-layout' !== get_stylesheet() ) {
		return;
	}
	update_option( 'ol_demo_ready', 1 );
	$filler = '<p>Demo page. On a real site your own text and photos go here, unchanged, at the same address.</p>';
	$pages  = [
		'home'       => [ 'One layout for every page', 'A working demo with an invented fence company.', '<p>Every page here uses the same header, footer and quote form. The phone numbers, address and menu are written once, in one file, so a number and its link cannot disagree.</p><h2>Try it</h2><ol><li>Open Gates from the Services menu. The form below already has Gates chosen.</li><li>Send the form with a wrong email address. It says what is wrong and keeps your text.</li><li>Send it again with a correct one. You will see the email the owner would get.</li></ol><h2>What is real</h2><p>The layout, menu, form checks and spam trap work. The company, numbers and texts are invented, the look is a placeholder, and no email leaves your browser.</p>' ],
		'free-quote' => [ 'Free quote', 'Tell us what you want to build and where.', '' ],
	];
	foreach ( ol_site()['menu'] as $links ) {
		foreach ( $links as $slug => $link ) {
			$pages[ $slug ] = [ $link[0], '', $filler ];
		}
	}
	foreach ( $pages as $slug => $p ) {
		$id = wp_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $p[0], 'post_excerpt' => $p[1], 'post_content' => $p[2] ] );
		if ( 'home' === $slug ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $id );
		}
	}
	update_option( 'blogname', ol_site()['name'] );
	$GLOBALS['wp_rewrite']->set_permalink_structure( '/%postname%/' );
	flush_rewrite_rules();
}, 20 );
