<?php
/**
 * Template Name: PAGE
 *
 * If the user has selected a static page for their homepage, this is what will
 * appear.
 * Learn more: https://codex.wordpress.org/Template_Hierarchy
 *
 * @package WordPress
 * @subpackage annav_theme
 * @since 1.0
 * * @version 1.0
 */

get_header(); 

$PADDED_CONTENT = get_field('padded_content');

?>



<!-- PAGE CONTENT -->

	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

		<?php if(!is_front_page()) : ?>

			<?php if($PADDED_CONTENT) : ?>
				<!-- <div data-theme="default" class="section pad-T pad-B-3 section-nowrapper" > -->
				<?php else: ?>
				<!-- <div data-theme="default" class="section section-content header-trigger" > -->
			<?php endif; ?>
		<?php endif; ?>
				

			<?php the_content(); ?>

			<div data-theme="default" class="section section-project-list section-padded scroll-trigger scroll-trigger--paralax">
				<div class="nabidka-tabs">
					<input type="radio" name="nabidka" class="nabidka-tabs--radio nabidka-tabs--radio_1" id="drinks" checked>
					<input type="radio" name="nabidka" class="nabidka-tabs--radio nabidka-tabs--radio_2" id="dishes">
					<nav class="project-list--header">
						<label for="drinks" class="project-list--label nabidka-tabs--switch nabidka-tabs--switch_1">Projects</label>
						<label for="dishes" class="project-list--label nabidka-tabs--switch nabidka-tabs--switch_2">Archive</label>
						<div class="slider"></div>
					</nav>
					<div class="project-list--content nabidka-tabs--content nabidka-tabs--content_drinks">
						<h3 class="taC"><a href="#">Prague Playoffs 2021</a></h3>
						<h3 class="taC"><a href="#">First Republic-era villa</a></h3>
						<h3 class="taC"><a href="#">Interior of a House in Central America</a></h3>
						<h3 class="taC"><a href="#">Šárka Residence</a></h3>
						<h3 class="taC"><a href="#">Rich Beige Concrete Stone</a></h3>
					</div>
					<div class="project-list--content nabidka-tabs--content nabidka-tabs--content_dishes">
						<div class="archive-row" data-thumb="">
							<div class="archive-col archive-col--title">
								<h3 class="taL">Interior for private residential project</h3>
							</div>
							<div class="archive-col archive-col--location">
								<p class="minor muted">Location</p>
								<p class="plain">Prague, Czechia</p>
							</div>
							<div class="archive-col archive-col--year">
								<p class="minor muted">Year</p>
								<p class="plain">2024</p>
							</div>
							<div class="archive-col archive-col--typology">
								<p class="minor muted">Typology</p>
								<p class="plain">Private residence</p>
							</div>
						</div>
						<div class="archive-row" data-thumb="">
							<div class="archive-col archive-col--title">
								<h3 class="taL">First Republic-era villa</h3>
							</div>
							<div class="archive-col archive-col--location">
								<p class="minor muted">Location</p>
								<p class="plain">Prague, Czechia</p>
							</div>
							<div class="archive-col archive-col--year">
								<p class="minor muted">Year</p>
								<p class="plain">2024</p>
							</div>
							<div class="archive-col archive-col--typology">
								<p class="minor muted">Typology</p>
								<p class="plain">Private residence</p>
							</div>
						</div>
						<div class="archive-row" data-thumb="">
							<div class="archive-col archive-col--title">
								<h3 class="taL">Interior for private residential project</h3>
							</div>
							<div class="archive-col archive-col--location">
								<p class="minor muted">Location</p>
								<p class="plain">Prague, Czechia</p>
							</div>
							<div class="archive-col archive-col--year">
								<p class="minor muted">Year</p>
								<p class="plain">2024</p>
							</div>
							<div class="archive-col archive-col--typology">
								<p class="minor muted">Typology</p>
								<p class="plain">Private residence</p>
							</div>
						</div>

						<div class="archive-row" data-thumb="">
							<div class="archive-col archive-col--title">
								<h3 class="taL">Public residential project</h3>
							</div>
							<div class="archive-col archive-col--location">
								<p class="minor muted">Location</p>
								<p class="plain">Prague, Czechia</p>
							</div>
							<div class="archive-col archive-col--year">
								<p class="minor muted">Year</p>
								<p class="plain">2024</p>
							</div>
							<div class="archive-col archive-col--typology">
								<p class="minor muted">Typology</p>
								<p class="plain">Private residence</p>
							</div>
						</div>
						<div class="archive-row" data-thumb="">
							<div class="archive-col archive-col--title">
								<h3 class="taL">1ST Republic era Villa Interior</h3>
							</div>
							<div class="archive-col archive-col--location">
								<p class="minor muted">Location</p>
								<p class="plain">Prague, Czechia</p>
							</div>
							<div class="archive-col archive-col--year">
								<p class="minor muted">Year</p>
								<p class="plain">2025</p>
							</div>
							<div class="archive-col archive-col--typology">
								<p class="minor muted">Typology</p>
								<p class="plain">Private residence</p>
							</div>
						</div>
					</div>
				</div>
			</div>				

		<?php #if($PADDED_CONTENT) : ?>
			<!-- </div> -->
		<?php #endif; ?>
		
	<?php endwhile; endif; ?>


	<?php get_footer(); ?>

