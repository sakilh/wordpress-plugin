<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CFP_Shortcode {

    public function __construct() {
        add_shortcode( 'cfp_form', [ $this, 'render_form' ] );
    }

    public function render_form( $atts ) {
        $atts = shortcode_atts( [ 'id' => 0 ], $atts, 'cfp_form' );

        $form_id = intval( $atts['id'] );
        if ( ! $form_id || get_post_type( $form_id ) !== 'cfp_form' ) {
            return '<p>' . __( 'Error: Form not found.', 'contact-form-pro' ) . '</p>';
        }

        // Display success or error messages
        $message = '';
        if ( isset( $_GET['cfp_success'] ) && $_GET['cfp_success'] === '1' ) {
            $message = '<p class="cfp-success">' . __( 'Thank you! Your message has been sent.', 'contact-form-pro' ) . '</p>';
        }
        if ( isset( $_GET['cfp_error'] ) && $_GET['cfp_error'] === 'validation' ) {
            $message = '<p class="cfp-error">' . __( 'Please fill in all required fields correctly.', 'contact-form-pro' ) . '</p>';
        }

        ob_start();
        ?>
        <div class="cfp-form-container">
            <?php echo $message; ?>
            <form id="cfp-form-<?php echo esc_attr( $form_id ); ?>" class="cfp-form" method="post">
                <div class="cfp-field">
                    <label for="cfp-name-<?php echo esc_attr( $form_id ); ?>"><?php _e( 'Name', 'contact-form-pro' ); ?> <span class="required">*</span></label>
                    <input type="text" id="cfp-name-<?php echo esc_attr( $form_id ); ?>" name="cfp_name" required>
                </div>
                <div class="cfp-field">
                    <label for="cfp-email-<?php echo esc_attr( $form_id ); ?>"><?php _e( 'Email', 'contact-form-pro' ); ?> <span class="required">*</span></label>
                    <input type="email" id="cfp-email-<?php echo esc_attr( $form_id ); ?>" name="cfp_email" required>
                </div>
                <div class="cfp-field">
                    <label for="cfp-subject-<?php echo esc_attr( $form_id ); ?>"><?php _e( 'Subject', 'contact-form-pro' ); ?> <span class="required">*</span></label>
                    <input type="text" id="cfp-subject-<?php echo esc_attr( $form_id ); ?>" name="cfp_subject" required>
                </div>
                <div class="cfp-field">
                    <label for="cfp-message-<?php echo esc_attr( $form_id ); ?>"><?php _e( 'Message', 'contact-form-pro' ); ?> <span class="required">*</span></label>
                    <textarea id="cfp-message-<?php echo esc_attr( $form_id ); ?>" name="cfp_message" rows="6" required></textarea>
                </div>
                <input type="hidden" name="cfp_form_id" value="<?php echo esc_attr( $form_id ); ?>">
                <input type="hidden" name="action" value="cfp_submit_form">
                <?php wp_nonce_field( 'cfp_submit_' . $form_id, 'cfp_nonce' ); ?>
                <p class="cfp-submit-wrapper">
                    <input type="submit" name="cfp_submit" value="<?php _e( 'Send Message', 'contact-form-pro' ); ?>">
                </p>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }
}