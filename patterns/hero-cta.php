<?php
/**
 * Title: Hero z CTA
 * Slug: propeller-it/hero-cta
 * Categories: banner, call-to-action
 * Keywords: hero, baner, cta
 * Description: Baner otwierający stronę: hasło firmy (H1), krótki opis i dwa przyciski CTA.
 *
 * @package propeller-it
 */
?>
<!-- wp:cover {"overlayColor":"accent-5","isUserOverlayColor":true,"minHeight":302,"minHeightUnit":"px","isDark":false,"layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light" style="min-height:302px"><span aria-hidden="true" class="wp-block-cover__background has-accent-5-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Rozpędzamy Twój biznes.', 'propeller-it' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Automatyzujemy powtarzalne zadania i pomagamy firmom pracować mądrzej dzięki sztucznej inteligencji.', 'propeller-it' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>"><?php esc_html_e( 'Umów bezpłatną konsultację', 'propeller-it' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/oferta/' ) ); ?>"><?php esc_html_e( 'Poznaj ofertę', 'propeller-it' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
