<?php
/**
 * Block Name: template
 *
 * This is the template that displays the inline-video block.
 * @param   array $block The block settings and attributes.
 */
?>
<?php
/*
has portrait variant
    nice to have - necháme na později
    má portrait variantu?
    pokud jo, ukaž další set  - video src

*/    

    $block_id = $block['id'];
    if ( ! empty( $block['anchor'] ) ) :
        $block_id = esc_attr( $block['anchor'] );
    endif;

    $IS_CLIPPATH = get_field('is_clippath');

    $CLS_W = 'section section-content scroll-trigger full-width inline-video--container';

    $RAND_INDEX = 0;

    if($IS_CLIPPATH) :
        $CLS_W .= ' ';
        $CLS_W .= 'scroll-trigger--clip_path';
    endif;

    $video_count = 0;

    $VIDEOS = get_field('inline_video');
    if (is_array($VIDEOS)) :
      $video_count = count($VIDEOS);
    endif;

    if($video_count > 1) :
        $CLS_W .= ' ';
        $CLS_W .= 'random-shuffle';
        $RAND_INDEX = rand(0, count($VIDEOS) - 1);
    endif;

 
    foreach( $VIDEOS as $key=>$video ) :
        if($key === $RAND_INDEX) :
            $VIDEOSRC = $video['videoname'];
            $image_ID = $video['videoposter_id'];
        endif;
    endforeach;

    $VIDEOPOSTER = wp_get_attachment_image_url( $image_ID, 'full' );


    // Create class attribute allowing for custom "className" values.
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

    // Reserves the right box before the video is loaded.
    // Not named --aspect-ratio: header.php's critical CSS styles that one as a padding box.
    $style = '';
    if ( ! empty( $VIDEOSRC['width'] ) && ! empty( $VIDEOSRC['height'] ) ) {
        $style = sprintf( '--video-aspect-ratio: %d/%d', $VIDEOSRC['width'], $VIDEOSRC['height'] );
    }

    if( $VIDEOS ) :
    
?>
<div data-theme="default"
    <?php
    echo wp_kses_data(
        get_block_wrapper_attributes(
            array(
                'id'    => $block_id,
                'class' => esc_attr( $classes ),
                'style' => $style,
            )
        )
    );
    ?>
>
        <?php 

            $VIDEO_MARKUP = '';
            $VIDEO_MARKUP .= '<video playsinline muted loop preload="none" poster="';
            $VIDEO_MARKUP .= esc_html($VIDEOPOSTER);
            $VIDEO_MARKUP .= '" class="playing web-video lazyload autoplay-anim inline-video" ';
            // $VIDEO_MARKUP .= 'data-videosrc_portrait="'
            // $VIDEO_MARKUP .= 
            // $VIDEO_MARKUP .= '"';
            $VIDEO_MARKUP .= ' data-videosrc="';
            $VIDEO_MARKUP .= str_replace('.mp4', '', $VIDEOSRC['url']);
            $VIDEO_MARKUP .= '"> </video>';
        
            echo $VIDEO_MARKUP;
        ?>
    </div>

<?php
    endif;
?>