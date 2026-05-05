<?php
/**
 * Title: Introducing Jesus
 * Slug: the-potters-house-reading/introducing-jesus
 * Categories: tphr-sections
 * Viewport Width: 1280
 * Inserter: true
 */

$base = get_template_directory_uri() . '/assets/images/';

// Generate per-letter spans for "INTRODUCING"
$intro_letters = '';
foreach ( str_split( 'INTRODUCING' ) as $i => $char ) {
	$delay         = $i * 55;
	$intro_letters .= '<span class="ij-letter" style="--letter-delay:' . $delay . 'ms" aria-hidden="true">' . esc_html( $char ) . '</span>';
}

// Generate per-letter spans for "JESUS" (starts after INTRODUCING finishes + gap)
$jesus_letters = '';
$offset        = 11 * 55 + 100; // 11 letters × 55ms + 100ms gap
foreach ( str_split( 'JESUS' ) as $i => $char ) {
	$delay         = $offset + $i * 70;
	$jesus_letters .= '<span class="ij-letter" style="--letter-delay:' . $delay . 'ms" aria-hidden="true">' . esc_html( $char ) . '</span>';
}
?>
<!-- wp:html -->
<section class="introducing-jesus-section" aria-label="Introducing Jesus">

	<div class="ij-progress-bar" aria-hidden="true"></div>

	<img
		class="ij-citystreak"
		src="<?php echo esc_url( $base . 'phcr-hero-citystreak.webp' ); ?>"
		alt=""
		aria-hidden="true"
	/>

	<div class="ij-photo-left">
		<img
			src="<?php echo esc_url( $base . 'phcr-hero-img-1.webp' ); ?>"
			alt="Sharing the gospel on the streets of Reading"
		/>
	</div>

	<div class="ij-content">

		<h2 class="ij-introducing" aria-label="Introducing">
			<?php echo $intro_letters; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</h2>

		<img
			class="ij-arrow ij-arrow-1"
			src="<?php echo esc_url( $base . 'phcr-hero-arrow-1.svg' ); ?>"
			alt=""
			aria-hidden="true"
		/>

		<h2 class="ij-jesus" aria-label="Jesus">
			<?php echo $jesus_letters; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</h2>

		<p class="ij-tagline">Preaching Christ &nbsp;&#124;&nbsp; Making Disciples &nbsp;&#124;&nbsp; Advancing the Kingdom</p>

		<div class="ij-buttons">
			<a href="/contact-us" class="ij-btn-primary">&#123;&nbsp;Plan Your Visit&nbsp;&#125;</a>
			<a href="/about" class="ij-btn-secondary">&#123;&nbsp;New Christian&nbsp;&#125;</a>
		</div>

	</div>

	<img
		class="ij-arrow ij-arrow-2"
		src="<?php echo esc_url( $base . 'phcr-hero-arrow-2.svg' ); ?>"
		alt=""
		aria-hidden="true"
	/>

	<div class="ij-photo-right">
		<img
			src="<?php echo esc_url( $base . 'phcr-hero-img-2.webp' ); ?>"
			alt="Church congregation in worship"
		/>
	</div>

</section>
<!-- /wp:html -->
