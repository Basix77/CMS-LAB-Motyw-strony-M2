<?php
/**
 * page-o-nas.php – szablon tylko dla strony o slugu "o-nas" (ćwiczenie L05 G2).
 * Hierarchia: page-o-nas.php (potomek) -> page.php (rodzic) -> index.php.
 * Twenty Twenty-One otwiera <main> w header.php, więc tu jest tylko <article>.
 *
 * @package propeller-it-child
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'pit-o-nas' ); ?>>
		<header class="entry-header alignwide">
			<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
		</header>
		<div class="entry-content">
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
