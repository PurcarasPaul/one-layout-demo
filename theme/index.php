<?php
/** The one layout: home, services, galleries, guides, finished jobs, blog and "not found" all use this file. */
defined( 'ABSPATH' ) || exit;
get_header();
$menu = ol_site()['menu'];
$here = ol_here();
?>
<div class="wrap body">
<div class="<?php echo $here ? 'cols' : ''; ?>">
	<div>
	<?php
	if ( is_404() ) {
		echo '<p>This address does not exist. Please use the menu above or call us.</p>';
	} elseif ( is_singular() ) {
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	} else {
		while ( have_posts() ) {
			the_post();
			printf( '<h2><a href="%s">%s</a></h2>', esc_url( get_permalink() ), esc_html( get_the_title() ) );
			the_excerpt();
		}
		the_posts_pagination();
	}
	if ( is_front_page() ) {
		echo '<h2>What we build</h2><ul class="cards">';
		foreach ( $menu['Services'] as $slug => $link ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( "/$slug/" ) ), esc_html( $link[0] ) );
		}
		echo '</ul>';
	}
	?>
	</div>
	<?php if ( $here ) : ?>
	<aside class="side" aria-label="<?php echo esc_attr( $here['section'] ); ?>">
		<h2><?php echo esc_html( $here['section'] ); ?></h2>
		<ul>
		<?php foreach ( array_diff_key( $menu[ $here['section'] ], [ $here['slug'] => 1 ] ) as $slug => $link ) : ?>
			<li><a href="<?php echo esc_url( home_url( "/$slug/" ) ); ?>"><?php echo esc_html( $link[0] ); ?></a></li>
		<?php endforeach; ?>
		</ul>
	</aside>
	<?php endif; ?>
</div>
</div>
<?php
get_footer();
