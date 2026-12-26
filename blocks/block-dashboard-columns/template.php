<?php
/**
 * Block Name: BLOCK-dashboard-columns
 *
 * Title column plus an inner-blocks column. Markup matches .dashboard-columns in style-editor.scss.
 *
 * @param   array $block The block settings and attributes.
 */

$classes = 'dashboard-columns';
if ( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}

 // $block_id = '';
// if ( ! empty( $block['anchor'] ) ) :
//     $block_id = esc_attr( $block['anchor'] );
// endif;
if ( ! empty( $block['anchor'] ) ) {
    $block_id = esc_attr( $block['anchor'] );
} else {
    $block_id = $block['id'];
}

$title = get_field( 'col_title' );
$bgr   = get_field( 'bgr_color' );
$theme = ( $bgr === 'dark' ) ? 'dark' : '';
?>

<div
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
    <div class="dashboard-columns--item dashboard-columns--item_L"<?php echo $theme ? ' data-theme="' . esc_attr( $theme ) . '"' : ''; ?>>
        <?php if ( $title ) : ?>
            <h2 class="dashboard-columns--title"><?php echo wp_kses( $title, array( 'br' => array() ) ); ?></h2>
        <?php endif; ?>
    </div>
    <div class="dashboard-columns--item dashboard-columns--item_R">
        <InnerBlocks />
    </div>
</div>
