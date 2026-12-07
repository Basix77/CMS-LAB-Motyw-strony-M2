<?php
/**
 * Title: Treść strony 404
 * Slug: propeller-it/strona-404
 * Categories: text
 * Inserter: no
 * Description: Komunikat o błędzie 404, wyszukiwarka i przycisk powrotu na stronę główną.
 *
 * @package propeller-it
 */
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Nie znaleźliśmy tej strony (błąd 404)', 'propeller-it' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Ta strona nie istnieje albo zmieniła adres. Wyszukaj to, czego potrzebujesz, albo wróć na stronę główną.', 'propeller-it' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Szukaj na stronie', 'propeller-it' ); ?>","showLabel":true,"buttonText":"<?php echo esc_attr__( 'Szukaj', 'propeller-it' ); ?>"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Wróć na stronę główną', 'propeller-it' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
