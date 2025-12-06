<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CFP_Export {

    public function export_submissions_to_csv() {
        $filename = 'submissions-' . date( 'Y-m-d' ) . '.csv';

        header( 'Content-Type: text/csv' );
        header( 'Content-Disposition: attachment;filename="' . $filename . '"' );
        header( 'Cache-Control: max-age=0' );
        header( 'Pragma: public' );

        $file = fopen( 'php://output', 'w' );

        // CSV Header
        fputcsv( $file, [ 'Submission Title', 'Name', 'Email', 'Subject', 'Message', 'Form Title', 'Date' ] );

        // Get all submissions
        $args = [
            'post_type'      => 'cfp_submission',
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];

        // Apply filter if set
        if ( ! empty( $_GET['form_filter'] ) && $_GET['form_filter'] !== 'all' ) {
            $args['meta_query'] = [
                [
                    'key'   => '_cfp_form_id',
                    'value' => intval( $_GET['form_filter'] ),
                ],
            ];
        }

        $submissions = get_posts( $args );

        if ( $submissions ) {
            foreach ( $submissions as $submission ) {
                $form_id = get_post_meta( $submission->ID, '_cfp_form_id', true );
                $form_title = $form_id ? get_the_title( $form_id ) : 'N/A';

                $row = [
                    $submission->post_title,
                    get_post_meta( $submission->ID, '_cfp_name', true ),
                    get_post_meta( $submission->ID, '_cfp_email', true ),
                    get_post_meta( $submission->ID, '_cfp_subject', true ),
                    get_post_meta( $submission->ID, '_cfp_message', true ),
                    $form_title,
                    $submission->post_date,
                ];
                fputcsv( $file, $row );
            }
        }

        fclose( $file );
        exit;
    }
}