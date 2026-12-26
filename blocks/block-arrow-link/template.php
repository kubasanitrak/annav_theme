<?php
/**
 * Block Name: BLOCK-arrow-link
 *
 * Markup matches .direct-link in style-editor.scss.
 *
 * @param   array $block The block settings and attributes.
 */

$classes = 'direct-link--container';
if ( ! empty( $block['className'] ) ) {
    $classes .= ' ' . $block['className'];
}

// $block_id = '';
if ( ! empty( $block['anchor'] ) ) {
    $block_id = esc_attr( $block['anchor'] );
} else {
    $block_id = $block['id'];
}

$label = get_field( 'arr_link_label' );
$url   = get_field( 'arr_link_url' );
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
    <?php if ( $url ) : ?>
        <a class="direct-link direct-link--arrow" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
    <?php elseif ( $label ) : ?>
        <span class="direct-link direct-link--arrow"><?php echo esc_html( $label ); ?></span>
    <?php endif; ?>
</div>
