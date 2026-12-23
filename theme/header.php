<?php
defined( 'ABSPATH' ) || exit;
$here = ol_here();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#content">Skip to content</a>
<header>
	<div class="top"><div class="wrap"><?php ol_phone_links(); ?></div></div>
	<div class="bar"><div class="wrap">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( ol_site()['name'] ); ?></a>
		<nav class="nav" aria-label="Main">
			<?php foreach ( ol_site()['menu'] as $section => $links ) : ?>
			<details name="menu">
				<summary><?php echo esc_html( $section ); ?></summary>
				<ul>
				<?php foreach ( $links as $slug => $link ) : ?>
					<li><a href="<?php echo esc_url( home_url( "/$slug/" ) ); ?>"<?php echo $here && $here['slug'] === $slug ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $link[0] ); ?></a></li>
				<?php endforeach; ?>
				</ul>
			</details>
			<?php endforeach; ?>
			<a class="btn" href="<?php echo esc_url( home_url( '/free-quote/' ) ); ?>">Free quote</a>
		</nav>
	</div></div>
</header>
<main id="content">
<div class="head"><div class="wrap">
	<?php if ( ! is_front_page() ) : ?>
	<nav class="crumbs" aria-label="You are here">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
		<?php echo $here ? ' / ' . esc_html( $here['section'] ) : ''; ?>
	</nav>
	<?php endif; ?>
	<h1><?php echo esc_html( is_404() ? 'Page not found' : ( is_archive() ? wp_strip_all_tags( get_the_archive_title() ) : single_post_title( '', false ) ) ); ?></h1>
	<?php if ( is_singular() && has_excerpt() ) : ?>
	<p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
	<?php endif; ?>
</div>
<svg class="fence" aria-hidden="true">
	<defs>
		<pattern id="panel" width="200" height="110" patternUnits="userSpaceOnUse">
			<rect x="0" y="24" width="200" height="80" fill="#fff"/>
			<path d="M36 34v60M56 34v60M76 34v60M96 34v60M116 34v60M136 34v60M156 34v60M176 34v60" stroke="#c9d5d6" stroke-width="2"/>
			<path d="M16 30h184M16 98h184" stroke="#b4c3c4" stroke-width="2"/>
			<rect x="0" y="14" width="18" height="96" fill="#fff" stroke="#b4c3c4"/>
			<path d="M-3 14h24L9 3z" fill="#fff" stroke="#b4c3c4"/>
		</pattern>
		<pattern id="grass" width="160" height="110" patternUnits="userSpaceOnUse"><path d="M0 103q40-7 80 0t80 0V110H0z" fill="#2c6a3f"/></pattern>
	</defs>
	<rect width="100%" height="110" fill="url(#panel)"/>
	<rect width="100%" height="110" fill="url(#grass)"/>
</svg>
</div>
