<?php
defined( 'ABSPATH' ) || exit;
$site = ol_site();
$here = ol_here();
$q    = ol_quote();
$type = $q['values']['type'] ?? ( $here['type'] ?? '' );
?>
<section class="quote" id="quote" aria-labelledby="quote-title"><div class="wrap">
	<h2 id="quote-title">Ask for a free quote</h2>
	<?php if ( isset( $_GET['sent'] ) ) : ?>
		<p class="msg ok" role="status">Thank you. Your request has been sent.</p>
	<?php elseif ( $q['failed'] ) : ?>
		<p class="msg bad" role="alert">Your request could not be sent. Your text is still below. Please call <a href="tel:<?php echo esc_attr( $site['phones'][0]['tel'] ); ?>"><?php echo esc_html( $site['phones'][0]['text'] ); ?></a>.</p>
	<?php elseif ( $q['errors'] ) : ?>
		<p class="msg bad" role="alert">Not sent yet. Please check the marked fields.</p>
	<?php endif; ?>
	<form method="post" action="#quote">
		<?php
		ol_field( 'name', 'Your name (required)', 'text', 'name', true );
		ol_field( 'email', 'Your email (required)', 'email', 'email', true );
		ol_field( 'phone', 'Your phone', 'tel', 'tel' );
		?>
		<div>
			<label for="ol_type">What do you need? (required)</label>
			<select id="ol_type" name="ol_type" required>
				<option value="">Please choose</option>
				<?php foreach ( $site['types'] as $t ) : ?>
				<option<?php selected( $type, $t ); ?>><?php echo esc_html( $t ); ?></option>
				<?php endforeach; ?>
			</select>
			<?php if ( isset( $q['errors']['type'] ) ) : ?>
			<p class="err"><?php echo esc_html( $q['errors']['type'] ); ?></p>
			<?php endif; ?>
		</div>
		<div class="full"><label for="ol_message">Your message</label><textarea id="ol_message" name="ol_message" rows="5"><?php echo esc_textarea( $q['values']['message'] ?? '' ); ?></textarea></div>
		<div class="trap" aria-hidden="true"><label for="ol_website">Website</label><input id="ol_website" name="ol_website" tabindex="-1" autocomplete="off"></div>
		<div class="full"><button class="btn" name="ol_quote" value="1">Send request</button></div>
	</form>
</div></section>
</main>
<footer><div class="wrap">
	<p><strong><?php echo esc_html( $site['name'] ); ?></strong><br><?php echo esc_html( $site['address'] ); ?><br>
	<a href="https://www.google.com/maps/dir/?api=1&amp;destination=<?php echo rawurlencode( $site['address'] ); ?>">Get directions</a></p>
	<p><?php ol_phone_links(); ?></p>
	<p>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . $site['name'] ); ?></p>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
