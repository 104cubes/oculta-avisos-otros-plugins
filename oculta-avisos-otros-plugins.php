<?php
/**
 * Plugin Name: Oculta Avisos de Otros Plugins
 * Description: Oculta banners, avisos y mensajes de otros plugins en el escritorio de WordPress.
 * Version: 1.0
 * Author: plugins104
 */

// 1. Oculta avisos estándar de otros plugins
add_action('admin_head', function () {
    echo '<style>
        /* Oculta los avisos comunes */
        .notice,
        .update-nag,
        .error,
        .is-dismissible,
        .updated,
        .notice-info,
        .notice-warning,
        .notice-success {
            display: none !important;
        }

        /* Casos específicos de plugins comunes */
        #message, /* actualizaciones */
        .rank-math-notice, 
        .yoast-message,
        .wpforms-admin-notice,
        .elementor-message,
        .nf-notice,
        .notice.notice-info.wpforms-notice,
        .toplevel_page_rank-math .notice {
            display: none !important;
        }
    </style>';
});

// 2. Opcional: eliminar avisos por código antes de que lleguen al DOM
add_action('admin_init', function () {
    remove_all_actions('admin_notices');
    remove_all_actions('all_admin_notices');
});