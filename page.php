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

<!-- <link rel="stylesheet" id="" href="<?php #echo get_template_directory_uri(); ?>/assets/css/admin-dashboard.css" media="all"> -->

<!-- PAGE CONTENT -->

	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

		<?php if(!is_front_page()) : ?>

			<?php if($PADDED_CONTENT) : ?>
				<div data-theme="default" class="section section-content section-full-width" >
				<?php #else: ?>
				<!-- <div data-theme="default" class="section section-content header-trigger" > -->
			<?php endif; ?>
		<?php endif; ?>
				

			<?php the_content(); ?>

			

		<?php if($PADDED_CONTENT) : ?>
			</div>
		<?php endif; ?>
		
	<?php endwhile; endif; ?>


	<?php get_footer(); ?>

