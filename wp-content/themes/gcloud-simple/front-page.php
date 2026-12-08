<?php
/**
 * Simple landing page shown on the site's home page.
 */
get_header();
?>
<main>
	<section class="hero">
		<div class="wrap">
			<h1><?php bloginfo( 'name' ); ?></h1>
			<p><?php echo esc_html( get_bloginfo( 'description' ) ?: 'A simple WordPress site, ready to deploy on Google Cloud.' ); ?></p>
			<a class="button" href="<?php echo esc_url( admin_url() ); ?>">Go to dashboard</a>
		</div>
	</section>

	<section class="wrap features">
		<div class="card">
			<h2>WordPress core</h2>
			<p>Latest WordPress, configured entirely through environment variables.</p>
		</div>
		<div class="card">
			<h2>Docker ready</h2>
			<p>Run locally with <code>docker compose up</code>, deploy the same image to Cloud Run.</p>
		</div>
		<div class="card">
			<h2>Cloud SQL</h2>
			<p>Point <code>WORDPRESS_DB_HOST</code> at a Cloud SQL instance and you're live.</p>
		</div>
	</section>

	<?php
	// Content of the page set as "Homepage" in Settings → Reading, if any.
	while ( have_posts() ) :
		the_post();
		if ( get_the_content() ) :
			?>
			<section class="wrap">
				<article class="content"><?php the_content(); ?></article>
			</section>
			<?php
		endif;
	endwhile;
	?>
</main>
<?php
get_footer();
