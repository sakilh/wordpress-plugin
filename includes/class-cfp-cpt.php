<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CFP_CPT {

    public function __construct() {
        add_action( 'init', [ $this, 'register_cpts' ] );
    }

    public function register_cpts() {

        // CPT for Forms
        $labels_form = [
            'name'          => _x( 'Forms', 'Post type general name', 'contact-form-pro' ),
            'singular_name' => _x( 'Form', 'Post type singular name', 'contact-form-pro' ),
            'menu_name'     => _x( 'Forms', 'Admin Menu text', 'contact-form-pro' ),
            'add_new'       => __( 'Add New', 'contact-form-pro' ),
            'edit_item'     => __( 'Edit Form', 'contact-form-pro' ),
        ];
        $args_form = [
            'label'         => __( 'Forms', 'contact-form-pro' ),
            'labels'        => $labels_form,
            'public'        => true,
            'has_archive'   => false,
            'menu_icon'     => 'dashicons-feedback',
            'supports'      => [ 'title' ],
            'show_in_menu'  => false, // We will create a custom menu.
        ];
        register_post_type( 'cfp_form', $args_form );

        // CPT for Submissions
        $labels_submission = [
            'name'          => _x( 'Submissions', 'Post type general name', 'contact-form-pro' ),
            'singular_name' => _x( 'Submission', 'Post type singular name', 'contact-form-pro' ),
            'menu_name'     => _x( 'Submissions', 'Admin Menu text', 'contact-form-pro' ),
            'edit_item'     => __( 'View Submission', 'contact-form-pro' ),
        ];
        $args_submission = [
            'label'         => __( 'Submissions', 'contact-form-pro' ),
            'labels'        => $labels_submission,
            'public'        => false, // Submissions are not public
            'has_archive'   => false,
            'menu_icon'     => 'dashicons-email-alt',
            'supports'      => [ 'title' ], // Title will be auto-generated
            'show_in_menu'  => false, // We will create a custom menu.
            'capabilities'  => [
                'create_posts' => 'do_not_allow', // Disables "Add New" button
            ],
            'map_meta_cap'  => true, // Needed for capabilities to work
        ];
        register_post_type( 'cfp_submission', $args_submission );
    }
}