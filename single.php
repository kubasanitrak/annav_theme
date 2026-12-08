<?php
/**
 * Template Name: SINGLE POST
 *
 * Learn more: https://codex.wordpress.org/Template_Hierarchy
 *
 * @package WordPress
 * @subpackage annav_theme
 * @since 1.0
 * * @version 1.0
 */

get_header(); ?>

<style>
</style>

<!-- PAGE CONTENT -->

	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

			

			<?php the_content(); ?>
		
	<?php endwhile; endif; ?>



	<?php get_footer(); ?>

