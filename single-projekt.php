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

			<div data-theme="default" class="section section-projdet ">
				<div class="project-detail--header">
					<h1 class="project-detail--title"><?php the_title(); ?></h1>
				</div>

				<?php 
					$PROJ_ID = get_the_ID();
					$PROJ_META_LOCATION = get_field('proj_location', $PROJ_ID);
					$PROJ_META_YEAR = get_field('proj_year', $PROJ_ID);
					$PROJ_META_TYPOLOGY = get_field('proj_typology', $PROJ_ID);
					$PROJ_META_SCOPE = get_field('proj_scope', $PROJ_ID);
					
					if(get_field('show_projekt_meta', $PROJ_ID)) :
				?>
					
				
					<div class="project-detail--caption">
						<div class="project-detail--caption_col">
							<?php if($PROJ_META_LOCATION) : ?>
								<!-- <p class="project-detail--caption_label muted"><?php #echo getAcfLabelByName('proj_location', $PROJ_ID); ?></p> -->
								<p class="project-detail--caption_label muted"><?php _e('Location', 'annav_theme'); ?></p>
								<p class="project-detail--caption_txt"><?php echo $PROJ_META_LOCATION; ?></p>
							<?php endif; ?>
						</div>
						<div class="project-detail--caption_col">
							<?php if($PROJ_META_YEAR) : ?>
								<!-- <p class="project-detail--caption_label muted"><?php #echo getAcfLabelByName('proj_year', $PROJ_ID); ?></p> -->
								<p class="project-detail--caption_label muted"><?php _e('Year', 'annav_theme'); ?></p>
								<p class="project-detail--caption_txt"><?php echo $PROJ_META_YEAR; ?></p>
							<?php endif; ?>
						</div>
						<div class="project-detail--caption_col">
							<?php if($PROJ_META_TYPOLOGY) : ?>
								<!-- <p class="project-detail--caption_label muted"><?php #echo getAcfLabelByName('proj_typology', $PROJ_ID); ?></p> -->
								<p class="project-detail--caption_label muted"><?php _e('Typology', 'annav_theme'); ?></p>
								<p class="project-detail--caption_txt"><?php echo $PROJ_META_TYPOLOGY; ?></p>
							<?php endif; ?>
						</div>
						<div class="project-detail--caption_col">
							<?php if($PROJ_META_SCOPE) : ?>
								<!-- <p class="project-detail--caption_label muted"><?php #echo getAcfLabelByName('proj_scope', $PROJ_ID); ?></p> -->
								<p class="project-detail--caption_label muted"><?php _e('Scope', 'annav_theme'); ?></p>
								<p class="project-detail--caption_txt"><?php echo $PROJ_META_SCOPE; ?></p>
							<?php endif; ?>
						</div>
					</div>

				<?php endif; ?>

			</div>

			<?php the_content(); ?>
		
	<?php endwhile; endif; ?>



	<?php get_footer(); ?>

