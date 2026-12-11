<?php
/**
 * Propeller IT Child – motyw potomny Twenty Twenty-One (ćwiczenie L05 G1).
 * Prefiks funkcji: propeller_it_child_.
 *
 * @package propeller-it-child
 */

/**
 * Akcja: ładuje arkusz potomka po arkuszu rodzica.
 * Zależność 'twenty-twenty-one-style' = uchwyt arkusza rodzica, więc nasz CSS
 * wczytuje się później i może nadpisać style rodzica.
 */
function propeller_it_child_enqueue_styles() {
	wp_enqueue_style(
		'propeller-it-child-style',
		get_stylesheet_uri(),
		array( 'twenty-twenty-one-style' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'propeller_it_child_enqueue_styles' );
