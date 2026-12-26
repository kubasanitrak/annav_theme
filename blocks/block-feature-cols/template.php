<?php
/**
 * Block Name: BLOCK-projekt-list
 *
 * This is the template that displays festival events block.
 * @param   array $block The block settings and attributes.
 */
?>
<?php
    
    $CLS_W = 'section section-feature section-padded scroll-trigger scroll-trigger--paralax';
    $classes = ( ! empty( $block['className'] ) ) ? sprintf( $CLS_W . ' %s', $block['className'] ) : $CLS_W;

    // Support custom id values.
    // $block_id = '';
    // if ( ! empty( $block['anchor'] ) ) :
    //     $block_id = esc_attr( $block['anchor'] );
    // endif;
    if ( ! empty( $block['anchor'] ) ) {
        $block_id = esc_attr( $block['anchor'] );
    } else {
        $block_id = $block['id'];
    }
?>

<?php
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
>
    <?php
        if( have_rows('feature_rows') ):
        $TEMP_MARKUP = "";
    ?>
    <?php
        // Loop through REPEATER rows.
        while( have_rows('feature_rows') ) : 
            the_row();
            
            $TEMP_MARKUP .= '<div class="custom-row custom-row--cols">';
            if( get_sub_field('feature_title') ) :
                $TEMP_MARKUP .= '<div class="custom-row--col custom-row--col_title">';
                $TEMP_MARKUP .= '<h2 class="">';
                $TEMP_MARKUP .= get_sub_field('feature_title');
                $TEMP_MARKUP .= '</h2>';
                $TEMP_MARKUP .= '</div>';
            endif;
            if( get_sub_field('feature_caption') ) :
                $TEMP_MARKUP .= '<div class="custom-row--col custom-row--col_caption">';
                $TEMP_MARKUP .= '<p class="plain muted">';
                $TEMP_MARKUP .= get_sub_field('feature_caption');
                $TEMP_MARKUP .= '</p>';
                $TEMP_MARKUP .= '</div>';
            endif;
            $TEMP_MARKUP .= '</div><!-- END COLS -->';
        // End loop.
        endwhile;
        print $TEMP_MARKUP;
    ?>
    <?php
        endif;
    ?>
</div>