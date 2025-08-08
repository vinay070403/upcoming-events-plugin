<?php
/*
Plugin Name: Custom Events
Plugin URI:  https://find-my-blogs.com
Description: Manage and display custom events in WordPress.
Version:     1.0
Author:      Vinay Chavada
Author URI:  https://find-my-blogs.com
License:     GPL2
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: custom-events
*/

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register Event Custom Post Type
 */
function ce_register_event_cpt() {
    $labels = array(
        'name'               => __( 'Events', 'custom-events' ),
        'singular_name'      => __( 'Event', 'custom-events' ),
        'menu_name'          => __( 'Events', 'custom-events' ),
        'name_admin_bar'     => __( 'Event', 'custom-events' ),
        'add_new'            => __( 'Add New', 'custom-events' ),
        'add_new_item'       => __( 'Add New Event', 'custom-events' ),
        'new_item'           => __( 'New Event', 'custom-events' ),
        'edit_item'          => __( 'Edit Event', 'custom-events' ),
        'view_item'          => __( 'View Event', 'custom-events' ),
        'all_items'          => __( 'All Events', 'custom-events' ),
        'search_items'       => __( 'Search Events', 'custom-events' ),
        'parent_item_colon'  => __( 'Parent Events:', 'custom-events' ),
        'not_found'          => __( 'No events found.', 'custom-events' ),
        'not_found_in_trash' => __( 'No events found in Trash.', 'custom-events' )
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'event' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'show_in_rest'        => true,
    );

    register_post_type( 'event', $args );
}
add_action( 'init', 'ce_register_event_cpt' );

// Expose meta to REST API
function ce_register_meta_fields() {
    register_meta( 'post', '_ce_event_date', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ] );

    register_meta( 'post', '_ce_event_venue', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ] );

    register_meta( 'post', '_ce_event_link', [
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ] );
}
add_action( 'init', 'ce_register_meta_fields' );


/**
 * Add Custom Fields Meta Box
 */
function ce_add_event_meta_boxes() {
    add_meta_box(
        'ce_event_details',
        'Event Details',
        'ce_event_meta_box_callback',
        'event',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'ce_add_event_meta_boxes' );

/**
 * Meta Box HTML
 */
function ce_event_meta_box_callback( $post ) {
    // Retrieve current values
    $event_date  = get_post_meta( $post->ID, '_ce_event_date', true );
    $event_venue = get_post_meta( $post->ID, '_ce_event_venue', true );
    $event_link  = get_post_meta( $post->ID, '_ce_event_link', true );

    // Add nonce for security
    wp_nonce_field( 'ce_save_event_details', 'ce_event_nonce' );
    ?>
    <p>
        <label for="ce_event_date"><strong>Event Date:</strong></label><br>
        <input type="date" id="ce_event_date" name="ce_event_date" value="<?php echo esc_attr( $event_date ); ?>" style="width:100%;">
    </p>
    <p>
        <label for="ce_event_venue"><strong>Event Venue:</strong></label><br>
        <input type="text" id="ce_event_venue" name="ce_event_venue" value="<?php echo esc_attr( $event_venue ); ?>" style="width:100%;">
    </p>
    <p>
        <label for="ce_event_link"><strong>Registration Link:</strong></label><br>
        <input type="url" id="ce_event_link" name="ce_event_link" value="<?php echo esc_attr( $event_link ); ?>" style="width:100%;">
    </p>
    <?php
}

/**
 * Save Meta Box Data
 */
function ce_save_event_details( $post_id ) {
    // Check if our nonce is set.
    if ( ! isset( $_POST['ce_event_nonce'] ) ) {
        return;
    }

    // Verify nonce
    if ( ! wp_verify_nonce( $_POST['ce_event_nonce'], 'ce_save_event_details' ) ) {
        return;
    }

    // Check autosave
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    // Check permissions
    if ( isset( $_POST['post_type'] ) && 'event' === $_POST['post_type'] ) {
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }
    }

    // Save Event Date
    if ( isset( $_POST['ce_event_date'] ) ) {
        update_post_meta( $post_id, '_ce_event_date', sanitize_text_field( $_POST['ce_event_date'] ) );
    }

    // Save Event Venue
    if ( isset( $_POST['ce_event_venue'] ) ) {
        update_post_meta( $post_id, '_ce_event_venue', sanitize_text_field( $_POST['ce_event_venue'] ) );
    }

    // Save Registration Link
    if ( isset( $_POST['ce_event_link'] ) ) {
        update_post_meta( $post_id, '_ce_event_link', esc_url_raw( $_POST['ce_event_link'] ) );
    }
}
add_action( 'save_post', 'ce_save_event_details' );


function ce_display_upcoming_events( $atts ) {
    ob_start();

    $atts = shortcode_atts( [
        'limit' => 5
    ], $atts );

    $today = date('Y-m-d');

    $args = [
        'post_type'      => 'event',
        'posts_per_page' => intval( $atts['limit'] ),
        'meta_key'       => '_ce_event_date',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
        'meta_query'     => [
            [
                'key'     => '_ce_event_date',
                'value'   => $today,
                'compare' => '>=',
                'type'    => 'DATE'
            ]
        ]
    ];

    $events = new WP_Query( $args );

    if ( $events->have_posts() ) {
        echo '<ul class="upcoming-events">';
        while ( $events->have_posts() ) {
        
            $events->the_post();
            $date  = get_post_meta( get_the_ID(), '_ce_event_date', true );
            $venue = get_post_meta( get_the_ID(), '_ce_event_venue', true );
            echo '<li><strong>' . esc_html( get_the_title() ) . '</strong> - ' . esc_html( $date ) . ' @ ' . esc_html( $venue ) . '</li>';
        }
        echo '</ul>';
    } else {
        echo '<p>No upcoming events found.</p>';
    }

    wp_reset_postdata();

    return ob_get_clean();
}
add_shortcode( 'upcoming_events', 'ce_display_upcoming_events' );


function ce_register_blocks() {
    register_block_type( __DIR__ . '/upcoming-events/build' );
}
add_action( 'init', 'ce_register_blocks' );
