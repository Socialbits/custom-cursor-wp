/**
 * Custom Cursor WP - JavaScript de Administración
 * Funcionalidades para el panel de administración
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        
        // Selector de medios para cursor normal
        $('#upload_cursor_normal').on('click', function(e) {
            e.preventDefault();
            
            var button = $(this);
            var input = $('#cursor_normal');
            
            // Crear frame de medios
            var frame = wp.media({
                title: 'Seleccionar Imagen para Cursor Normal',
                button: {
                    text: 'Usar esta imagen'
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });
            
            // Cuando se selecciona una imagen
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                input.val(attachment.url);
                
                // Mostrar vista previa
                showImagePreview(input, attachment.url, 'normal');
            });
            
            frame.open();
        });
        
        // Selector de medios para cursor de enlaces
        $('#upload_cursor_link').on('click', function(e) {
            e.preventDefault();
            
            var button = $(this);
            var input = $('#cursor_link');
            
            // Crear frame de medios
            var frame = wp.media({
                title: 'Seleccionar Imagen para Cursor de Enlaces',
                button: {
                    text: 'Usar esta imagen'
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });
            
            // Cuando se selecciona una imagen
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                input.val(attachment.url);
                
                // Mostrar vista previa
                showImagePreview(input, attachment.url, 'link');
            });
            
            frame.open();
        });
        
        // Función para mostrar vista previa de imagen
        function showImagePreview(input, imageUrl, type) {
            var previewId = 'preview_' + type;
            var existingPreview = $('#' + previewId);
            
            if (existingPreview.length) {
                existingPreview.remove();
            }
            
            var preview = $('<div>', {
                id: previewId,
                class: 'image-preview',
                style: 'margin-top: 10px; padding: 10px; border: 1px solid #ddd; background: #f9f9f9; border-radius: 3px;'
            });
            
            var img = $('<img>', {
                src: imageUrl,
                style: 'max-width: 100px; max-height: 100px; display: block; margin-bottom: 10px;'
            });
            
            var info = $('<p>', {
                text: 'Vista previa del cursor ' + (type === 'normal' ? 'normal' : 'para enlaces'),
                style: 'margin: 0; font-size: 12px; color: #666;'
            });
            
            var removeBtn = $('<button>', {
                type: 'button',
                class: 'button button-small button-link-delete',
                text: 'Eliminar',
                style: 'margin-top: 5px;'
            }).on('click', function() {
                input.val('');
                preview.remove();
            });
            
            preview.append(img, info, removeBtn);
            input.after(preview);
        }
        
        // Validación de formulario
        $('form').on('submit', function(e) {
            var cursorNormal = $('#cursor_normal').val();
            var cursorLink = $('#cursor_link').val();
            
            if (!cursorNormal || !cursorLink) {
                e.preventDefault();
                alert('Por favor, selecciona ambas imágenes del cursor.');
                return false;
            }
            
            // Validar que las URLs sean imágenes
            if (!isValidImageUrl(cursorNormal) || !isValidImageUrl(cursorLink)) {
                e.preventDefault();
                alert('Por favor, asegúrate de que las URLs sean imágenes válidas.');
                return false;
            }
        });
        
        // Función para validar URLs de imagen
        function isValidImageUrl(url) {
            if (!url) return false;
            
            // Verificar que sea una URL válida
            try {
                new URL(url);
            } catch (e) {
                return false;
            }
            
            // Verificar extensión de imagen
            var imageExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg'];
            var hasValidExtension = imageExtensions.some(function(ext) {
                return url.toLowerCase().includes(ext);
            });
            
            return hasValidExtension;
        }
        
        // Actualizar vista previa en tiempo real
        $('#cursor_normal, #cursor_link').on('input', function() {
            var input = $(this);
            var imageUrl = input.val();
            var type = input.attr('id') === 'cursor_normal' ? 'normal' : 'link';
            
            if (imageUrl && isValidImageUrl(imageUrl)) {
                showImagePreview(input, imageUrl, type);
            }
        });
        
        // Botón para probar cursores
        $('<button>', {
            type: 'button',
            class: 'button button-secondary',
            text: 'Probar Cursores',
            style: 'margin-top: 20px;'
        }).on('click', function() {
            var cursorNormal = $('#cursor_normal').val() || $('body').css('cursor');
            var cursorLink = $('#cursor_link').val() || $('body').css('cursor');
            
            // Aplicar cursores temporalmente
            $('body').css('cursor', 'url("' + cursorNormal + '"), auto');
            $('a, button, input[type="submit"], input[type="button"]').css('cursor', 'url("' + cursorLink + '"), pointer');
            
            // Mostrar mensaje
            var notice = $('<div>', {
                class: 'notice notice-info',
                style: 'margin-top: 20px;'
            }).html('<p><strong>🧪 Modo de prueba activado:</strong> Los cursores se han aplicado temporalmente. Recarga la página para volver a la configuración original.</p>');
            
            $('.wrap h1').after(notice);
            
            // Remover después de 5 segundos
            setTimeout(function() {
                notice.fadeOut();
            }, 5000);
        }).insertAfter('form');
        
        // Información adicional
        $('<div>', {
            class: 'card',
            style: 'max-width: 600px; margin-top: 20px;'
        }).html(`
            <h2>💡 Consejos de Uso</h2>
            <ul style="margin-left: 20px;">
                <li><strong>Tamaño recomendado:</strong> 32x32 píxeles para mejor rendimiento</li>
                <li><strong>Formato:</strong> PNG con transparencia para mejor apariencia</li>
                <li><strong>Punto de anclaje:</strong> El cursor se ancla en la esquina superior izquierda</li>
                <li><strong>Compatibilidad:</strong> Funciona en todos los navegadores modernos</li>
            </ul>
        `).insertAfter('.card:last');
        
    });
    
})(jQuery);
