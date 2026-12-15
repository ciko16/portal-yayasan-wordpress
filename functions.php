<?php
// Memuat CSS dari Child Theme
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'portal-yayasan-child-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );
});

// Shortcode kustom PHP: [info_pendaftaran]
add_shortcode('info_pendaftaran', function () {
    return '<div class="badge-yayasan">Pendaftaran Peserta Didik Baru Telah Dibuka</div>';
});