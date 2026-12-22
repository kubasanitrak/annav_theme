<?php
/**
 * Displays top navigation
 *
 * @package WordPress
 * @subpackage annav_theme
 * @since 1.0
 * * @version 1.0
 */

?>



<div class="section-nav">
	<div class="header-col header-col--info">
		<p class="plain label"><?php echo get_bloginfo( 'name' ); ?></p>
		<?php
			$studio_info = get_field('studio_info', 'option'); 
			if($studio_info) :
		?>
		<p class="plain strong"><?php echo $studio_info; ?></p>
		<?php else : ?>
		<p class="plain strong"><?php echo get_bloginfo( 'description' ); ?></p>
		<?php endif; ?>
		<a class="abs-link" href="<?php echo get_site_url(); ?>"></a>
	</div>
	<div class="header-col header-col--menu">
		<p class="plain label"><?php _e('Navigation', 'annav_theme'); ?></p>
		<?php
			wp_nav_menu( array(
				'theme_location' => 'main-menu',
				'container' => '',
				'menu_class' => 'main-nav-list nav-list list-none',
			 ) );
		?>
	</div>
	<div class="header-col header-col--lang">
		<p class="plain label"><?php _e('Language', 'annav_theme'); ?></p>

		<?php 
			if ( function_exists( 'pll_the_languages' ) ) :
				pll_the_languages(
					array (
					// 'show_flags'             => false,
					// 'show_labels'            => 'names',
						'show_wrapper'            => true,
						'wrapper_classes' => ['nav-list', 'list-none', 'nav-list--lang'],
					)
				);
			endif;
		?>

	</div>
</div>