<?php
/**
 * Plugin Name:       Hundegebiss-Zahnformel
 * Plugin URI:        https://hello-hund.de/zahnpflege-beim-hund/
 * Description:       Zeigt die typische Zahnformel des Hundes als zugänglichen Block oder Shortcode – lokal, werbefrei und ohne Tracking.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Hello Hund Redaktion
 * Author URI:        https://hello-hund.de/partner/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       hundegebiss-zahnformel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HH_HDZ_VERSION', '1.0.0' );
define( 'HH_HDZ_SOURCE_URL', 'https://hello-hund.de/zahnpflege-beim-hund/?utm_source=wordpress_plugin&utm_medium=plugin&utm_campaign=hundegebiss_zahnformel' );

/**
 * Converts a shortcode or block value to a strict boolean.
 *
 * @param mixed $value Value supplied by WordPress.
 * @return bool
 */
function hh_hdz_is_truthy( $value ) {
	if ( is_bool( $value ) ) {
		return $value;
	}

	return in_array( strtolower( trim( (string) $value ) ), array( '1', 'ja', 'yes', 'true' ), true );
}

/**
 * Renders the local dental formula card.
 *
 * The optional source link is off by default. Enabling it is an explicit
 * publisher decision; the card never calls an external server on its own.
 *
 * @param array<string,mixed> $attributes Block or shortcode attributes.
 * @return string
 */
function hh_hdz_render_card( $attributes = array() ) {
	$show_source_link = hh_hdz_is_truthy( $attributes['showSourceLink'] ?? false );

	wp_enqueue_style( 'hh-hdz-frontend' );

	$source_note = esc_html__( 'Quellenstand: Juli 2026. Die Darstellung ersetzt keine tierärztliche Untersuchung.', 'hundegebiss-zahnformel' );
	if ( $show_source_link ) {
		$source_note = sprintf(
			/* translators: %s is the URL to the source and medical context page. */
			'<a href="%1$s" target="_blank" rel="noopener">%2$s</a> · %3$s',
			esc_url( HH_HDZ_SOURCE_URL ),
			esc_html__( 'Quellen und Einordnung bei Hello Hund', 'hundegebiss-zahnformel' ),
			esc_html__( 'Kein Tracking und keine Werbung.', 'hundegebiss-zahnformel' )
		);
	}

	ob_start();
	?>
	<section class="hh-hdz" lang="de" data-hh-hdz-version="1.0.0" aria-label="<?php echo esc_attr__( 'Typisches vollständiges Hundegebiss in Zahlen', 'hundegebiss-zahnformel' ); ?>">
		<header class="hh-hdz__header">
			<p class="hh-hdz__eyebrow"><?php echo esc_html__( 'Zahnformel kompakt', 'hundegebiss-zahnformel' ); ?></p>
			<h2><?php echo esc_html__( 'Hundegebiss in Zahlen', 'hundegebiss-zahnformel' ); ?></h2>
			<p><?php echo esc_html__( 'Die typische vollständige Zahnformel eines Hundes – übersichtlich für Ratgeber, Vereinsseiten und Unterrichtsmaterial.', 'hundegebiss-zahnformel' ); ?></p>
		</header>

		<div class="hh-hdz__totals" aria-label="<?php echo esc_attr__( 'Zahnzahl bei erwachsenen Hunden und Welpen', 'hundegebiss-zahnformel' ); ?>">
			<div class="hh-hdz__total">
				<span><?php echo esc_html__( 'Bleibendes Gebiss', 'hundegebiss-zahnformel' ); ?></span>
				<strong>42 <?php echo esc_html__( 'Zähne', 'hundegebiss-zahnformel' ); ?></strong>
				<p>20 <?php echo esc_html__( 'im Oberkiefer', 'hundegebiss-zahnformel' ); ?> · 22 <?php echo esc_html__( 'im Unterkiefer', 'hundegebiss-zahnformel' ); ?></p>
			</div>
			<div class="hh-hdz__total hh-hdz__total--milk">
				<span><?php echo esc_html__( 'Milchgebiss', 'hundegebiss-zahnformel' ); ?></span>
				<strong>28 <?php echo esc_html__( 'Zähne', 'hundegebiss-zahnformel' ); ?></strong>
				<p>14 <?php echo esc_html__( 'im Oberkiefer', 'hundegebiss-zahnformel' ); ?> · 14 <?php echo esc_html__( 'im Unterkiefer', 'hundegebiss-zahnformel' ); ?></p>
			</div>
		</div>

		<div class="hh-hdz__formula">
			<h3><?php echo esc_html__( 'So verteilen sich die 42 bleibenden Zähne', 'hundegebiss-zahnformel' ); ?></h3>
			<dl class="hh-hdz__grid">
				<div><dt>12</dt><dd><?php echo esc_html__( 'Schneidezähne', 'hundegebiss-zahnformel' ); ?></dd></div>
				<div><dt>4</dt><dd><?php echo esc_html__( 'Fangzähne', 'hundegebiss-zahnformel' ); ?></dd></div>
				<div><dt>16</dt><dd><?php echo esc_html__( 'Prämolaren', 'hundegebiss-zahnformel' ); ?></dd></div>
				<div><dt>10</dt><dd><?php echo esc_html__( 'Molaren', 'hundegebiss-zahnformel' ); ?></dd></div>
			</dl>
		</div>

		<div class="hh-hdz__detail">
			<strong><?php echo esc_html__( 'Das Reißzahnpaar', 'hundegebiss-zahnformel' ); ?></strong>
			<p><?php echo esc_html__( 'Der vierte Prämolar im Oberkiefer arbeitet mit dem ersten Molar im Unterkiefer zusammen.', 'hundegebiss-zahnformel' ); ?></p>
		</div>

		<p class="hh-hdz__boundary"><?php echo esc_html__( 'Die Zahlen beschreiben das typische vollständige Gebiss. Fehlende, nicht durchgebrochene, doppelte oder beschädigte Zähne gehören tierärztlich beurteilt.', 'hundegebiss-zahnformel' ); ?></p>
		<footer class="hh-hdz__footer"><?php echo wp_kses_post( $source_note ); ?></footer>
	</section>
	<?php

	return trim( (string) ob_get_clean() );
}

/**
 * Shortcode adapter for [hello_hund_hundegebiss].
 *
 * @param array<string,mixed> $attributes Shortcode attributes.
 * @return string
 */
function hh_hdz_shortcode( $attributes = array() ) {
	$attributes = shortcode_atts(
		array(
			'quellenlink' => 'nein',
		),
		(array) $attributes,
		'hello_hund_hundegebiss'
	);

	return hh_hdz_render_card(
		array(
			'showSourceLink' => hh_hdz_is_truthy( $attributes['quellenlink'] ),
		)
	);
}

/**
 * Registers the block, stylesheet and shortcode.
 *
 * @return void
 */
function hh_hdz_register() {
	wp_register_style(
		'hh-hdz-frontend',
		plugins_url( 'assets/frontend.css', __FILE__ ),
		array(),
		HH_HDZ_VERSION
	);

	wp_register_script(
		'hh-hdz-editor',
		plugins_url( 'assets/editor.js', __FILE__ ),
		array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n', 'wp-server-side-render' ),
		HH_HDZ_VERSION,
		true
	);

	register_block_type(
		__DIR__,
		array(
			'render_callback' => 'hh_hdz_render_card',
		)
	);

	add_shortcode( 'hello_hund_hundegebiss', 'hh_hdz_shortcode' );
}
add_action( 'init', 'hh_hdz_register' );
