<?php
/**
 * Plugin Name: Crushers Products
 * Description: Pestaña Features, campos extra de producto (Square, Fork, Shock) y shortcode productos_tag.
 * Author: hS3
 *
 * @package crushers
 */

defined( 'ABSPATH' ) || exit;

// ---- Pestaña Features ----
add_filter( 'woocommerce_product_tabs', 'add_features_product_tab' );
    function add_features_product_tab( $tabs ) {
        $tabs['custom_tab'] = array(
            'title'    => __( 'Features', 'woocommerce' ),
            'priority' => 20,
            'callback' => 'features_product_tab_content'
    );
    return $tabs;
}
function features_product_tab_content() {
    global $post;
    $custom_content = get_post_meta( $post->ID, '_custom_tab_content', true );
    if ( ! empty( $custom_content ) ) {
        echo '<h2>Features</h2>';
        echo wpautop( $custom_content );
    } else {
        echo '<p>No content</p>';
    }
}

// ---- Comprobaciones al guardar ----
function crushers_can_save_product_meta( $post_id, $nonce_field, $nonce_action ) {
    if ( ! isset( $_POST[ $nonce_field ] ) ) {
        return false;
    }
    if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST[ $nonce_field ] ) ), $nonce_action ) ) {
        return false;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return false;
    }
    return current_user_can( 'edit_post', $post_id );
}

// ---- Editor de Features ----
add_action( 'add_meta_boxes', 'add_custom_tab_metabox' );
function add_custom_tab_metabox() {
    add_meta_box(
        'custom_tab_metabox',
        __( 'Features', 'woocommerce' ),
        'custom_tab_metabox_callback',
        'product',
        'normal',
        'high'
    );
}
function custom_tab_metabox_callback( $post ) {
    $custom_content = get_post_meta( $post->ID, '_custom_tab_content', true );
    wp_nonce_field( 'crushers_save_custom_tab', 'crushers_custom_tab_nonce' );
    echo '<textarea style="width:100%;height:150px;" name="custom_tab_content">' . esc_textarea( $custom_content ) . '</textarea>';
}

add_action( 'save_post_product', 'save_custom_tab_content' );
function save_custom_tab_content( $post_id ) {
    if ( ! crushers_can_save_product_meta( $post_id, 'crushers_custom_tab_nonce', 'crushers_save_custom_tab' ) ) {
        return;
    }
    if ( isset( $_POST['custom_tab_content'] ) ) {
        update_post_meta(
            $post_id,
            '_custom_tab_content',
            sanitize_textarea_field( $_POST['custom_tab_content'] )
        );
    }
}

// ---- Campos extra ----
add_action('add_meta_boxes', 'crushers_add_product_extra_fields');
function crushers_add_product_extra_fields() {
    add_meta_box(
        'crushers_extra_info',
        'Info Extra del Producto',
        'crushers_extra_fields_callback',
        'product',
        'normal',
        'high'
    );
}

function crushers_extra_fields_callback($post) {
    $square = get_post_meta($post->ID, '_square', true);
    $fork   = get_post_meta($post->ID, '_fork', true);
    $shock  = get_post_meta($post->ID, '_shock', true);

    wp_nonce_field('crushers_save_extra_fields', 'crushers_extra_fields_nonce');

    echo '<p><label>Square:</label><br>
          <input type="text" name="square" value="' . esc_attr($square) . '" /></p>';

    echo '<p><label>Fork:</label><br>
          <input type="text" name="fork" value="' . esc_attr($fork) . '" /></p>';

    echo '<p><label>Shock:</label><br>
          <input type="text" name="shock" value="' . esc_attr($shock) . '" /></p>';
}

add_action('save_post_product', 'crushers_save_extra_fields');
function crushers_save_extra_fields($post_id) {
    if (!crushers_can_save_product_meta($post_id, 'crushers_extra_fields_nonce', 'crushers_save_extra_fields')) {
        return;
    }
    if (isset($_POST['square']))
        update_post_meta($post_id, '_square', sanitize_text_field($_POST['square']));
    if (isset($_POST['fork']))
        update_post_meta($post_id, '_fork', sanitize_text_field($_POST['fork']));
    if (isset($_POST['shock']))
        update_post_meta($post_id, '_shock', sanitize_text_field($_POST['shock']));
}

// ---- Shortcode [productos_tag] ----
function productos_tag_shortcode($atts) {
    $atts = shortcode_atts(array(
        'tag' => '',
        'limit' => 3,
    ), $atts);

    $args = array(
        'post_type' => 'product',
        'posts_per_page' => $atts['limit'],
        'tax_query' => array(
            array(
                'taxonomy' => 'product_tag',
                'field'    => 'slug',
                'terms'    => $atts['tag'],
            ),
        ),
    );

    $query = new WP_Query($args);
    ob_start();
    if ($query->have_posts()) {
        echo '<ul class="products productos-tag">';
        while ($query->have_posts()) {
            $query->the_post();
            wc_get_template_part('content', 'product');
        }
        echo '</ul>';
    }
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('productos_tag', 'productos_tag_shortcode');
