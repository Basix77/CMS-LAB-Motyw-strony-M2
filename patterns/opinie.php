<?php
/**
 * Title: Opinie klientów
 * Slug: propeller-it/opinie
 * Categories: testimonials
 * Keywords: opinie, referencje
 * Description: Nagłówek „Co mówią o nas klienci?” i cytat z opinią (przykładową).
 *
 * @package propeller-it
 */
?>
<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Co mówią o nas klienci?', 'propeller-it' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php esc_html_e( '„Dzięki automatyzacji codziennych zadań oszczędzamy dużo czasu i możemy skupić się na rozwoju firmy.”', 'propeller-it' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Jan Kowalski (opinia przykładowa)', 'propeller-it' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group -->
