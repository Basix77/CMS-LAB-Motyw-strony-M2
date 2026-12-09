<?php
/**
 * Title: Stopka – dolny pasek
 * Slug: propeller-it/stopka-dolna
 * Categories: footer
 * Inserter: no
 * Description: Prawa autorskie, link do polityki prywatności i oznaczenie treści i grafik z AI.
 *
 * @package propeller-it
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignfull"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">© 2026 Propeller IT · <a href="<?php echo esc_url( home_url( '/polityka-prywatnosci/' ) ); ?>"><?php esc_html_e( 'Polityka prywatności', 'propeller-it' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Stworzone z', 'propeller-it' ); ?> <a href="<?php echo esc_url( 'https://pl.wordpress.org' ); ?>" rel="nofollow">WordPress</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Treści tekstowe i logo zostały przygotowane przy użyciu AI (ChatGPT).', 'propeller-it' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
