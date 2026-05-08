<?php
/**
 * Munnar Galaxy Homestay — functions.php
 * Theme setup, asset enqueuing, custom post types, image sizes,
 * and WordPress Customizer options for all editable content.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ═══════════════════════════════════════════════
   1. THEME SETUP
═══════════════════════════════════════════════ */
function munnar_setup() {
    load_theme_textdomain( 'munnar-galaxy', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form','comment-form','comment-list','gallery','caption','style','script' ] );
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 250,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Image sizes for rooms, gallery, hero
    add_image_size( 'munnar-hero',      1920, 1080, true );
    add_image_size( 'munnar-room',       700,  500, true );
    add_image_size( 'munnar-gallery',    800,  600, true );
    add_image_size( 'munnar-gallery-sq', 600,  600, true );
    add_image_size( 'munnar-blog',       800,  500, true );
    add_image_size( 'munnar-activity',   800,  560, true );
    add_image_size( 'munnar-thumb',      400,  300, true );

    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'munnar-galaxy' ),
    ] );
}
add_action( 'after_setup_theme', 'munnar_setup' );

/* ═══════════════════════════════════════════════
   2. ENQUEUE ASSETS
═══════════════════════════════════════════════ */
function munnar_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'munnar-fonts',
        'https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500;600&display=swap',
        [], null
    );

    // Main stylesheet
    wp_enqueue_style( 'munnar-main', get_template_directory_uri() . '/assets/css/main.css', ['munnar-fonts'], '1.0.0' );

    // EmailJS
    wp_enqueue_script( 'emailjs', 'https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js', [], null, false );

    // Main JS
    wp_enqueue_script( 'munnar-main', get_template_directory_uri() . '/assets/js/main.js', ['emailjs'], '1.0.0', true );

    // Pass PHP settings to JS
    wp_localize_script( 'munnar-main', 'munnarSettings', [
        'emailjsPublicKey'  => get_theme_mod( 'emailjs_public_key', '' ),
        'emailjsServiceId'  => get_theme_mod( 'emailjs_service_id', '' ),
        'emailjsTemplateId' => get_theme_mod( 'emailjs_template_id', '' ),
        'toEmail'           => get_theme_mod( 'contact_email', 'info@munnargalaxy.com' ),
        'whatsappLink'      => get_theme_mod( 'whatsapp_link', 'https://wa.me/917306260197' ),
        'ajaxUrl'           => admin_url( 'admin-ajax.php' ),
    ] );
}
add_action( 'wp_enqueue_scripts', 'munnar_enqueue_assets' );

/* ═══════════════════════════════════════════════
   3. CUSTOM POST TYPES
═══════════════════════════════════════════════ */

// Rooms
function munnar_register_cpt_rooms() {
    register_post_type( 'room', [
        'labels' => [
            'name'               => __( 'Rooms', 'munnar-galaxy' ),
            'singular_name'      => __( 'Room', 'munnar-galaxy' ),
            'add_new_item'       => __( 'Add New Room', 'munnar-galaxy' ),
            'edit_item'          => __( 'Edit Room', 'munnar-galaxy' ),
        ],
        'public'             => true,
        'has_archive'        => false,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-admin-home',
        'supports'           => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
        'rewrite'            => [ 'slug' => 'rooms' ],
    ] );
}
add_action( 'init', 'munnar_register_cpt_rooms' );

// Gallery Images
function munnar_register_cpt_gallery() {
    register_post_type( 'gallery_image', [
        'labels' => [
            'name'          => __( 'Gallery', 'munnar-galaxy' ),
            'singular_name' => __( 'Gallery Image', 'munnar-galaxy' ),
            'add_new_item'  => __( 'Add Gallery Image', 'munnar-galaxy' ),
            'edit_item'     => __( 'Edit Gallery Image', 'munnar-galaxy' ),
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-format-gallery',
        'supports'     => [ 'title', 'thumbnail', 'custom-fields' ],
    ] );

    // Gallery categories
    register_taxonomy( 'gallery_cat', 'gallery_image', [
        'labels'       => [ 'name' => 'Gallery Categories', 'singular_name' => 'Category' ],
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => false,
    ] );
}
add_action( 'init', 'munnar_register_cpt_gallery' );

// Activities
function munnar_register_cpt_activities() {
    register_post_type( 'activity', [
        'labels' => [
            'name'          => __( 'Activities', 'munnar-galaxy' ),
            'singular_name' => __( 'Activity', 'munnar-galaxy' ),
            'add_new_item'  => __( 'Add New Activity', 'munnar-galaxy' ),
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-palmtree',
        'supports'     => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
    ] );
}
add_action( 'init', 'munnar_register_cpt_activities' );

// Blog / Travel Journal
// Uses the default 'post' post type — no registration needed.

/* ═══════════════════════════════════════════════
   4. CUSTOM META BOXES — ROOMS
═══════════════════════════════════════════════ */
function munnar_room_meta_boxes() {
    add_meta_box( 'room_details', 'Room Details & Pricing', 'munnar_room_meta_cb', 'room', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'munnar_room_meta_boxes' );

function munnar_room_meta_cb( $post ) {
    wp_nonce_field( 'munnar_room_meta', 'munnar_room_nonce' );
    $fields = [
        '_room_type'    => [ 'label' => 'Room Type (e.g. Signature Room)', 'type' => 'text' ],
        '_room_price'   => [ 'label' => 'Price per Night (e.g. ₹4,500)',   'type' => 'text' ],
        '_room_amenities' => [ 'label' => 'Amenities (comma-separated)',   'type' => 'text' ],
        '_room_guests'  => [ 'label' => 'Max Guests',                      'type' => 'number' ],
        '_room_size'    => [ 'label' => 'Room Size (e.g. 32 sqm)',         'type' => 'text' ],
        '_room_gallery' => [ 'label' => 'Additional Image URLs (one per line)', 'type' => 'textarea' ],
    ];
    foreach ( $fields as $key => $field ) {
        $val = get_post_meta( $post->ID, $key, true );
        echo '<p><label><strong>' . esc_html( $field['label'] ) . '</strong></label><br>';
        if ( $field['type'] === 'textarea' ) {
            echo '<textarea name="' . esc_attr( $key ) . '" rows="4" style="width:100%;">' . esc_textarea( $val ) . '</textarea>';
        } else {
            echo '<input type="' . esc_attr( $field['type'] ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '" style="width:100%;">';
        }
        echo '</p>';
    }
}

function munnar_room_meta_save( $post_id ) {
    if ( ! isset( $_POST['munnar_room_nonce'] ) || ! wp_verify_nonce( $_POST['munnar_room_nonce'], 'munnar_room_meta' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $fields = [ '_room_type', '_room_price', '_room_amenities', '_room_guests', '_room_size', '_room_gallery' ];
    foreach ( $fields as $key ) {
        if ( isset( $_POST[ $key ] ) ) {
            update_post_meta( $post_id, $key, sanitize_textarea_field( $_POST[ $key ] ) );
        }
    }
}
add_action( 'save_post_room', 'munnar_room_meta_save' );

/* ═══════════════════════════════════════════════
   5. CUSTOM META BOXES — GALLERY
═══════════════════════════════════════════════ */
function munnar_gallery_meta_boxes() {
    add_meta_box( 'gallery_details', 'Gallery Image Details', 'munnar_gallery_meta_cb', 'gallery_image', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'munnar_gallery_meta_boxes' );

function munnar_gallery_meta_cb( $post ) {
    wp_nonce_field( 'munnar_gallery_meta', 'munnar_gallery_nonce' );
    $cat = get_post_meta( $post->ID, '_gallery_cat', true );
    $order = get_post_meta( $post->ID, '_gallery_order', true );
    echo '<p><label><strong>Category</strong></label><br>
    <select name="_gallery_cat" style="width:100%;">
        <option value="rooms"' . selected( $cat, 'rooms', false ) . '>Rooms</option>
        <option value="nature"' . selected( $cat, 'nature', false ) . '>Nature & Views</option>
        <option value="food"' . selected( $cat, 'food', false ) . '>Food & Dining</option>
        <option value="activities"' . selected( $cat, 'activities', false ) . '>Activities</option>
        <option value="property"' . selected( $cat, 'property', false ) . '>Property</option>
    </select></p>';
    echo '<p><label><strong>Display Order</strong></label><br>
    <input type="number" name="_gallery_order" value="' . esc_attr( $order ) . '" style="width:100px;"></p>';
}

function munnar_gallery_meta_save( $post_id ) {
    if ( ! isset( $_POST['munnar_gallery_nonce'] ) || ! wp_verify_nonce( $_POST['munnar_gallery_nonce'], 'munnar_gallery_meta' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;
    if ( isset( $_POST['_gallery_cat'] ) )   update_post_meta( $post_id, '_gallery_cat',   sanitize_text_field( $_POST['_gallery_cat'] ) );
    if ( isset( $_POST['_gallery_order'] ) ) update_post_meta( $post_id, '_gallery_order', absint( $_POST['_gallery_order'] ) );
}
add_action( 'save_post_gallery_image', 'munnar_gallery_meta_save' );

/* ═══════════════════════════════════════════════
   6. WORDPRESS CUSTOMIZER — SITE SETTINGS
═══════════════════════════════════════════════ */
function munnar_customizer( $wp_customize ) {

    /* ── HERO SECTION ── */
    $wp_customize->add_section( 'munnar_hero', [ 'title' => '🏔 Hero Slider', 'priority' => 30 ] );
    for ( $i = 1; $i <= 5; $i++ ) {
        $wp_customize->add_setting( "hero_slide_{$i}_image", [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "hero_slide_{$i}_image", [
            'label'   => "Hero Slide {$i} Image",
            'section' => 'munnar_hero',
        ] ) );
        $wp_customize->add_setting( "hero_slide_{$i}_caption", [ 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( "hero_slide_{$i}_caption", [
            'label'   => "Slide {$i} Caption",
            'section' => 'munnar_hero',
            'type'    => 'text',
        ] );
    }
    $wp_customize->add_setting( 'hero_title_line1',   [ 'default' => 'Munnar', 'sanitize_callback' => 'sanitize_text_field' ] );
    $wp_customize->add_control( 'hero_title_line1',   [ 'label' => 'Hero Title Line 1', 'section' => 'munnar_hero', 'type' => 'text' ] );
    $wp_customize->add_setting( 'hero_title_line2',   [ 'default' => 'Galaxy', 'sanitize_callback' => 'sanitize_text_field' ] );
    $wp_customize->add_control( 'hero_title_line2',   [ 'label' => 'Hero Title Line 2 (italic gold)', 'section' => 'munnar_hero', 'type' => 'text' ] );
    $wp_customize->add_setting( 'hero_subtitle',      [ 'default' => 'Munnar · Kerala · India', 'sanitize_callback' => 'sanitize_text_field' ] );
    $wp_customize->add_control( 'hero_subtitle',      [ 'label' => 'Hero Subtitle', 'section' => 'munnar_hero', 'type' => 'text' ] );

    /* ── ABOUT SECTION ── */
    $wp_customize->add_section( 'munnar_about', [ 'title' => '🌿 About Section', 'priority' => 35 ] );
    $wp_customize->add_setting( 'about_main_image',   [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'about_main_image', [
        'label' => 'About Main Image', 'section' => 'munnar_about',
    ] ) );
    $wp_customize->add_setting( 'about_accent_image', [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'about_accent_image', [
        'label' => 'About Accent Image (small overlay)', 'section' => 'munnar_about',
    ] ) );
    $wp_customize->add_setting( 'about_years', [ 'default' => '15+', 'sanitize_callback' => 'sanitize_text_field' ] );
    $wp_customize->add_control( 'about_years', [ 'label' => 'Years Badge Text', 'section' => 'munnar_about', 'type' => 'text' ] );
    $wp_customize->add_setting( 'about_p1', [ 'default' => 'Munnar Galaxy Homestay was born from a simple dream…', 'sanitize_callback' => 'wp_kses_post' ] );
    $wp_customize->add_control( 'about_p1', [ 'label' => 'About Paragraph 1', 'section' => 'munnar_about', 'type' => 'textarea' ] );
    $wp_customize->add_setting( 'about_p2', [ 'default' => '', 'sanitize_callback' => 'wp_kses_post' ] );
    $wp_customize->add_control( 'about_p2', [ 'label' => 'About Paragraph 2', 'section' => 'munnar_about', 'type' => 'textarea' ] );
    $wp_customize->add_setting( 'about_p3', [ 'default' => '', 'sanitize_callback' => 'wp_kses_post' ] );
    $wp_customize->add_control( 'about_p3', [ 'label' => 'About Paragraph 3', 'section' => 'munnar_about', 'type' => 'textarea' ] );

    /* ── CONTACT & SOCIAL ── */
    $wp_customize->add_section( 'munnar_contact', [ 'title' => '📞 Contact & Social', 'priority' => 40 ] );
    foreach ( [
        'contact_phone'    => 'Phone Number',
        'contact_email'    => 'Email Address',
        'contact_address'  => 'Address',
        'whatsapp_link'    => 'WhatsApp Link',
        'social_instagram' => 'Instagram URL',
        'social_facebook'  => 'Facebook URL',
        'social_youtube'   => 'YouTube URL',
        'maps_embed_url'   => 'Google Maps Embed URL',
    ] as $key => $label ) {
        $wp_customize->add_setting( $key, [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 'munnar_contact', 'type' => 'text' ] );
    }

    /* ── EMAILJS SETTINGS ── */
    $wp_customize->add_section( 'munnar_emailjs', [ 'title' => '✉️ EmailJS Settings', 'priority' => 45 ] );
    foreach ( [
        'emailjs_public_key'  => 'EmailJS Public Key',
        'emailjs_service_id'  => 'EmailJS Service ID',
        'emailjs_template_id' => 'EmailJS Template ID',
    ] as $key => $label ) {
        $wp_customize->add_setting( $key, [ 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 'munnar_emailjs', 'type' => 'text' ] );
    }

    /* ── ACTIVITY PAGE HERO IMAGE ── */
    $wp_customize->add_section( 'munnar_activity', [ 'title' => '🥾 Activity Page', 'priority' => 50 ] );
    $wp_customize->add_setting( 'activity_hero_image', [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'activity_hero_image', [
        'label' => 'Activity Page Hero Image', 'section' => 'munnar_activity',
    ] ) );
    $wp_customize->add_setting( 'places_hero_image', [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'places_hero_image', [
        'label' => 'Explore Page Hero Image', 'section' => 'munnar_activity',
    ] ) );
}
add_action( 'customize_register', 'munnar_customizer' );

/* ═══════════════════════════════════════════════
   7. AJAX — ENQUIRY FORM (server-side fallback)
═══════════════════════════════════════════════ */
function munnar_handle_enquiry() {
    check_ajax_referer( 'munnar_enquiry', 'nonce' );
    $name    = sanitize_text_field( $_POST['from_name'] ?? '' );
    $email   = sanitize_email( $_POST['from_email'] ?? '' );
    $phone   = sanitize_text_field( $_POST['phone'] ?? '' );
    $checkin = sanitize_text_field( $_POST['checkin'] ?? '' );
    $checkout= sanitize_text_field( $_POST['checkout'] ?? '' );
    $room    = sanitize_text_field( $_POST['room'] ?? '' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );
    $to      = get_theme_mod( 'contact_email', 'info@munnargalaxy.com' );

    $subject = "New Enquiry from {$name} — Munnar Galaxy";
    $body    = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nCheck-in: {$checkin}\nCheck-out: {$checkout}\nRoom: {$room}\n\nMessage:\n{$message}";
    $headers = [ "Reply-To: {$name} <{$email}>" ];

    $sent = wp_mail( $to, $subject, $body, $headers );
    wp_send_json( $sent ? [ 'success' => true ] : [ 'success' => false ] );
}
add_action( 'wp_ajax_munnar_enquiry',        'munnar_handle_enquiry' );
add_action( 'wp_ajax_nopriv_munnar_enquiry', 'munnar_handle_enquiry' );

/* ═══════════════════════════════════════════════
   8. ADMIN — MEDIA UPLOAD HELPER PAGE
═══════════════════════════════════════════════ */
function munnar_admin_menu() {
    add_menu_page(
        'Munnar Galaxy — Image Manager',
        '🖼 Image Manager',
        'upload_files',
        'munnar-image-manager',
        'munnar_image_manager_page',
        'dashicons-format-image',
        3
    );
}
add_action( 'admin_menu', 'munnar_admin_menu' );

function munnar_image_manager_page() {
    $sections = [
        'Hero Slider Images'    => 'Upload images for the homepage hero slider (recommended: 1920×1080px, landscape). Go to <strong>Appearance → Customize → 🏔 Hero Slider</strong> to set each slide.',
        'About Section Images'  => 'Upload the main about image (480px tall recommended) and the small accent image (200×200px). Go to <strong>Appearance → Customize → 🌿 About Section</strong>.',
        'Room Images'           => 'Upload room images via <strong>Rooms → Add New Room</strong> and set the Featured Image. Additional room gallery images can be added in the Room Details meta box.',
        'Gallery Images'        => 'Add images via <strong>Gallery → Add Gallery Image</strong>. Set the Featured Image, choose a category (Rooms / Nature / Food / Activities / Property), and set display order.',
        'Activity Page Hero'    => 'Go to <strong>Appearance → Customize → 🥾 Activity Page</strong> to set the hero background for Activities and the Explore page.',
        'Blog Post Images'      => 'Set the Featured Image on each <strong>Post</strong> to use it as the blog card thumbnail.',
    ];
    echo '<div class="wrap"><h1>🖼 Munnar Galaxy — Image Manager</h1>';
    echo '<p>This panel guides you on where to upload each type of image for your website. All images are managed through the standard WordPress Media Library.</p>';
    echo '<a href="' . esc_url( admin_url('media-new.php') ) . '" class="button button-primary" style="margin-bottom:20px;">⬆ Upload New Images to Media Library</a>';
    echo '<table class="widefat striped"><thead><tr><th>Section</th><th>Instructions</th></tr></thead><tbody>';
    foreach ( $sections as $section => $instruction ) {
        echo '<tr><td><strong>' . esc_html( $section ) . '</strong></td><td>' . wp_kses_post( $instruction ) . '</td></tr>';
    }
    echo '</tbody></table>';
    echo '<hr><h2>Quick Links</h2><ul>';
    echo '<li><a href="' . admin_url('upload.php') . '">📁 Media Library</a></li>';
    echo '<li><a href="' . admin_url('media-new.php') . '">⬆ Upload New Image</a></li>';
    echo '<li><a href="' . admin_url('customize.php') . '">🎨 Theme Customizer (Hero, About, Contact Images)</a></li>';
    echo '<li><a href="' . admin_url('edit.php?post_type=room') . '">🛏 Manage Rooms</a></li>';
    echo '<li><a href="' . admin_url('edit.php?post_type=gallery_image') . '">🖼 Manage Gallery</a></li>';
    echo '<li><a href="' . admin_url('edit.php') . '">📝 Blog Posts</a></li>';
    echo '</ul></div>';
}

/* ═══════════════════════════════════════════════
   9. HELPER FUNCTIONS
═══════════════════════════════════════════════ */

/** Return customizer image or a placeholder */
function munnar_img( $key, $fallback = '' ) {
    $url = get_theme_mod( $key, $fallback );
    return esc_url( $url );
}

/** Get all active hero slides */
function munnar_get_hero_slides() {
    $slides = [];
    for ( $i = 1; $i <= 5; $i++ ) {
        $img = get_theme_mod( "hero_slide_{$i}_image", '' );
        if ( $img ) {
            $slides[] = [
                'image'   => esc_url( $img ),
                'caption' => get_theme_mod( "hero_slide_{$i}_caption", '' ),
            ];
        }
    }
    // Fallback slides if none set
    if ( empty( $slides ) ) {
        $slides = [
            [ 'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1920&q=80', 'caption' => 'Mist & Mountains' ],
            [ 'image' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=1920&q=80', 'caption' => 'Tea Garden Trails' ],
            [ 'image' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1920&q=80', 'caption' => 'Highland Retreat' ],
        ];
    }
    return $slides;
}

/** Get rooms from CPT or return static fallback */
function munnar_get_rooms() {
    $query = new WP_Query( [ 'post_type' => 'room', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ] );
    if ( $query->have_posts() ) return $query;
    return null;
}

/** Render amenity tags from comma-separated string */
function munnar_amenity_tags( $str ) {
    $tags = array_filter( array_map( 'trim', explode( ',', $str ) ) );
    $out  = '';
    foreach ( $tags as $tag ) {
        $out .= '<span class="amenity-tag">' . esc_html( $tag ) . '</span>';
    }
    return $out;
}

/** Get gallery images from CPT, optionally filtered by category */
function munnar_get_gallery( $cat = '' ) {
    $meta = $cat ? [ [ 'key' => '_gallery_cat', 'value' => $cat ] ] : [];
    return new WP_Query( [
        'post_type'      => 'gallery_image',
        'posts_per_page' => -1,
        'meta_key'       => '_gallery_order',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC',
        'meta_query'     => $meta,
    ] );
}

/* ═══════════════════════════════════════════════
   10. ACTIVITY IMAGE CUSTOMIZER SETTINGS
═══════════════════════════════════════════════ */
function munnar_activity_images_customizer( $wp_customize ) {
    // Re-open activity section for activity card images
    $activity_images = [
        'activity_img_1' => 'Activity Card 1 (Tea Plantation Walk) — tall card',
        'activity_img_2' => 'Activity Card 2 (Waterfall Hike)',
        'activity_img_3' => 'Activity Card 3 (Jeep Safari)',
        'activity_img_4' => 'Activity Card 4 (Bird Watching)',
        'activity_img_5' => 'Activity Card 5 (Stargazing)',
        'activity_img_6' => 'Activity Card 6 (Spice Garden Tour)',
        'activity_img_7' => 'Activity Card 7 — extra',
        'activity_img_8' => 'Activity Card 8 — extra',
    ];
    foreach ( $activity_images as $key => $label ) {
        $wp_customize->add_setting( $key, [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $key, [
            'label'   => $label,
            'section' => 'munnar_activity',
        ] ) );
    }
}
add_action( 'customize_register', 'munnar_activity_images_customizer' );
