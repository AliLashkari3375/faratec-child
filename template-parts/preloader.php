<?php
/**
 * Preloader markup: 2 × 9 curtain tiles + animated SVG logo.
 *
 * TO USE YOUR REAL LOGO: replace the <path> elements inside the <svg> below with your own
 * stroke-able paths (keep the pathLength="1" attribute on every path, and set the viewBox to match).
 *
 * Copyright (c) 2026 Ali Lashkari. All Rights Reserved. See LICENSE.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="fc-preloader" aria-hidden="true">
	<div class="fc-tiles">
		<?php for ( $i = 0; $i < 18; $i++ ) : ?>
			<span class="fc-tile fc-tile--<?php echo $i < 9 ? 'top' : 'bottom'; ?>"></span>
		<?php endfor; ?>
	</div>
	<svg class="fc-logo" viewBox="-6 -6 280 52" role="img" focusable="false">
		<g class="fc-logo__paths" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
			<path pathLength="1" d="M0 40V0H24M0 20H18"/>
			<path pathLength="1" transform="translate(40 0)" d="M0 40L14 0L28 40M5 26H23"/>
			<path pathLength="1" transform="translate(80 0)" d="M0 40V0H16Q28 0 28 10Q28 20 16 20H0M14 20L28 40"/>
			<path pathLength="1" transform="translate(120 0)" d="M0 40L14 0L28 40M5 26H23"/>
			<path pathLength="1" transform="translate(160 0)" d="M0 0H28M14 0V40"/>
			<path pathLength="1" transform="translate(200 0)" d="M28 0H0V40H28M0 20H20"/>
			<path pathLength="1" transform="translate(240 0)" d="M28 6Q22 0 14 0Q0 0 0 20Q0 40 14 40Q22 40 28 34"/>
		</g>
	</svg>
</div>
