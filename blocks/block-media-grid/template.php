<?php
/**
 * Block Name: BLOCK-media-grid
 *
 * Grid of media mentions. Each item: 4:3 thumbnail, article title, outlet.
 * Clicking a thumbnail expands the item (media-grid.js, GSAP Flip): the image
 * grows to its natural ratio, other items hide, detail links appear.
 * Without JS the thumbnail is a plain link to the article.
 *
 * @param array $block The block settings and attributes.
 */

$CLS_W   = 'section section-media-grid media-grid';
$classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;

// $block_id = '';
// if ( ! empty( $block['anchor'] ) ) :
//     $block_id = esc_attr( $block['anchor'] );
// endif;
if ( ! empty( $block['anchor'] ) ) {
    $block_id = esc_attr( $block['anchor'] );
} else {
    $block_id = $block['id'];
}

// Unique prefix for aria-controls ids – several grids may sit on one page.
$uid = 'media-' . substr( md5( $block['id'] ?? uniqid() ), 0, 6 );

$ITEMS = get_field( 'media_items' );

// Rendered image width per state, so the browser picks a fitting srcset candidate.
// Keep in sync with _10-media-grid.scss (4 cols / 10 of 12 cols in landscape).
$sizes_grid = '(orientation: landscape) and (min-width: 40.1rem) 25vw, 50vw';
$sizes_full = '(orientation: landscape) and (min-width: 40.1rem) 84vw, 100vw';

$label_read  = annav_str( 'Přečíst článek' );
$label_close = annav_str( 'Všechna média' );
?>

<div data-theme="default"
	<?php
	echo wp_kses_data(
		get_block_wrapper_attributes(
			array(
				'id'    => $block_id,
				'class' => esc_attr( $classes ),
			)
		)
	);
	?>
	data-media-grid
>
	<?php if ( empty( $ITEMS ) ) : ?>
		<?php if ( ! empty( $is_preview ) ) : ?>
			<p class="plain muted"><?php echo esc_html( 'Media Grid – add articles in the block settings.' ); ?></p>
		<?php endif; ?>
	<?php else : ?>
		<ul class="media-grid--list" role="list">
			<?php
			foreach ( $ITEMS as $i => $row ) :
				$image_ID = (int) ( $row['mi_image'] ?? 0 );
				$title    = $row['mi_title'] ?? '';
				$outlet   = $row['mi_outlet'] ?? '';
				$link     = $row['mi_link'] ?? null;

				if ( ! $image_ID && ! $title ) {
					continue;
				}

				$url       = ( is_array( $link ) && ! empty( $link['url'] ) ) ? $link['url'] : '';
				$target    = ( is_array( $link ) && ! empty( $link['target'] ) ) ? $link['target'] : '';
				$read_text = ( is_array( $link ) && ! empty( $link['title'] ) ) ? $link['title'] : $label_read;
				$link_attr = $target ? ' target="' . esc_attr( $target ) . '" rel="noopener"' : '';

				// Natural ratio (w / h) for the expanded state; thumbnails are 4:3.
				$ratio = 4 / 3;
				$meta  = $image_ID ? wp_get_attachment_metadata( $image_ID ) : null;
				if ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
					$ratio = $meta['width'] / $meta['height'];
				}

				$item_id   = $uid . '-' . $i;
				$detail_id = $item_id . '-detail';
				$trigger   = $url ? 'a' : 'button';
				?>
				<li class="media-grid--item scroll-trigger" data-flip-id="<?php echo esc_attr( $item_id ); ?>" style="--ar: <?php echo esc_attr( round( $ratio, 4 ) ); ?>">
					<<?php echo $trigger; ?>
						class="media-grid--trigger"
						<?php if ( $url ) : ?>
							href="<?php echo esc_url( $url ); ?>"<?php echo $link_attr; ?>
						<?php else : ?>
							type="button"
						<?php endif; ?>
						aria-expanded="false"
						aria-controls="<?php echo esc_attr( $detail_id ); ?>"
						aria-label="<?php echo esc_attr( trim( $title . ( $outlet ? ' – ' . $outlet : '' ) ) ); ?>"
					>
						<span class="media-grid--img">
							<?php
							if ( $image_ID ) :
								echo wp_get_attachment_image(
									$image_ID,
									'large',
									false,
									array(
										'class'           => 'media-grid--img_el',
										'sizes'           => $sizes_grid,
										'data-sizes-full' => $sizes_full,
										'alt'             => '',
									)
								);
							endif;
							?>
						</span>
					</<?php echo $trigger; ?>>

					<div class="media-grid--caption">
						<?php if ( $title ) : ?>
							<p class="plain media-grid--title"><?php echo esc_html( $title ); ?></p>
						<?php endif; ?>
						<?php if ( $outlet ) : ?>
							<p class="plain muted media-grid--outlet"><?php echo esc_html( $outlet ); ?></p>
						<?php endif; ?>
					</div>

					<div class="media-grid--detail" id="<?php echo esc_attr( $detail_id ); ?>" hidden>
						<?php if ( $url ) : ?>
							<a class="plain media-grid--read" href="<?php echo esc_url( $url ); ?>"<?php echo $link_attr; ?>><?php echo esc_html( $read_text ); ?></a>
						<?php endif; ?>
						<button type="button" class="plain media-grid--close"><?php echo esc_html( $label_close ); ?></button>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
