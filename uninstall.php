<?php
/**
 * Archivo de desinstalación para Custom Cursor WP
 * Se ejecuta cuando el plugin es eliminado completamente
 */

// Si no se llama desde WordPress, salir
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Eliminar todas las opciones del plugin
delete_option('custom_cursor_wp_settings');

// Limpiar cualquier transiente que pueda haber creado el plugin
delete_transient('custom_cursor_wp_cache');

// Limpiar cualquier meta que pueda haber creado el plugin
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE 'custom_cursor_wp_%'");
$wpdb->query("DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE 'custom_cursor_wp_%'");
$wpdb->query("DELETE FROM {$wpdb->commentmeta} WHERE meta_key LIKE 'custom_cursor_wp_%'");

// Limpiar cualquier opción de sitio en instalaciones multisite
if (is_multisite()) {
    global $wpdb;
    $blog_ids = $wpdb->get_col("SELECT blog_id FROM {$wpdb->blogs}");
    $original_blog_id = get_current_blog_id();
    
    foreach ($blog_ids as $blog_id) {
        switch_to_blog($blog_id);
        delete_option('custom_cursor_wp_settings');
        delete_transient('custom_cursor_wp_cache');
    }
    
    switch_to_blog($original_blog_id);
}

// Log de desinstalación (opcional)
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Custom Cursor WP ha sido desinstalado completamente');
}
