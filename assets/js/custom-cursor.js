/**
 * Custom Cursor WP - JavaScript
 * Funcionalidades adicionales para el cursor personalizado
 */

(function($) {
    'use strict';
    
    // Función para inicializar el plugin
    function initCustomCursor() {
        
        // Agregar clase CSS para elementos clickeables
        $('a, button, input[type="submit"], input[type="button"], .clickable').addClass('custom-cursor-link');
        
        // Efecto hover para elementos interactivos
        $('.custom-cursor-link').hover(
            function() {
                $(this).addClass('custom-cursor-hover');
            },
            function() {
                $(this).removeClass('custom-cursor-hover');
            }
        );
        
        // Detectar elementos dinámicos agregados por AJAX
        $(document).on('mouseenter', 'a, button, input[type="submit"], input[type="button"], .clickable', function() {
            if (!$(this).hasClass('custom-cursor-link')) {
                $(this).addClass('custom-cursor-link');
            }
        });
        
        // Agregar soporte para elementos de Gutenberg
        if (typeof wp !== 'undefined' && wp.data) {
            wp.data.subscribe(function() {
                setTimeout(function() {
                    $('a, button, input[type="submit"], input[type="button"], .clickable').addClass('custom-cursor-link');
                }, 100);
            });
        }
        
        // Función para cambiar cursor en tiempo real (para desarrollo)
        if (window.location.search.includes('debug_cursor=true')) {
            console.log('Custom Cursor WP: Modo debug activado');
            
            // Permitir cambiar cursores con teclas
            $(document).keydown(function(e) {
                switch(e.key) {
                    case '1':
                        $('body').css('cursor', 'url("' + customCursorWP.cursorNormal + '"), auto');
                        console.log('Cursor cambiado a normal');
                        break;
                    case '2':
                        $('body').css('cursor', 'url("' + customCursorWP.cursorLink + '"), pointer');
                        console.log('Cursor cambiado a enlace');
                        break;
                }
            });
        }
    }
    
    // Inicializar cuando el DOM esté listo
    $(document).ready(function() {
        initCustomCursor();
    });
    
    // Inicializar también cuando se cargue la página completamente
    $(window).on('load', function() {
        initCustomCursor();
    });
    
    // Soporte para temas que usan AJAX para navegación
    $(document).on('pjax:end', function() {
        setTimeout(initCustomCursor, 100);
    });
    
    // Soporte para navegación SPA
    $(document).on('popstate', function() {
        setTimeout(initCustomCursor, 100);
    });
    
})(jQuery);
