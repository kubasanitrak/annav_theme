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
    $block_id = '';
    if ( ! empty( $block['anchor'] ) ) :
        $block_id = esc_attr( $block['anchor'] );
    endif;
?>

<?php
$argType = get_field( 'loop_argument_type' );

// $term_arr = get_field('category_to_list');
// if(!empty($term_arr)):
//     $CAT_IDS = array();
//     $CAT_SLUGS = array();
//     $tax_query = array();
//     foreach ($term_arr as $term) :
//         $CAT_NAME = esc_html( $term->name );
//         $CAT_NAME = strtolower( $CAT_NAME );
//         $CAT_SLUG = $term->slug;
//         $CAT_ID = get_cat_ID ( $CAT_NAME );
//         array_push($CAT_SLUGS, $CAT_SLUG);
//         array_push($CAT_IDS, $CAT_ID);
        
//         $tax_query[] = array(
//             'taxonomy' => 'category',
//             'field' => 'slug',
//             'terms' => array($CAT_SLUGS),
//         );
//     endforeach;
// endif;

if( $argType == "count" ) :
  $args = array(
    // AN ARRAY OF CATEGORY IDS A POST SHOULD HAVE.
    'post_type' => 'projekt',
    'order' => 'ASC',
    'posts_per_page' => get_field( 'projekt_count' )
  );
else:
  $todisplay = get_field( 'select_projekty' );
  $args = array( 
    'post_type' => 'projekt',
    'order' => 'ASC',
    'post__in' => $todisplay
  );
endif;

$the_query = new WP_Query( $args );

if ( $the_query->have_posts() ) : 

    $markup_TAB_LIST = '';
    $markup_TAB_ARCHIVE = '';
?>
        
<?php 
    while ( $the_query->have_posts() ) : 
        $the_query->the_post();

        $projekt_ID = get_the_ID();
        $projekt_TITLE = get_the_title();
        $projekt = get_post($projekt_ID); 
        $projekt_PERMALINK = get_the_permalink( $projekt_ID, false); 
        $featured_img_url = get_the_post_thumbnail_url($projekt, 'full') ? get_the_post_thumbnail_url($projekt, 'full') : "";

        $markup_TAB_LIST .= '<h3 class="taC"><a href="';
        $markup_TAB_LIST .= $projekt_PERMALINK;
        $markup_TAB_LIST .= '">';
        $markup_TAB_LIST .= $projekt_TITLE;
        $markup_TAB_LIST .= '</a></h3>';
            
        $markup_TAB_ARCHIVE .= '<div class="archive-row" data-thumb="';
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

<?php else: __( 'Sorry, there are no posts to display', 'designeridetem_theme' ); ?>
<?php endif;  ?>