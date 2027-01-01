<?php
// Visor 3D: librerías y script, solo en la portada

defined( 'ABSPATH' ) || exit;

define( 'CRUSHERS_GSAP_VERSION', '3.15.0' );
define( 'CRUSHERS_MODEL_VIEWER_VERSION', '4.4.0' );

function crushers_enqueue_bike_scroll() {
    if ( ! is_front_page() ) {
        return;
    }

    $base       = get_template_directory();
    $base_uri   = get_template_directory_uri();
    $vendor_uri = $base_uri . '/assets/vendor';

    wp_enqueue_script( 'crushers-gsap', $vendor_uri . '/gsap.min.js', array(), CRUSHERS_GSAP_VERSION, true );
    wp_enqueue_script( 'crushers-scrolltrigger', $vendor_uri . '/ScrollTrigger.min.js', array( 'crushers-gsap' ), CRUSHERS_GSAP_VERSION, true );
    wp_enqueue_script(
        'crushers-bike-scroll',
        $base_uri . '/js/bike-scroll.js',
        array( 'crushers-gsap', 'crushers-scrolltrigger' ),
        filemtime( $base . '/js/bike-scroll.js' ),
        true
    );

    // Ruta de Draco antes de cargar el módulo; si no, lo pide a un CDN
    wp_add_inline_script(
        'crushers-bike-scroll',
        'self.ModelViewerElement = self.ModelViewerElement || {}; self.ModelViewerElement.dracoDecoderLocation = ' . wp_json_encode( $vendor_uri . '/draco/' ) . ';'
            . ' self.crushersModelViewerSrc = ' . wp_json_encode( add_query_arg( 'ver', CRUSHERS_MODEL_VIEWER_VERSION, $vendor_uri . '/model-viewer.min.js' ) ) . ';',
        'before'
    );
}
add_action( 'wp_enqueue_scripts', 'crushers_enqueue_bike_scroll' );
