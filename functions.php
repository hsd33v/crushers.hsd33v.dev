<?php
define('TUT_THEME_DIR_URI', get_template_directory_uri());
define('TUT_THEME_DIR', get_template_directory());
// ---- Estilos ----    
class crushers_theme {
    private static $instance = null;

    private function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_style'], 20);
    }

    public function enqueue_style() {
        // Solo las dependencias registradas: si falta una, no se imprime style.css
        $deps = array_filter( array('woocommerce-general', 'wc-blocks-style'), function( $handle ) {
            return wp_style_is( $handle, 'registered' );
        } );
        wp_enqueue_style(
            'crushers',
            get_stylesheet_uri(),
            $deps,
            filemtime( get_stylesheet_directory() . '/style.css' )
        );
    }

    public static function get_instance() {
        if ( null == self::$instance ) {
            self::$instance = new self;
        }
        return self::$instance;
    }
}
crushers_theme::get_instance();
    
 // ---- Menús y WooCommerce ----
function crushers_config(){
    register_nav_menus(
        array(
            'crushers_main_menu'=>'crushers main menu',
            'crushers_menu_shop'=>'crushers menu shop',
            'crushers_sidebar'=>'crushers sidebar menu',
            'crushers_footer_menu'=>'crushers footer menu',
        )
    );
    
    add_theme_support( 'woocommerce', array(
        'thumbnail_image_width' => 512,
        'single_image_width'  => 630,
        'woocommerce_show_product_images'  => 720,
        
        'product_grid'  => array(
            'default_rows'  =>9,
            'min_rows'  => 1,
            'max_rows'  => 10,
            'default_columns' => 3,
            'min_columns'  => 1,
            'max_columns'  => 3,
        )
    ));

    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'crushers_config', 0);

 // ---- Valores de serie que se quitan ----
add_action('init', function() {
    remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
    remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
    remove_action('woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10);
    add_filter('loop_shop_columns', function() { return 1; }); 
});

function crushers_wc_url( $page ) {
    return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( $page ) : home_url( '/' );
}

// ---- Letra y tema oscuro, inline antes del primer pintado ----
add_action('wp_head' , function () { ?>
    <style>
        html, body { font-family: 'IBMPlexMono' , monospace; }
        h1, h2, h3, h4, h5, h6 { font-family: 'IBMPlexMono' , monospace; }
        p { font-family: 'IBMPlexMono' , monospace; }
        a { font-family: 'IBMPlexMono' , monospace; }
    </style>
<?php }, 1);

add_action('wp_head', function() { ?>
<script>
    (function() {
        const match = document.cookie.match(/(?:^|;\s*)theme=([^;]*)/);
        if (match && match[1] === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    })();
</script>
<?php }, 1);

// ---- JavaScript ----
function crushers_enqueue_scripts() {
    $base = get_template_directory();
    $base_uri = get_template_directory_uri();

    if ( file_exists( $base . '/js/index.js' ) ) {
        wp_enqueue_script(
            'crushers-index',
            $base_uri . '/js/index.js',
            array(),
            filemtime( $base . '/js/index.js' ),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'crushers_enqueue_scripts');

 // ---- Aparición al bajar: js/scroll-reveal.js y .cr en components.css ----
function crushers_scroll_reveal_enabled() {
    if ( ! function_exists( 'is_cart' ) ) return true;
    return ! ( is_cart() || is_checkout() || is_account_page() );
}

add_action('wp_head', function() {
    if ( ! crushers_scroll_reveal_enabled() ) return; ?>
<script>
    (function() {
        if (!('IntersectionObserver' in window)) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        document.documentElement.classList.add('cr');
        // failsafe
        document.addEventListener('DOMContentLoaded', function() {
            if (document.documentElement.classList.contains('cr-ready')) return;
            document.documentElement.classList.remove('cr');
        });
    })();
</script>
<?php }, 1);

function crushers_enqueue_scroll_reveal() {
    $file = get_template_directory() . '/js/scroll-reveal.js';
    if ( ! crushers_scroll_reveal_enabled() || ! file_exists( $file ) ) return;
    wp_enqueue_script(
        'crushers-scroll-reveal',
        get_template_directory_uri() . '/js/scroll-reveal.js',
        array(),
        filemtime( $file ),
        true
    );
}
add_action('wp_enqueue_scripts', 'crushers_enqueue_scroll_reveal');

require get_template_directory() . '/wc-modifications.php';
require get_template_directory() . '/inc/forms.php';
require get_template_directory() . '/inc/bike-scroll.php';
require get_template_directory() . '/inc/performance.php';