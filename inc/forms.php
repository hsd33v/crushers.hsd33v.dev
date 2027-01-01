<?php
// Formularios públicos: contacto y newsletter

defined( 'ABSPATH' ) || exit;

define( 'CRUSHERS_FORMS_TO', 'mail@hsd33v.dev' );
define( 'CRUSHERS_FORMS_LIMIT', 5 );

function crushers_validate_form( $raw, $required ) {
    // Campo trampa para robots
    if ( ! empty( $raw['website'] ) ) {
        return false;
    }

    $raw        = wp_unslash( $raw );
    $sanitizers = array(
        'name'    => 'sanitize_text_field',
        'email'   => 'sanitize_email',
        'message' => 'sanitize_textarea_field',
    );

    $clean = array();
    foreach ( $sanitizers as $field => $sanitize ) {
        if ( isset( $raw[ $field ] ) && is_string( $raw[ $field ] ) ) {
            $clean[ $field ] = $sanitize( $raw[ $field ] );
        }
    }

    foreach ( $required as $field ) {
        if ( empty( $clean[ $field ] ) ) {
            return false;
        }
    }
    if ( ! empty( $clean['email'] ) && ! is_email( $clean['email'] ) ) {
        return false;
    }
    if ( isset( $clean['message'] ) && mb_strlen( $clean['message'] ) > 5000 ) {
        return false;
    }

    return $clean;
}

// Límite de envíos por hora e IP
function crushers_form_rate_limited() {
    $ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
    $key   = 'crushers_form_' . md5( $ip . wp_salt() );
    $count = (int) get_transient( $key );

    if ( $count >= CRUSHERS_FORMS_LIMIT ) {
        return true;
    }
    set_transient( $key, $count + 1, HOUR_IN_SECONDS );
    return false;
}

function crushers_form_finish( $form, $sent ) {
    $url = add_query_arg(
        array(
            'form'        => $form,
            'form_status' => $sent ? 'sent' : 'error',
        ),
        wp_get_referer() ?: home_url( '/' )
    );
    wp_safe_redirect( $url . ( 'contact' === $form ? '#contact' : '#colophon' ) );
    exit;
}

// ---- Contacto ----
add_action( 'admin_post_nopriv_crushers_contact', 'crushers_handle_contact' );
add_action( 'admin_post_crushers_contact', 'crushers_handle_contact' );
// Sin nonce: con caché caducaría y rechazaría envíos válidos
function crushers_handle_contact() {
    $data = crushers_validate_form( $_POST, array( 'name', 'email', 'message' ) );
    if ( ! $data || crushers_form_rate_limited() ) {
        crushers_form_finish( 'contact', false );
    }

    $sent = wp_mail(
        CRUSHERS_FORMS_TO,
        sprintf( '[%s] Need help: %s', get_bloginfo( 'name' ), $data['name'] ),
        $data['message'],
        array( 'Reply-To: ' . $data['email'] )
    );
    crushers_form_finish( 'contact', $sent );
}

// ---- Newsletter ----
add_action( 'admin_post_nopriv_crushers_newsletter', 'crushers_handle_newsletter' );
add_action( 'admin_post_crushers_newsletter', 'crushers_handle_newsletter' );
function crushers_handle_newsletter() {
    $data = crushers_validate_form( $_POST, array( 'email' ) );
    if ( ! $data || crushers_form_rate_limited() ) {
        crushers_form_finish( 'newsletter', false );
    }

    $sent = wp_mail(
        CRUSHERS_FORMS_TO,
        sprintf( '[%s] Newsletter signup', get_bloginfo( 'name' ) ),
        $data['email'],
        array( 'Reply-To: ' . $data['email'] )
    );
    crushers_form_finish( 'newsletter', $sent );
}

// ---- Mensaje de resultado ----
function crushers_form_notice( $form ) {
    $current = isset( $_GET['form'] ) ? sanitize_key( wp_unslash( $_GET['form'] ) ) : '';
    $status  = isset( $_GET['form_status'] ) ? sanitize_key( wp_unslash( $_GET['form_status'] ) ) : '';
    if ( $current !== $form ) {
        return;
    }

    $messages = array(
        'sent'  => __( 'Thanks, we got it.', 'crushers' ),
        'error' => __( 'It could not be sent. Please check the fields and try again.', 'crushers' ),
    );
    if ( ! isset( $messages[ $status ] ) ) {
        return;
    }
    printf( '<div role="status" class="py-2 font-monospace font-medium text-[#FF5C00]">%s</div>', esc_html( $messages[ $status ] ) );
}
