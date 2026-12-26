<?php
/**
 * Block Name: BLOCK-custom-column
 *
 * This is the template that displays the featured news block.
 * @param   array $block The block settings and attributes.
 */

    $CLS_W = 'split-cols--item';

    $IS_IMG   = get_field( 'is_img' );
    $IS_VIDEO = ! $IS_IMG && get_field( 'is_video' );

    $isFullWidth = get_field( 'is_full_width' );
    $customWidth = get_field( 'width_perc' );
    $vAlign      = get_field( 'v_align' ) ?: 'top';
    $insetTop    = (int) get_field( 'inset_top' );
    $insetRight  = (int) get_field( 'inset_right' );
    $insetBottom = (int) get_field( 'inset_bottom' );
    $insetLeft   = (int) get_field( 'inset_left' );
    $IS_LINK   = get_field( 'is_link' );
    $PROJECT_LINK   = get_field( 'link_to_project' );

    if ( $isFullWidth ) :
        $CLS_W .= ' split-cols--item--width_100';
    elseif ( ! empty( $customWidth ) ) :
        $CLS_W .= ' split-cols--item--width_' . intval( $customWidth );
    endif;

    $vAlign = in_array( $vAlign, array( 'top', 'center', 'bottom' ), true ) ? $vAlign : 'top';
    $CLS_W .= ' v_align-' . $vAlign;

    if ( $insetTop || $insetRight || $insetBottom || $insetLeft ) :
        $CLS_W .= ' has-insets';
    endif;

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

    $inline_style = sprintf(
        '--inset-t:%d%%;--inset-r:%d%%;--inset-b:%d%%;--inset-l:%d%%;',
        $insetTop,
        $insetRight,
        $insetBottom,
        $insetLeft
    );
?>

<div
    <?php
        echo wp_kses_data(
            get_block_wrapper_attributes(
                array(
                    'id'    => $block_id,
                    'class' => esc_attr( $classes ),
                    'style' => $inline_style,
                )
            )
        );
    ?>
>

    <?php
        if ( $IS_IMG ) :
            $count = null;
            $IMGS  = get_field( 'column_img' );
            if ( is_array( $IMGS ) ) :
                $count = count( $IMGS );
            endif;

            if ( $IMGS ) :
    ?>
            <?php if ( $count > 1 ) : ?>
                <div class="split-cols--item---inner carousel-img">
            <?php else : ?>
                <div class="split-cols--item---inner">
            <?php endif; ?>
                <?php
                    $min_ratio = null;
                    if ( $count > 1 ) :
                        $ratio_arr = array();
                        foreach ( $IMGS as $row ) :
                            $imgOBJ = $row['column_img_item'];
                            $size   = 'large';
                            $img_W  = $imgOBJ['sizes'][ $size . '-width' ];
                            $img_H  = $imgOBJ['sizes'][ $size . '-height' ];
                            $ratio_arr[] = $img_H / $img_W;
                        endforeach;
                        $min_ratio = min( $ratio_arr );
                    endif;

                    // Rendered width of the column, so the browser can pick a fitting
                    // srcset candidate. Columns stack full width in portrait and take
                    // width_perc in landscape (see .split-cols--item--width_* in style.scss).
                    // "auto" lets lazy images use their laid-out width; browsers skip it
                    // for eager images and fall back to the media list.
                    $col_vw    = ( $isFullWidth || empty( $customWidth ) ) ? 100 : intval( $customWidth );
                    $img_sizes = ( $col_vw < 100 )
                        ? sprintf( 'auto, (orientation: landscape) %dvw, 100vw', $col_vw )
                        : 'auto, 100vw';

                    foreach ( $IMGS as $row ) :
                        $imgOBJ = $row['column_img_item'];
                        if ( empty( $imgOBJ ) ) {
                            break;
                        }
                        $image_ID = $imgOBJ['ID'];

                        $itemCAPTION  = $row['img_caption'];
                        $itemCAPTION2 = $row['img_caption2'];

                        if ( $count > 1 ) :
                            $style = '--img-aspect-ratio: ' . $min_ratio;
                ?>
                            <div class="carousel-cell carousel-img--item" style="<?php echo esc_attr( $style ); ?>">
                                <?php
                                    echo wp_get_attachment_image(
                                        $image_ID,
                                        'large',
                                        false,
                                        array(
                                            'class' => 'carousel-img--item_img',
                                            'sizes' => $img_sizes,
                                            'alt'   => '',
                                        )
                                    );
                                ?>
                        <?php else : ?>
                            <div class="split-cols--item---img_container">
                                <?php
                                    echo wp_get_attachment_image(
                                        $image_ID,
                                        'large',
                                        false,
                                        array(
                                            'sizes' => $img_sizes,
                                            'alt'   => '',
                                        )
                                    );
                                ?>
                        <?php endif; ?>
                        <?php if ( $itemCAPTION || $itemCAPTION2 ) : ?>
                                <div class="split-cols--item---caption">
                                    <?php if ( $itemCAPTION ) : ?>
                                        <p class="plain split-cols--item---caption_txt"><?php echo esc_html( $itemCAPTION ); ?></p>
                                    <?php endif; ?>
                                    <?php if ( $itemCAPTION2 ) : ?>
                                        <p class="plain split-cols--item---caption_txt"><?php echo esc_html( $itemCAPTION2 ); ?></p>
                                    <?php endif; ?>
                                </div>
                        <?php endif; ?>
                        <?php if($IS_LINK && $PROJECT_LINK) : ?>
                            <a href="<?php echo esc_url($PROJECT_LINK); ?>" class="abs-link split-cols--item---link"></a>
                        <?php endif; ?>
                            </div>
                <?php
                    endforeach;
                ?>
                </div>
            <?php
            #$IMGS is true
            endif;
            ?>
    <?php
        elseif ( $IS_VIDEO ) :
            $VIDEO = get_field( 'column_video' );

            if ( ! empty( $VIDEO['url'] ) ) :
                $poster_ID     = get_field( 'column_video_poster' );
                $VIDEOPOSTER   = $poster_ID ? wp_get_attachment_image_url( $poster_ID, 'full' ) : '';
                $videoCAPTION  = get_field( 'video_caption' );
                $videoCAPTION2 = get_field( 'video_caption2' );

                // Reserves the right box before the video is loaded.
                // Not named --aspect-ratio: header.php's critical CSS styles that one as a padding box.
                $video_style = '';
                if ( ! empty( $VIDEO['width'] ) && ! empty( $VIDEO['height'] ) ) :
                    $video_style = sprintf( '--video-aspect-ratio: %d/%d', $VIDEO['width'], $VIDEO['height'] );
                endif;
    ?>
            <div class="split-cols--item---inner">
                <div class="split-cols--item---img_container split-cols--item---video_container" style="<?php echo esc_attr( $video_style ); ?>">
                    <?php // Sources are added after window load, playback follows the viewport – see theme-front.js. ?>
                    <video class="inline-video" muted loop playsinline preload="none"
                        <?php if ( $VIDEOPOSTER ) : ?>
                        poster="<?php echo esc_url( $VIDEOPOSTER ); ?>"
                        <?php endif; ?>
                        data-videosrc="<?php echo esc_url( preg_replace( '/\.mp4$/i', '', $VIDEO['url'] ) ); ?>"></video>
                    <?php if ( $videoCAPTION || $videoCAPTION2 ) : ?>
                        <div class="split-cols--item---caption">
                            <?php if ( $videoCAPTION ) : ?>
                                <p class="plain split-cols--item---caption_txt"><?php echo esc_html( $videoCAPTION ); ?></p>
                            <?php endif; ?>
                            <?php if ( $videoCAPTION2 ) : ?>
                                <p class="plain split-cols--item---caption_txt"><?php echo esc_html( $videoCAPTION2 ); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if ( $IS_LINK && $PROJECT_LINK ) : ?>
                        <a href="<?php echo esc_url( $PROJECT_LINK ); ?>" class="abs-link split-cols--item---link"></a>
                    <?php endif; ?>
                </div>
            </div>
    <?php
            endif;
    ?>
    <?php else : ?>
            <div class="split-cols--item---inner">
                <InnerBlocks/>
            </div>
    <?php endif; ?>
<!-- END IF ISIMG / ISVIDEO -->
</div>
