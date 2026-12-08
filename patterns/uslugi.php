<?php
/**
 * Title: Usługi – trzy kolumny
 * Slug: propeller-it/uslugi
 * Categories: services, columns
 * Keywords: oferta, usługi
 * Description: Nagłówek „Nasza oferta” i trzy usługi Propeller IT w kolumnach.
 *
 * @package propeller-it
 */
?>
<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Nasza oferta', 'propeller-it' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Automatyzacja procesów', 'propeller-it' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Automatyzujemy powtarzalne zadania, aby oszczędzać czas i ograniczać ręczną pracę.', 'propeller-it' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Rozwiązania AI', 'propeller-it' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Wykorzystujemy sztuczną inteligencję do analizy dokumentów, danych i codziennych zadań.', 'propeller-it' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Integracje aplikacji', 'propeller-it' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Łączymy różne narzędzia, aby dane mogły przepływać między nimi automatycznie.', 'propeller-it' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
