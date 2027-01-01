<?php

// ---- Contenedor general ----
add_action( 'woocommerce_before_main_content', 'crushers_open_container', 1 );
function crushers_open_container(){
    echo '<main class="grid grid-rows-1  min-h-[100dvh] bg-zinc-100 dark:bg-zinc-900">';
}
add_action( 'woocommerce_after_main_content', 'crushers_close_container', 33);
function crushers_close_container(){
	echo '</main>';
}
// ---- Márgenes de la tienda ----
add_action( 'woocommerce_before_main_content', 'crushers_add_shop_tags', 4 );
function crushers_add_shop_tags(){
    echo '<div class="px-1.5 pt-2 lg:px-9 lg:pt-14 xl:py-8">';
}
add_action( 'woocommerce_after_main_content', 'crushers_close_shop_tags', 6);
function crushers_close_shop_tags(){
	echo '</div>';
}
// ---- Listado de productos ----
add_action( 'woocommerce_before_shop_loop', 'crushers_open_shop_loop_container', 33 );
function crushers_open_shop_loop_container(){
    echo '<div>';
}

add_action( 'woocommerce_after_shop_loop', 'crushers_close_shop_loop_container', 9 );
function crushers_close_shop_loop_container(){
	echo '</div>';
}
// ---- Card de producto ----
add_action( 'woocommerce_before_shop_loop_item', 'crushers_open_shop_item_container', 9 );
function crushers_open_shop_item_container(){

    echo ' <div class="product-collection-archive">';
}
add_action( 'woocommerce_after_shop_loop_item', 'crushers_close_shop_item_container', 11 );
function crushers_close_shop_item_container(){
	echo '</div>';

}
// Marco de la foto
add_action( 'woocommerce_before_shop_loop_item_title', 'crushers_open_img_frame', 9 );
function crushers_open_img_frame(){
	echo '<div class="img-frame">';
}
add_action( 'woocommerce_before_shop_loop_item_title', 'crushers_close_img_frame', 11 );
function crushers_close_img_frame(){
	echo '</div>';
}
// ---- Ficha: galería y resumen ----
add_action( 'woocommerce_before_single_product_summary', 'crushers_open_before_single_product_summary_container', 11 );
function crushers_open_before_single_product_summary_container(){
    echo    '<div class="grid grid-rows-1">';
    echo    '<div class="grid grid-cols-1  lg:grid-cols-2  lg:gap-4 ">';
}
add_action( 'woocommerce_after_single_product_summary', 'crushers_close_after_single_product_summary_container', 9 );  
function crushers_close_after_single_product_summary_container(){
    echo    '</div>';
    echo    '</div>';
}
// Galería
add_action( 'woocommerce_before_single_product_summary', 'crushers_add_product_gallery__wrapper', 12 );
function crushers_add_product_gallery__wrapper(){
	echo '<div class="w-full justify-items-stretch ">';
}
add_action( 'woocommerce_before_single_product_summary', 'crushers_close_product_gallery__wrapper', 21 );
function crushers_close_product_gallery__wrapper(){
	echo '</div>';
}
// Resumen
add_action( 'woocommerce_single_product_summary', 'crushers_open_entry_summary_container', 4 );
function crushers_open_entry_summary_container(){
	echo '<div>';
}
add_action( 'woocommerce_single_product_summary', 'crushers_close_entry_summary_container',  55 );
function crushers_close_entry_summary_container(){
	echo '</div>';
}

// ---- Campo de cantidad ----
add_action('woocommerce_before_quantity_input_field', 'border_before_input_qty_field');
function border_before_input_qty_field(){
    echo '<div  class="quantity w-fit text-orange-400 my-6">';
}
add_action('woocommerce_after_quantity_input_field', 'border_after_input_qty_field');
function border_after_input_qty_field(){
    echo '</div>';
}

// ---- Botón de añadir ----
add_filter('woocommerce_loop_add_to_cart_link', 'replace_add_to_cart_button', 10, 2);

function replace_add_to_cart_button($button, $product) {
    $icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="fire size-6">
    <path fill-rule="evenodd" d="M12.963 2.286a.75.75 0 0 0-1.071-.136 9.742 9.742 0 0 0-3.539 6.176 7.547 7.547 0 0 1-1.705-1.715.75.75 0 0 0-1.152-.082A9 9 0 1 0 15.68 4.534a7.46 7.46 0 0 1-2.717-2.248ZM15.75 14.25a3.75 3.75 0 1 1-7.313-1.172c.628.465 1.35.81 2.133 1a5.99 5.99 0 0 1 1.925-3.546 3.75 3.75 0 0 1 3.255 3.718Z" clip-rule="evenodd" />
    </svg>';
    // Conserva los atributos de WooCommerce; solo cambia clase y contenido
    $button = preg_replace('/class="/', 'class="fire ', $button, 1);
    $button = preg_replace('/>[^<]*<\/a>/', '>' . $icon . '</a>', $button, 1);
    return '<div class="flex justify-end w-full px-2">' . $button . '</div>';
}

add_action('woocommerce_after_shop_loop_item_title', 'crushers_show_extra_info', 10);
function crushers_show_extra_info() {
    global $product;
    $id        = $product->get_id();
    $square = get_post_meta($id, '_square', true);
    $fork   = get_post_meta($id, '_fork', true);
    $shock  = get_post_meta($id, '_shock', true);

    echo '<div class="extra-info text-sm text-zinc-600 mt-1">';
    if ($square) echo '<p class="border-b-2 border-[#FF5C00] py-1">Square: ' . esc_html($square) . '</p>';
    if ($fork)   echo '<p class="border-b-2 border-[#FF5C00] py-1">Fork: ' . esc_html($fork) . '</p>';
    if ($shock)  echo '<p class="border-b-2 border-[#FF5C00] py-1">Shock: ' . esc_html($shock) . '</p>';
    echo '</div>';
}

// ---- Orden de los ganchos ----
add_action('init', 'crushers_wc_reorder_hooks');
function crushers_wc_reorder_hooks(){
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5);
    add_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 6);

    remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10);
    add_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 15);
}