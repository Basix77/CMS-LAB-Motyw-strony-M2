<?php
/**
 * Funkcje motywu Propeller IT.
 *
 * Wszystkie funkcje mają prefiks propeller_it_, żeby nie zderzyć się
 * z funkcjami WordPressa ani wtyczek o tej samej nazwie.
 *
 * @package propeller-it
 */

/**
 * Akcja after_setup_theme: ładuje tłumaczenia motywu (domena propeller-it).
 */
function propeller_it_setup() {
	load_theme_textdomain( 'propeller-it', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'propeller_it_setup' );

/**
 * Akcja init: rejestruje dwa własne style bloków (widoczne w panelu „Style” edytora).
 */
function propeller_it_register_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'         => 'propeller-it-cien',
			'label'        => __( 'Z cieniem', 'propeller-it' ),
			'inline_style' => '.wp-block-button.is-style-propeller-it-cien .wp-block-button__link { box-shadow: 0 6px 16px color-mix(in srgb, var(--wp--preset--color--contrast) 25%, transparent); }',
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'         => 'propeller-it-karta',
			'label'        => __( 'Karta', 'propeller-it' ),
			'inline_style' => '.wp-block-group.is-style-propeller-it-karta { background-color: var(--wp--preset--color--base); color: var(--wp--preset--color--contrast); border: 1px solid var(--wp--preset--color--accent-6); border-radius: 28px; padding: var(--wp--preset--spacing--40); box-shadow: 0 6px 18px rgba(17, 17, 17, 0.08); }',
		)
	);
}
add_action( 'init', 'propeller_it_register_block_styles' );

/**
 * Filtr the_content: pod treścią pojedynczego wpisu dopisuje zachętę do kontaktu.
 *
 * @param string $content Treść wpisu.
 * @return string Treść z dopiskiem (filtr ZAWSZE zwraca wartość).
 */
function propeller_it_dopisek_pod_wpisem( $content ) {
	if ( is_singular( 'post' ) && is_main_query() ) {
		$content .= sprintf(
			'<p class="propeller-it-dopisek">%1$s <a href="%2$s">%3$s</a></p>',
			esc_html__( 'Masz pytania o automatyzację?', 'propeller-it' ),
			esc_url( home_url( '/kontakt/' ) ),
			esc_html__( 'Napisz do nas.', 'propeller-it' )
		);
	}
	return $content;
}
add_filter( 'the_content', 'propeller_it_dopisek_pod_wpisem' );

/**
 * Filtr: krótsze zajawki (25 słów zamiast domyślnych 55). Filtr zawsze zwraca wartość.
 * Działa wszędzie, gdzie WordPress sam tworzy zajawkę przez get_the_excerpt(),
 * np. w kanale RSS (/feed/) i w motywach klasycznych.
 * Uwaga: blok Zajawka (core/post-excerpt) w szablonach motywu blokowego
 * na czas renderowania nadpisuje ten filtr i używa własnego atrybutu
 * excerptLength – dlatego w index/archive/search.html ustawiamy go na 25.
 *
 * @param int $length Domyślna długość zajawki w słowach.
 * @return int
 */
function propeller_it_dlugosc_zajawki( $length ) {
	return 25;
}
add_filter( 'excerpt_length', 'propeller_it_dlugosc_zajawki', 20 );
