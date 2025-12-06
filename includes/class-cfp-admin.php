<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CFP_Admin {

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'add_admin_menus' ] );
    }

    public function add_admin_menus() {
        // Top-level menu for Submissions
        add_menu_page(
            __( 'Contact Form Pro', 'contact-form-pro' ),
            __( 'Contact Form Pro', 'contact-form-pro' ),
            'manage_options',
            'cfp-submissions',
            [ $this, 'render_submissions_page' ],
            'dashicons-email-alt',
            25
        );

        // Submenu for Forms (links to default CPT list)
        add_submenu_page(
            'cfp-submissions',
            __( 'All Forms', 'contact-form-pro' ),
            __( 'All Forms', 'contact-form-pro' ),
            'manage_options',
            'edit.php?post_type=cfp_form'
        );
        
        // Submenu for Add New Form (links to default CPT add new page)
        add_submenu_page(
            'cfp-submissions',
            __( 'Add New Form', 'contact-form-pro' ),
            __( 'Add New Form', 'contact-form-pro' ),
            'manage_options',
            'post-new.php?post_type=cfp_form'
        );
    }

    public function render_submissions_page() {
        // Handle CSV export before rendering the page
        if ( isset( $_POST['cfp_action'] ) && $_POST['cfp_action'] === 'export_csv' ) {
            check_admin_referer( 'cfp_export_nonce' );
            $exporter = new CFP_Export();
            $exporter->export_submissions_to_csv();
        }

        // Create an instance of our list table class
        $submission_list_table = new CFP_Submissions_List_Table();
        $submission_list_table->prepare_items();

        ?>
        <div class="wrap">
            <h1><?php _e( 'Form Submissions', 'contact-form-pro' ); ?></h1>
            
            <form method="post">
                <input type="hidden" name="cfp_action" value="export_csv">
                <?php wp_nonce_field( 'cfp_export_nonce' ); ?>
                <?php submit_button( __( 'Export to CSV', 'contact-form-pro' ), 'secondary', 'submit', false ); ?>
            </form>
            
            <form method="get">
                <input type="hidden" name="page" value="<?php echo esc_attr( $_REQUEST['page'] ); ?>">
                <?php
                $submission_list_table->search_box( __( 'Search Submissions', 'contact-form-pro' ), 'submission' );
                $submission_list_table->display();
                ?>
            </form>
        </div>
        <?php
    }
}