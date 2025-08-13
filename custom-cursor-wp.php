<?php
/**
 * Plugin Name: Custom Cursor WP
 * Plugin URI: https://github.com/your-username/custom-cursor-wp
 * Description: Plugin para cambiar el cursor del sitio web por imágenes personalizadas de ovni
 * Version: 1.0.0
 * Author: Ignacio Ribes
 * License: GPL v2 or later
 * Text Domain: custom-cursor-wp
 */

// Prevenir acceso directo
if (!defined('ABSPATH')) {
    exit;
}

// Definir constantes del plugin
define('CUSTOM_CURSOR_WP_VERSION', '1.0.0');
define('CUSTOM_CURSOR_WP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CUSTOM_CURSOR_WP_PLUGIN_PATH', plugin_dir_path(__FILE__));

class CustomCursorWP {
    
    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('wp_head', array($this, 'add_custom_cursor_css'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));
        
        // Hooks para desarrolladores
        add_action('custom_cursor_wp_before_css', array($this, 'before_css_hook'));
        add_action('custom_cursor_wp_after_css', array($this, 'after_css_hook'));
    }
    
    /**
     * Encolar scripts y estilos
     */
    public function enqueue_scripts() {
        // Encolar CSS
        wp_enqueue_style(
            'custom-cursor-wp-css',
            CUSTOM_CURSOR_WP_PLUGIN_URL . 'assets/css/custom-cursor.css',
            array(),
            CUSTOM_CURSOR_WP_VERSION
        );
        
        // Encolar JavaScript
        wp_enqueue_script(
            'custom-cursor-wp-js',
            CUSTOM_CURSOR_WP_PLUGIN_URL . 'assets/js/custom-cursor.js',
            array('jquery'),
            CUSTOM_CURSOR_WP_VERSION,
            true
        );
        
        // Localizar script con variables
        wp_localize_script('custom-cursor-wp-js', 'customCursorWP', array(
            'cursorNormal' => CUSTOM_CURSOR_WP_PLUGIN_URL . 'cursor-default.png',
            'cursorLink' => CUSTOM_CURSOR_WP_PLUGIN_URL . 'cursor-pointer.png',
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('custom_cursor_wp_nonce')
        ));
    }
    
    /**
     * Encolar scripts de administración
     */
    public function admin_enqueue_scripts($hook) {
        if ($hook !== 'settings_page_custom-cursor-wp') {
            return;
        }
        
        wp_enqueue_media();
        wp_enqueue_script(
            'custom-cursor-wp-admin',
            CUSTOM_CURSOR_WP_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery', 'media-upload'),
            CUSTOM_CURSOR_WP_VERSION,
            true
        );
    }
    
    /**
     * Hook antes del CSS
     */
    public function before_css_hook() {
        // Hook para desarrolladores - solo ejecutar una vez
        if (!did_action('custom_cursor_wp_before_css')) {
            do_action('custom_cursor_wp_before_css');
        }
    }
    
    /**
     * Hook después del CSS
     */
    public function after_css_hook() {
        // Hook para desarrolladores - solo ejecutar una vez
        if (!did_action('custom_cursor_wp_after_css')) {
            do_action('custom_cursor_wp_after_css');
        }
    }
    
    /**
     * Agregar CSS personalizado para el cursor
     */
    public function add_custom_cursor_css() {
        $options = get_option('custom_cursor_wp_settings', array());
        
        $cursor_normal = isset($options['cursor_normal']) && !empty($options['cursor_normal']) 
            ? $options['cursor_normal'] 
            : CUSTOM_CURSOR_WP_PLUGIN_URL . 'cursor-default.png';
            
        $cursor_link = isset($options['cursor_link']) && !empty($options['cursor_link']) 
            ? $options['cursor_link'] 
            : CUSTOM_CURSOR_WP_PLUGIN_URL . 'cursor-pointer.png';
        
        // Hook antes del CSS
        $this->before_css_hook();
        
        echo '<style id="custom-cursor-wp-styles">
        /* Custom Cursor WP - Estilos del cursor */
        html, body, body * {
            cursor: url("' . esc_url($cursor_normal) . '"), auto !important;
        }
        
        /* Cursor normal para elementos generales - mayor especificidad */
        body p, body h1, body h2, body h3, body h4, body h5, body h6, 
        body span, body div, body li, body td, body th, body strong, 
        body em, body b, body i, body u, body blockquote, body pre, 
        body code, body table, body tr, body caption, body thead, 
        body tbody, body tfoot, body article, body section, body aside, 
        body header, body footer, body nav, body main {
            cursor: url("' . esc_url($cursor_normal) . '"), auto !important;
        }
        
        /* Cursor para enlaces y elementos interactivos */
        body a, body button, body input[type="submit"], body input[type="button"], 
        body .clickable, body .wp-block-button__link, body .wp-element-button, 
        body .wp-block-file__button, body .wp-block-search__button, 
        body .wp-block-navigation__responsive-container-open,
        body .wp-block-navigation__responsive-container-close, 
        body .nav-menu li a, body .wp-block-navigation__container a, 
        body [role="button"], body [tabindex], body .btn, body .button {
            cursor: url("' . esc_url($cursor_link) . '"), pointer !important;
        }
        
        /* Cursor para formularios */
        body input[type="text"], body input[type="email"], body input[type="password"],
        body input[type="search"], body input[type="number"], body input[type="tel"],
        body input[type="url"], body input[type="date"], body input[type="time"],
        body textarea, body select {
            cursor: text !important;
        }
        
        /* Cursor para elementos arrastrables */
        body [draggable="true"] {
            cursor: grab !important;
        }
        
        body [draggable="true"]:active {
            cursor: grabbing !important;
        }
        
        /* Override para temas que usan !important */
        body *:not(a):not(button):not(input[type="submit"]):not(input[type="button"]):not(.clickable):not(.wp-block-button__link):not(.wp-element-button):not(.wp-block-file__button):not(.wp-block-search__button):not(.wp-block-navigation__responsive-container-open):not(.wp-block-navigation__responsive-container-close):not(.nav-menu li a):not(.wp-block-navigation__container a):not([role="button"]):not([tabindex]):not(.btn):not(.button):not(input[type="text"]):not(input[type="email"]):not(input[type="password"]):not(input[type="search"]):not(input[type="number"]):not(input[type="tel"]):not(input[type="url"]):not(input[type="date"]):not(input[type="time"]):not(textarea):not(select):not([draggable="true"]) {
            cursor: url("' . esc_url($cursor_normal) . '"), auto !important;
        }
        </style>';
        
        // Hook después del CSS
        $this->after_css_hook();
        
        // Debug: mostrar información en el HTML si está habilitado
        if (isset($_GET['debug_cursor']) && $_GET['debug_cursor'] === 'true') {
            echo '<!-- Custom Cursor WP Debug Info:
            Cursor Normal: ' . esc_url($cursor_normal) . '
            Cursor Link: ' . esc_url($cursor_link) . '
            Plugin URL: ' . CUSTOM_CURSOR_WP_PLUGIN_URL . '
            -->';
        }
    }
    
    /**
     * Agregar menú de administración
     */
    public function add_admin_menu() {
        add_options_page(
            'Custom Cursor WP',
            'Custom Cursor',
            'manage_options',
            'custom-cursor-wp',
            array($this, 'admin_page')
        );
    }
    
    /**
     * Registrar configuraciones
     */
    public function register_settings() {
        register_setting('custom_cursor_wp_options', 'custom_cursor_wp_settings', array(
            'sanitize_callback' => array($this, 'sanitize_settings')
        ));
        
        add_settings_section(
            'custom_cursor_wp_section',
            'Configuración del Cursor Personalizado',
            array($this, 'settings_section_callback'),
            'custom-cursor-wp'
        );
        
        add_settings_field(
            'cursor_normal',
            'Cursor Normal',
            array($this, 'cursor_normal_callback'),
            'custom-cursor-wp',
            'custom_cursor_wp_section'
        );
        
        add_settings_field(
            'cursor_link',
            'Cursor para Enlaces',
            array($this, 'cursor_link_callback'),
            'custom-cursor-wp',
            'custom_cursor_wp_section'
        );
        
        add_settings_field(
            'enable_effects',
            'Efectos Visuales',
            array($this, 'enable_effects_callback'),
            'custom-cursor-wp',
            'custom_cursor_wp_section'
        );
    }
    
    /**
     * Sanitizar configuraciones
     */
    public function sanitize_settings($input) {
        $sanitized = array();
        
        if (isset($input['cursor_normal'])) {
            $sanitized['cursor_normal'] = esc_url_raw($input['cursor_normal']);
        }
        
        if (isset($input['cursor_link'])) {
            $sanitized['cursor_link'] = esc_url_raw($input['cursor_link']);
        }
        
        if (isset($input['enable_effects'])) {
            $sanitized['enable_effects'] = (bool) $input['enable_effects'];
        }
        
        // Hook cuando se guardan las configuraciones
        do_action('custom_cursor_wp_settings_saved', $sanitized);
        
        return $sanitized;
    }
    
    /**
     * Callback de la sección de configuraciones
     */
    public function settings_section_callback() {
        echo '<p>Configura las imágenes del cursor personalizado para tu sitio web.</p>';
    }
    
    /**
     * Campo para cursor normal
     */
    public function cursor_normal_callback() {
        $options = get_option('custom_cursor_wp_settings');
        $value = isset($options['cursor_normal']) ? $options['cursor_normal'] : '';
        echo '<input type="text" id="cursor_normal" name="custom_cursor_wp_settings[cursor_normal]" value="' . esc_attr($value) . '" class="regular-text" />';
        echo '<button type="button" class="button button-secondary" id="upload_cursor_normal">Seleccionar Imagen</button>';
        echo '<p class="description">URL de la imagen para el cursor normal (recomendado: 32x32px)</p>';
    }
    
    /**
     * Campo para cursor de enlaces
     */
    public function cursor_link_callback() {
        $options = get_option('custom_cursor_wp_settings');
        $value = isset($options['cursor_link']) ? $options['cursor_link'] : '';
        echo '<input type="text" id="cursor_link" name="custom_cursor_wp_settings[cursor_link]" value="' . esc_attr($value) . '" class="regular-text" />';
        echo '<button type="button" class="button button-secondary" id="upload_cursor_link">Seleccionar Imagen</button>';
        echo '<p class="description">URL de la imagen para el cursor en enlaces y botones</p>';
    }
    
    /**
     * Campo para efectos visuales
     */
    public function enable_effects_callback() {
        $options = get_option('custom_cursor_wp_settings');
        $checked = isset($options['enable_effects']) ? $options['enable_effects'] : true;
        echo '<input type="checkbox" id="enable_effects" name="custom_cursor_wp_settings[enable_effects]" value="1" ' . checked(1, $checked, false) . ' />';
        echo '<label for="enable_effects">Habilitar efectos visuales (hover, transiciones)</label>';
    }
    
    /**
     * Página de administración
     */
    public function admin_page() {
        ?>
        <div class="wrap">
            <h1>Custom Cursor WP</h1>
            
            <div class="notice notice-info">
                <p><strong>💡 Consejo:</strong> Para probar los cursores en tiempo real, agrega <code>?debug_cursor=true</code> a cualquier URL de tu sitio.</p>
            </div>
            
            <form method="post" action="options.php">
                <?php
                settings_fields('custom_cursor_wp_options');
                do_settings_sections('custom-cursor-wp');
                submit_button('Guardar Configuración');
                ?>
            </form>
            
            <div class="card" style="max-width: 600px; margin-top: 20px;">
                <h2>Vista Previa</h2>
                <p>Aquí puedes ver cómo se verán tus cursores personalizados:</p>
                <div style="padding: 20px; border: 1px solid #ccc; margin: 10px 0; background: #f9f9f9;">
                    <p><strong>Cursor normal:</strong> <span style="cursor: url('<?php echo CUSTOM_CURSOR_WP_PLUGIN_URL; ?>cursor-default.png'), auto;">Pasa el mouse aquí</span></p>
                    <p><strong>Cursor para enlaces:</strong> <a href="#" style="cursor: url('<?php echo CUSTOM_CURSOR_WP_PLUGIN_URL; ?>cursor-pointer.png'), pointer;">Este es un enlace</a></p>
                    <p><strong>Botón de ejemplo:</strong> <button type="button" style="cursor: url('<?php echo CUSTOM_CURSOR_WP_PLUGIN_URL; ?>cursor-pointer.png'), pointer; padding: 10px 20px; background: #0073aa; color: white; border: none; border-radius: 3px;">Botón de Prueba</button></p>
                </div>
            </div>
            
            <div class="card" style="max-width: 600px; margin-top: 20px;">
                <h2>Información del Plugin</h2>
                <table class="form-table">
                    <tr>
                        <th>Versión:</th>
                        <td><?php echo CUSTOM_CURSOR_WP_VERSION; ?></td>
                    </tr>
                    <tr>
                        <th>Estado:</th>
                        <td><span style="color: green;">✓ Activo</span></td>
                    </tr>
                    <tr>
                        <th>Imágenes incluidas:</th>
                        <td>2 (ovni 32x32.png, ovni1.png)</td>
                    </tr>
                </table>
            </div>
        </div>
        <?php
    }
}

// Inicializar el plugin
new CustomCursorWP();

// Activación del plugin
register_activation_hook(__FILE__, 'custom_cursor_wp_activate');
function custom_cursor_wp_activate() {
    // Configuración por defecto
    $default_settings = array(
        'cursor_normal' => CUSTOM_CURSOR_WP_PLUGIN_URL . 'cursor-default.png',
        'cursor_link' => CUSTOM_CURSOR_WP_PLUGIN_URL . 'cursor-pointer.png',
        'enable_effects' => true
    );
    
    add_option('custom_cursor_wp_settings', $default_settings);
    
    // Flush rewrite rules
    flush_rewrite_rules();
}

// Desactivación del plugin
register_deactivation_hook(__FILE__, 'custom_cursor_wp_deactivate');
function custom_cursor_wp_deactivate() {
    // Flush rewrite rules
    flush_rewrite_rules();
}

// Desinstalación del plugin
register_uninstall_hook(__FILE__, 'custom_cursor_wp_uninstall');
function custom_cursor_wp_uninstall() {
    // Eliminar configuraciones
    delete_option('custom_cursor_wp_settings');
}
