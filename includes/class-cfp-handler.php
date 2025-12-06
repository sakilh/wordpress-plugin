<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CFP_Handler {

    public function __construct() {
        add_action( 'admin_post_nopriv_cfp_submit_form', [ $this, 'handle_submission' ] );
        add_action( 'admin_post_cfp_submit_form', [ $this, 'handle_submission' ] );
    }

    public function handle_submission() {
        if ( ! isset( $_POST['cfp_nonce'], $_POST['cfp_form_id'] ) ) {
             wp_die( 'Security check failed.' );
        }

        $form_id = intval( $_POST['cfp_form_id'] );
        if ( ! wp_verify_nonce( $_POST['cfp_nonce'], 'cfp_submit_' . $form_id ) ) {
            wp_die( 'Security check failed.' );
        }

        // Sanitize and validate input
        $name    = isset( $_POST['cfp_name'] ) ? sanitize_text_field( $_POST['cfp_name'] ) : '';
        $email   = isset( $_POST['cfp_email'] ) ? sanitize_email( $_POST['cfp_email'] ) : '';
        $subject = isset( $_POST['cfp_subject'] ) ? sanitize_text_field( $_POST['cfp_subject'] ) : '';
        $message = isset( $_POST['cfp_message'] ) ? sanitize_textarea_field( $_POST['cfp_message'] ) : '';

        // Basic validation
        if ( empty( $name ) || empty( $email ) || ! is_email( $email ) || empty( $subject ) || empty( $message ) ) {
            $redirect_url = add_query_arg( 'cfp_error', 'validation', wp_get_referer() );
            wp_safe_redirect( $redirect_url );
            exit;
        }

        // Create the submission post
        $submission_title = sprintf(
            /* translators: 1: submitter name, 2: form title */
            __( 'Submission from %1$s for %2$s', 'contact-form-pro' ),
            $name,
            get_the_title( $form_id )
        );

        $post_data = [
            'post_title'  => $submission_title,
            'post_status' => 'publish',
            'post_type'   => 'cfp_submission',
        ];

        $submission_id = wp_insert_post( $post_data );

        if ( $submission_id ) {
            // Add meta fields
            update_post_meta( $submission_id, '_cfp_name', $name );
            update_post_meta( $submission_id, '_cfp_email', $email );
            update_post_meta( $submission_id, '_cfp_subject', $subject );
            update_post_meta( $submission_id, '_cfp_message', $message );
            update_post_meta( $submission_id, '_cfp_form_id', $form_id );
        }

        $redirect_url = add_query_arg( 'cfp_success', '1', wp_get_referer() );
        wp_safe_redirect( $redirect_url );
        exit;
    }
}