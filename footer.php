<?php 
	$DATA_THEME = get_field('data-theme') ? get_field('data-theme') : 'default';
?>
<div class="section scroll-trigger scroll-trigger--footer section-footer" data-theme="dark" id="contact">
	
	<div class="section-footer--row section-footer--row_social">
		<!-- FOLLOW US -->
		<?php
			wp_nav_menu( array(
				'theme_location' => 'follow-us',
				'container' => '',
				'menu_class' => 'nav-list foot-navlist foot-navlist--social list-none',
			) );
		?>
		<!-- FOLLOW US -->
	</div>

	<div class="section-footer--row">
		<!-- LOGO -->
		<div class="svg-container logo" id="logoID" style="--aspect-ratio:1373/603;">
			<!-- LOGO SVG -->
			<?php get_template_part( 'template-parts/logo_footer', 'top' ); ?>
			<!-- LOGO SVG -->
		</div>
	</div>

	<div class="section-footer--row section-footer--row_contact ">
		<div class="section-footer--col">
			<p class="plain label">Copyright</p>
			<?php 
				$CURR_YEAR = date('Y');
			?>
			<p class="plain copyright strong">©&nbsp;<?php echo strval($CURR_YEAR); ?>&nbsp;<?php echo get_bloginfo( 'name' ); ?></p>
		</div>
		
		<div class="section-footer--col">
			<p class="plain label"><?php _e('Fast travel', 'annav_theme'); ?></p>
			<p class="plain strong"><a href="#wrapper-id"><?php _e('Back to top', 'annav_theme'); ?></a></p>
		</div>

		<div class="section-footer--col">
			<?php
				$studio_label = get_field('studio_label', 'option'); 
				if($studio_label) :
			?>
			<p class="plain label"><?php echo $studio_label; ?></p>
			<?php endif; ?>
			<?php
				$studio_address = get_field('studio_address', 'option'); 
				if($studio_address) :
			?>
			<p class="plain strong"><?php echo $studio_address; ?></p>
			<?php endif; ?>
		</div>

		<div class="section-footer--col">
			<?php
				$studio_mail_label = get_field('studio_email_label', 'option'); 
				if($studio_mail_label) :
			?>
			<p class="plain label"><?php _e('Mail us', 'annav_theme'); ?></p>
			<?php endif; ?>
			<?php
				$studio_mail = get_field('studio_email', 'option'); 
				if($studio_mail) :
			?>
			<p class="plain strong"><a href="mailto:<?php echo $studio_mail; ?>" class="mailto-link strong"><?php echo $studio_mail; ?></a></p>
			<?php endif; ?>
		</div>
		
	</div>
</div>


</div> <!-- END WRAPPER -->

	<?php wp_footer(); ?>
</body>
</html>