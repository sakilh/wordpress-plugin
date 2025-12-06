<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Load the WP_List_Table class if it doesn't exist
if ( ! class_exists( 'WP_List_Table' ) ) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class CFP_Submissions_List_Table extends WP_List_Table {

    public function __construct() {
        parent::__construct( [
            'singular' => __( 'Submission', 'contact-form-pro' ),
            'plural'   => __( 'Submissions', 'contact-form-pro' ),
            'ajax'     => false,
        ] );
    }

    public function get_columns() {
        return [
            'cb'      => '<input type="checkbox" />',
            'title'   => __( 'Submission', 'contact-form-pro' ),
            'name'    => __( 'Name', 'contact-form-pro' ),
            'email'   => __( 'Email', 'contact-form-pro' ),
            'subject' => __( 'Subject', 'contact-form-pro' ),
            'form'    => __( 'Form', 'contact-form-pro' ),
            'date'    => __( 'Date', 'contact-form-pro' ),
        ];
    }

    public function get_sortable_columns() {
        return [
            'date' => [ 'date', true ],
            'title' => [ 'title', false ],
        ];
    }

    protected function column_default( $item, $column_name ) {
        switch ( $column_name ) {
            case 'name':
                return get_post_meta( $item->ID, '_cfp_name', true );
            case 'email':
                return get_post_meta( $item->ID, '_cfp_email', true );
            case 'subject':
                return get_post_meta( $item->ID, '_cfp_subject', true );
            case 'form':
                $form_id = get_post_meta( $item->ID, '_cfp_form_id', true );
                return $form_id ? '<a href="' . get_edit_post_link( $form_id ) . '">' . get_the_title( $form_id ) . '</a>' : 'N/A';
            default:
                return print_r( $item, true ); // Show the whole array for troubleshooting purposes
        }
    }

    public function column_title( $item ) {
        $title = '<strong>' . $item->post_title . '</strong>';
        $actions = [
            'view' => sprintf( '<a href="%s">%s</a>', get_edit_post_link( $item->ID ), __( 'View Details', 'contact-form-pro' ) ),
        ];
        return $title . $this->row_actions( $actions );
    }

    public function column_date( $item ) {
        $post = get_post( $item->ID );
        return $post->post_date;
    }

    public function column_cb( $item ) {
        return sprintf( '<input type="checkbox" name="submission[]" value="%s" />', $item->ID );
    }

    protected function get_views() {
        $base_url = admin_url( 'admin.php?page=cfp-submissions' );
        
        $all_url = add_query_arg( 'form_filter', 'all', $base_url );
        $all_count = $this->get_total_submissions();
        $current = isset($_GET['form_filter']) ? sanitize_text_field($_GET['form_filter']) : 'all';

        $views = [
            'all' => sprintf(
                '<a href="%s"%s>%s <span class="count">(%d)</span></a>',
                $all_url,
                $current === 'all' ? ' class="current"' : '',
                __( 'All', 'contact-form-pro' ),
                $all_count
            ),
        ];

        $forms = get_posts( [ 'post_type' => 'cfp_form', 'posts_per_page' => -1 ] );
        foreach ($forms as $form) {
            $form_url = add_query_arg( 'form_filter', $form->ID, $base_url );
            $form_count = $this->get_total_submissions($form->ID);
            $views[$form->ID] = sprintf(
                '<a href="%s"%s>%s <span class="count">(%d)</span></a>',
                $form_url,
                $current == $form->ID ? ' class="current"' : '',
                esc_html($form->post_title),
                $form_count
            );
        }
        return $views;
    }

    public function prepare_items() {
        $columns  = $this->get_columns();
        $hidden   = [];
        $sortable = $this->get_sortable_columns();
        $this->_column_headers = [ $columns, $hidden, $sortable ];

        $per_page     = $this->get_items_per_page( 'submissions_per_page', 20 );
        $current_page = $this->get_pagenum();
        $offset       = ( $current_page - 1 ) * $per_page;

        $args = [
            'post_type'      => 'cfp_submission',
            'posts_per_page' => $per_page,
            'offset'         => $offset,
            'orderby'        => isset( $_REQUEST['orderby'] ) ? sanitize_sql_orderby( $_REQUEST['orderby'] ) : 'date',
            'order'          => isset( $_REQUEST['order'] ) ? strtoupper( $_REQUEST['order'] ) : 'DESC',
        ];

        // Search
        if ( ! empty( $_REQUEST['s'] ) ) {
            $args['s'] = sanitize_text_field( $_REQUEST['s'] );
        }

        // Filter by form
        if ( ! empty( $_REQUEST['form_filter'] ) && $_REQUEST['form_filter'] !== 'all' ) {
            $args['meta_query'] = [
                [
                    'key'   => '_cfp_form_id',
                    'value' => intval( $_REQUEST['form_filter'] ),
                ],
            ];
        }

        $query = new WP_Query( $args );

        $this->items = $query->posts;

        $total_items = $query->found_posts;
        $this->set_pagination_args( [
            'total_items' => $total_items,
            'per_page'    => $per_page,
            'total_pages' => ceil( $total_items / $per_page ),
        ] );
    }

    private function get_total_submissions($form_id = null) {
        $args = ['post_type' => 'cfp_submission', 'posts_per_page' => -1];
        if ($form_id) {
            $args['meta_query'] = [
                [
                    'key'   => '_cfp_form_id',
                    'value' => $form_id,
                ],
            ];
        }
        $query = new WP_Query($args);
        return $query->found_posts;
    }
}