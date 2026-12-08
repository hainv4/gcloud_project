<?php
/**
 * Fallback template for posts, archives and pages.
 */
get_header();
?>
<main class="wrap">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'content' ); ?>>
				<?php if ( is_singular() ) : ?>
					<h1><?php the_title(); ?></h1>
					<?php the_content(); ?>
				<?php else : ?>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				<?php endif; ?>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<article class="content"><h1>Nothing found</h1><p>Try the <a href="<?php echo esc_url( home_url( '/' ) ); ?>">home page</a>.</p></article>
	<?php endif; ?>
</main>
<?php
get_footer();
