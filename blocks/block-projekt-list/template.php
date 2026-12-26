<?php
/**
 * Block Name: BLOCK-projekt-list
 *
 * This is the template that displays festival events block.
 * @param   array $block The block settings and attributes.
 */
?>
<?php
    
    $CLS_W = 'section section-project-list section-content scroll-trigger scroll-trigger--paralax';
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
// ID of the post the block is placed on (ACF passes $post_id, also in the editor preview).
$current_post_ID = ! empty( $post_id ) && is_numeric( $post_id ) ? (int) $post_id : get_queried_object_id();
$exclude_current = (bool) get_field( 'archive_exclude_current' );

$argType = get_field( 'loop_argument_type' );


if( $argType == "count" ) :
  $args = array(
    // AN ARRAY OF CATEGORY IDS A POST SHOULD HAVE.
    'post_type' => 'projekt',
    'order' => 'ASC',
    'post_status' => 'publish',
    'posts_per_page' => get_field( 'projekt_count' )
  );
else:
  $todisplay = get_field( 'select_projekty' );
  $args = array( 
    'post_type' => 'projekt',
    // 'order' => 'ASC',
    'post__in' => $todisplay
  );
endif;

$the_query = new WP_Query( $args );

if ( $the_query->have_posts() ) : 

    $markup_TAB_LIST = '';
    // $markup_TAB_ARCHIVE = '';
?>
        
<?php 
    while ( $the_query->have_posts() ) : 
        $the_query->the_post();

        $projekt_ID = get_the_ID();
        $projekt_TITLE = get_the_title();
        $projekt = get_post($projekt_ID); 
        $projekt_PERMALINK = get_the_permalink( $projekt_ID, false); 
        $featured_img_url = get_the_post_thumbnail_url($projekt, 'large') ? get_the_post_thumbnail_url($projekt, 'large') : "";

        $markup_TAB_LIST .= '<div class="list-row thumb-reveal-on-hover" data-thumb="';
        $markup_TAB_LIST .= $featured_img_url;
        $markup_TAB_LIST .= '">';
        $markup_TAB_LIST .= '<h3 class="taC"><a href="';
        $markup_TAB_LIST .= $projekt_PERMALINK;
        $markup_TAB_LIST .= '">';
        $markup_TAB_LIST .= $projekt_TITLE;
        $markup_TAB_LIST .= '</a></h3></div>';
    ?>

    <?php
        endwhile;
    ?>
<?php
    endif;  
    wp_reset_postdata();
?>

<?php
$args_archive = array(
    'post_type' => 'projekt',
    'order' => 'ASC',
    'post_status' => 'publish',
    'posts_per_page' => -1
);
if ( $exclude_current && $current_post_ID ) :
    $args_archive['post__not_in'] = array( $current_post_ID );
endif;
$archive_query = new WP_Query( $args_archive );

if ( $archive_query->have_posts() ) : 

    $markup_TAB_ARCHIVE = '';
?>
        
<?php 
    while ( $archive_query->have_posts() ) : 
        $archive_query->the_post();

        $projekt_ID = get_the_ID();
        $projekt_TITLE = get_the_title();
        $projekt = get_post($projekt_ID); 
        $projekt_PERMALINK = get_the_permalink( $projekt_ID, false); 
        $featured_img_url = get_the_post_thumbnail_url($projekt, 'large') ? get_the_post_thumbnail_url($projekt, 'large') : "";
?>

    <?php
        $markup_TAB_ARCHIVE .= '<div class="archive-row thumb-reveal-on-hover" data-thumb="';
        $markup_TAB_ARCHIVE .= $featured_img_url;
        $markup_TAB_ARCHIVE .= '">';
        $markup_TAB_ARCHIVE .= '<div class="archive-col archive-col--title">';
        $markup_TAB_ARCHIVE .= '<h3 class="taL">';
        $markup_TAB_ARCHIVE .= $projekt_TITLE;
        $markup_TAB_ARCHIVE .= '</h3>';
        $markup_TAB_ARCHIVE .= '</div>';
        $markup_TAB_ARCHIVE .= '<div class="archive-col archive-col--location">';
        $markup_TAB_ARCHIVE .= '<p class="minor muted">';
        $markup_TAB_ARCHIVE .= getAcfLabelByName('proj_location', $projekt_ID);
        $markup_TAB_ARCHIVE .= '</p>';
        $markup_TAB_ARCHIVE .= '<p class="plain">';
        $markup_TAB_ARCHIVE .= get_field('proj_location', $projekt_ID);
        $markup_TAB_ARCHIVE .= '</p>';
        $markup_TAB_ARCHIVE .= '</div>';
        $markup_TAB_ARCHIVE .= '<div class="archive-col archive-col--year">';
        $markup_TAB_ARCHIVE .= '<p class="minor muted">';
        $markup_TAB_ARCHIVE .= getAcfLabelByName('proj_year', $projekt_ID);
        $markup_TAB_ARCHIVE .= '</p>';
        $markup_TAB_ARCHIVE .= '<p class="plain">';
        $markup_TAB_ARCHIVE .= get_field('proj_year', $projekt_ID);
        $markup_TAB_ARCHIVE .= '</p>';
        $markup_TAB_ARCHIVE .= '</div>';
        $markup_TAB_ARCHIVE .= '<div class="archive-col archive-col--typology">';
        $markup_TAB_ARCHIVE .= '<p class="minor muted">';
        $markup_TAB_ARCHIVE .= getAcfLabelByName('proj_typology', $projekt_ID);
        $markup_TAB_ARCHIVE .= '</p>';
        $markup_TAB_ARCHIVE .= '<p class="plain">';
        $markup_TAB_ARCHIVE .= get_field('proj_typology', $projekt_ID);
        $markup_TAB_ARCHIVE .= '</p>';
        $markup_TAB_ARCHIVE .= '</div>';
        $markup_TAB_ARCHIVE .= '<a href="';
        $markup_TAB_ARCHIVE .= $projekt_PERMALINK;
        $markup_TAB_ARCHIVE .= '" class="abs-link archive-row--link"></a>';
        $markup_TAB_ARCHIVE .= '</div>';
    ?>

    <?php
        endwhile;
    ?>
<?php 
    endif;
    wp_reset_postdata();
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

    <div class="nabidka-tabs">
        <input type="radio" name="nabidka" class="nabidka-tabs--radio nabidka-tabs--radio_1" id="proj_<?php echo $block_id; ?>" checked="">
        <input type="radio" name="nabidka" class="nabidka-tabs--radio nabidka-tabs--radio_2" id="arch_<?php echo $block_id; ?>">
        <nav class="project-list--header">
            <label for="proj_<?php echo $block_id; ?>" class="project-list--label nabidka-tabs--switch nabidka-tabs--switch_1">Projects</label>
            <label for="arch_<?php echo $block_id; ?>" class="project-list--label nabidka-tabs--switch nabidka-tabs--switch_2">Archive</label>
            <div class="slider"></div>
        </nav>
        <div class="project-list--content nabidka-tabs--content nabidka-tabs--content_drinks">
            <?php echo $markup_TAB_LIST; ?>
        </div>
        <div class="project-list--content nabidka-tabs--content nabidka-tabs--content_dishes">
            <?php echo $markup_TAB_ARCHIVE; ?>
        </div>
    </div>
</div>

<?php #else: __( 'Sorry, there are no posts to display', 'designeridetem_theme' ); ?>