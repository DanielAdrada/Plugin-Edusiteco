<?php
/*
Plugin Name: Información Colegio
Description: Permite configurar y mostrar en el footer la información institucional del colegio (incluye redes sociales y enlaces de interés).
Version: 2.0
Author: Daniel Adrada
*/

if (!defined('ABSPATH')) exit;

// ====== 1. Crear menú en el admin ======
add_action('admin_menu', function () {
    add_menu_page(
        'Información Colegio',
        'Info Colegio',
        'manage_options',
        'info-colegio',
        'info_colegio_page',
        'dashicons-welcome-learn-more',
        20
    );
});

// ====== 2. Registrar opciones ======
add_action('admin_init', function () {
    register_setting('info_colegio_group', 'info_colegio_settings');
});
// Cargar la librería de medios en la página del plugin
add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook !== 'toplevel_page_info-colegio') return; // Ajusta el slug si tu menú tiene otro nombre
    wp_enqueue_media();
    wp_enqueue_script('jquery');
});

// ====== 3. Página de configuración ======
function info_colegio_page()
{
    $o = get_option('info_colegio_settings');
?>
    <div class="wrap">
        <h1>Configuración de la Información del Colegio</h1>
        <form method="post" action="options.php">
            <?php settings_fields('info_colegio_group'); ?>
            <h2>Identidad Institucional</h2>
            <p>Agrega aquí la información fundamental de la institución educativa.</p>
            <table class="form-table">
                <tr>
                    <th>Misión</th>
                    <td>
                        <textarea name="info_colegio_settings[mision]" rows="4" class="large-text" placeholder="Escribe la misión institucional..."><?php echo esc_textarea($o['mision'] ?? ''); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <th>Visión</th>
                    <td>
                        <textarea name="info_colegio_settings[vision]" rows="4" class="large-text" placeholder="Escribe la visión institucional..."><?php echo esc_textarea($o['vision'] ?? ''); ?></textarea>
                    </td>
                </tr>
                <tr>
                <tr>
                    <th>Valores Institucionales</th>
                    <td>
                        <p>Agrega los valores institucionales (nombre y descripción). Puedes añadir tantos como necesites.</p>

                        <div id="valores-container">
                            <?php
                            $valores = isset($o['valores']) && is_array($o['valores']) ? $o['valores'] : [['nombre' => '', 'descripcion' => '']];
                            foreach ($valores as $index => $valor) :
                            ?>
                                <div class="valor-item" style="margin-bottom:15px; border:1px solid #ddd; padding:10px; border-radius:6px;">
                                    <label><strong>Nombre del Valor:</strong></label><br>
                                    <input type="text" name="info_colegio_settings[valores][<?php echo $index; ?>][nombre]" value="<?php echo esc_attr($valor['nombre'] ?? ''); ?>" class="regular-text" placeholder="Ej: Respeto"><br><br>
                                    <label><strong>Descripción:</strong></label><br>
                                    <textarea name="info_colegio_settings[valores][<?php echo $index; ?>][descripcion]" rows="2" class="large-text" placeholder="Ej: Promovemos relaciones basadas en el respeto mutuo."><?php echo esc_textarea($valor['descripcion'] ?? ''); ?></textarea><br>
                                    <button type="button" class="button remove-valor">Eliminar</button>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <button type="button" class="button button-secondary" id="add-valor">+ Agregar Valor</button>
                    </td>
                </tr>

                <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        const container = document.getElementById("valores-container");
                        const addBtn = document.getElementById("add-valor");

                        addBtn.addEventListener("click", () => {
                            const index = container.querySelectorAll(".valor-item").length;
                            const div = document.createElement("div");
                            div.className = "valor-item";
                            div.style.marginBottom = "15px";
                            div.style.border = "1px solid #ddd";
                            div.style.padding = "10px";
                            div.style.borderRadius = "6px";
                            div.innerHTML = `
            <label><strong>Nombre del Valor:</strong></label><br>
            <input type="text" name="info_colegio_settings[valores][${index}][nombre]" class="regular-text" placeholder="Ej: Responsabilidad"><br><br>
            <label><strong>Descripción:</strong></label><br>
            <textarea name="info_colegio_settings[valores][${index}][descripcion]" rows="2" class="large-text" placeholder="Ej: Asumimos compromisos con disciplina y honestidad."></textarea><br>
            <button type="button" class="button remove-valor">Eliminar</button>
        `;
                            container.appendChild(div);
                        });

                        container.addEventListener("click", (e) => {
                            if (e.target.classList.contains("remove-valor")) {
                                e.target.closest(".valor-item").remove();
                            }
                        });
                    });
                </script>


                <h2>Datos Institucionales</h2>
                <p>Agrega aquí los datos sobre la institución educativa.</p>
                <table class="form-table">
                    <tr>
                        <th>Descripción</th>
                        <td><textarea name="info_colegio_settings[descripcion]" rows="3" class="large-text"><?php echo esc_textarea($o['descripcion'] ?? ''); ?></textarea></td>
                    </tr>
                    <tr>
                        <th>Dirección</th>
                        <td><input type="text" name="info_colegio_settings[direccion]" value="<?php echo esc_attr($o['direccion'] ?? ''); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th>Barrio</th>
                        <td><input type="text" name="info_colegio_settings[barrio]" value="<?php echo esc_attr($o['barrio'] ?? ''); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th>Ciudad</th>
                        <td><input type="text" name="info_colegio_settings[ciudad]" value="<?php echo esc_attr($o['ciudad'] ?? ''); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th>Teléfono</th>
                        <td><input type="text" name="info_colegio_settings[telefono]" value="<?php echo esc_attr($o['telefono'] ?? ''); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th>Correo institucional</th>
                        <td><input type="email" name="info_colegio_settings[correo]" value="<?php echo esc_attr($o['correo'] ?? ''); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th>Horario de atención</th>
                        <td><input type="text" name="info_colegio_settings[horario]" value="<?php echo esc_attr($o['horario'] ?? ''); ?>" class="regular-text" placeholder="Lunes a Viernes 7:00 AM - 4:00 PM"></td>
                    </tr>
                </table>

                <h2>Redes Sociales</h2>
                <p>Agrega los enlaces oficiales de las redes sociales de la institución. Solo se mostrarán los campos que tengan un enlace válido.</p>

                <table class="form-table">
                    <tr>
                        <th scope="row"><label for="facebook">Facebook</label></th>
                        <td>
                            <input type="url"
                                id="facebook"
                                name="info_colegio_settings[facebook]"
                                value="<?php echo esc_attr($o['facebook'] ?? ''); ?>"
                                class="regular-text"
                                placeholder="https://www.facebook.com/Institucion">
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="instagram">Instagram</label></th>
                        <td>
                            <input type="url"
                                id="instagram"
                                name="info_colegio_settings[instagram]"
                                value="<?php echo esc_attr($o['instagram'] ?? ''); ?>"
                                class="regular-text"
                                placeholder="https://www.instagram.com/Institucion">
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="twitter">X (Twitter)</label></th>
                        <td>
                            <input type="url"
                                id="twitter"
                                name="info_colegio_settings[twitter]"
                                value="<?php echo esc_attr($o['twitter'] ?? ''); ?>"
                                class="regular-text"
                                placeholder="https://x.com/Institucion">
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="youtube">YouTube</label></th>
                        <td>
                            <input type="url"
                                id="youtube"
                                name="info_colegio_settings[youtube]"
                                value="<?php echo esc_attr($o['youtube'] ?? ''); ?>"
                                class="regular-text"
                                placeholder="https://www.youtube.com/@Institucion">
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="tiktok">TikTok</label></th>
                        <td>
                            <input type="url"
                                id="tiktok"
                                name="info_colegio_settings[tiktok]"
                                value="<?php echo esc_attr($o['tiktok'] ?? ''); ?>"
                                class="regular-text"
                                placeholder="https://www.tiktok.com/@Institucion">
                        </td>
                    </tr>
                </table>



                <h2>Enlaces de Interés</h2>
                <p>Agrega aquí los enlaces de interés de la institución educativa.</p>
                <table class="form-table">
                    <tr>
                        <th>Política de Tratamiento de Datos</th>
                        <td><input type="url" name="info_colegio_settings[politica]" value="<?php echo esc_attr($o['politica'] ?? ''); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th>Mapa del Sitio</th>
                        <td><input type="url" name="info_colegio_settings[mapa]" value="<?php echo esc_attr($o['mapa'] ?? ''); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th>PQRS</th>
                        <td><input type="url" name="info_colegio_settings[pqrs]" value="<?php echo esc_attr($o['pqrs'] ?? ''); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th>Portal de Transparencia</th>
                        <td><input type="url" name="info_colegio_settings[transparencia]" value="<?php echo esc_attr($o['transparencia'] ?? ''); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th>Accesibilidad</th>
                        <td><input type="url" name="info_colegio_settings[accesibilidad]" value="<?php echo esc_attr($o['accesibilidad'] ?? ''); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th>Misionalidad</th>
                        <td><input type="url" name="info_colegio_settings[misionalidad]" value="<?php echo esc_attr($o['misionalidad'] ?? ''); ?>" class="regular-text"></td>
                    </tr>
                </table>
                <h2>Directorio Institucional</h2>
                <p>Agrega los miembros del equipo directivo (foto, nombre y cargo).</p>

                <div id="directivos-container">
                    <?php
                    $o = get_option('info_colegio_settings');
                    $directivos = isset($o['directivos']) && is_array($o['directivos'])
                        ? $o['directivos']
                        : [['foto' => '', 'nombre' => '', 'cargo' => '']];
                    foreach ($directivos as $index => $d) :
                    ?>
                        <div class="directivo-item" style="margin-bottom:20px; border:1px solid #ddd; padding:15px; border-radius:6px;">
                            <label><strong>Foto del Directivo:</strong></label><br>
                            <input type="text" name="info_colegio_settings[directivos][<?php echo $index; ?>][foto]"
                                value="<?php echo esc_attr($d['foto'] ?? ''); ?>"
                                class="regular-text upload-foto-url"
                                placeholder="URL de la imagen o usa el botón de carga">
                            <button type="button" class="button upload-foto-btn">Subir Imagen</button><br><br>

                            <label><strong>Nombre:</strong></label><br>
                            <input type="text" name="info_colegio_settings[directivos][<?php echo $index; ?>][nombre]"
                                value="<?php echo esc_attr($d['nombre'] ?? ''); ?>"
                                class="regular-text" placeholder="Ej: María Rodríguez"><br><br>

                            <label><strong>Cargo:</strong></label><br>
                            <input type="text" name="info_colegio_settings[directivos][<?php echo $index; ?>][cargo]"
                                value="<?php echo esc_attr($d['cargo'] ?? ''); ?>"
                                class="regular-text" placeholder="Ej: Rectora"><br><br>

                            <button type="button" class="button remove-directivo">Eliminar</button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button type="button" class="button button-secondary" id="add-directivo">+ Agregar Directivo</button>

                <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        const container = document.getElementById("directivos-container");
                        const addBtn = document.getElementById("add-directivo");

                        // Agregar nuevo directivo
                        addBtn.addEventListener("click", () => {
                            const index = container.querySelectorAll(".directivo-item").length;
                            const div = document.createElement("div");
                            div.className = "directivo-item";
                            div.style.marginBottom = "20px";
                            div.style.border = "1px solid #ddd";
                            div.style.padding = "15px";
                            div.style.borderRadius = "6px";
                            div.innerHTML = `
            <label><strong>Foto del Directivo:</strong></label><br>
            <input type="text" name="info_colegio_settings[directivos][${index}][foto]" class="regular-text upload-foto-url" placeholder="URL de la imagen o usa el botón de carga">
            <button type="button" class="button upload-foto-btn">Subir Imagen</button><br><br>

            <label><strong>Nombre:</strong></label><br>
            <input type="text" name="info_colegio_settings[directivos][${index}][nombre]" class="regular-text" placeholder="Ej: María Rodríguez"><br><br>

            <label><strong>Cargo:</strong></label><br>
            <input type="text" name="info_colegio_settings[directivos][${index}][cargo]" class="regular-text" placeholder="Ej: Rectora"><br><br>

            <button type="button" class="button remove-directivo">Eliminar</button>
        `;
                            container.appendChild(div);
                        });

                        // Eliminar directivo
                        container.addEventListener("click", (e) => {
                            if (e.target.classList.contains("remove-directivo")) {
                                e.target.closest(".directivo-item").remove();
                            }
                        });

                        // Subir imagen con wp.media
                        jQuery(document).ready(function($) {
                            let frame;
                            $(document).on('click', '.upload-foto-btn', function(e) {
                                e.preventDefault();
                                const button = $(this);
                                if (frame) frame.close();
                                frame = wp.media({
                                    title: 'Seleccionar o subir foto del directivo',
                                    button: {
                                        text: 'Usar esta imagen'
                                    },
                                    multiple: false
                                });
                                frame.on('select', function() {
                                    const attachment = frame.state().get('selection').first().toJSON();
                                    button.siblings('.upload-foto-url').val(attachment.url);
                                });
                                frame.open();
                            });
                        });
                    });
                </script>
<h2>Coordinaciones y Áreas</h2>
<div id="areas-container">
    <?php
    $o = get_option('info_colegio_settings');
    $areas = isset($o['areas']) && is_array($o['areas'])
        ? $o['areas']
        : [['foto' => '', 'nombre' => '', 'cargo' => '']];

    foreach ($areas as $index => $a) :
    ?>
        <div class="area-item" style="margin-bottom:20px; border:1px solid #ddd; padding:15px; border-radius:6px;">
            <label><strong>Foto:</strong></label><br>
            <input type="text" name="info_colegio_settings[areas][<?php echo $index; ?>][foto]"
                value="<?php echo esc_attr($a['foto'] ?? ''); ?>"
                class="regular-text upload-foto-url"
                placeholder="URL de la imagen o usa el botón de carga">
            <button type="button" class="button upload-foto-btn">Subir Imagen</button><br><br>

            <label><strong>Nombre:</strong></label><br>
            <input type="text" name="info_colegio_settings[areas][<?php echo $index; ?>][nombre]"
                value="<?php echo esc_attr($a['nombre'] ?? ''); ?>"
                class="regular-text" placeholder="Ej: Carlos Pérez"><br><br>

            <label><strong>Cargo o Área:</strong></label><br>
            <input type="text" name="info_colegio_settings[areas][<?php echo $index; ?>][cargo]"
                value="<?php echo esc_attr($a['cargo'] ?? ''); ?>"
                class="regular-text" placeholder="Ej: Coordinador de Convivencia"><br><br>

            <button type="button" class="button remove-area">Eliminar</button>
        </div>
    <?php endforeach; ?>
</div>

<button type="button" class="button button-secondary" id="add-area">+ Agregar Coordinación o Área</button>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const container = document.getElementById("areas-container");
    const addBtn = document.getElementById("add-area");

    // Agregar nueva coordinación/área
    addBtn.addEventListener("click", () => {
        const index = container.querySelectorAll(".area-item").length;
        const div = document.createElement("div");
        div.className = "area-item";
        div.style.marginBottom = "20px";
        div.style.border = "1px solid #ddd";
        div.style.padding = "15px";
        div.style.borderRadius = "6px";
        div.innerHTML = `
            <label><strong>Foto:</strong></label><br>
            <input type="text" name="info_colegio_settings[areas][${index}][foto]" class="regular-text upload-foto-url" placeholder="URL de la imagen o usa el botón de carga">
            <button type="button" class="button upload-foto-btn">Subir Imagen</button><br><br>

            <label><strong>Nombre:</strong></label><br>
            <input type="text" name="info_colegio_settings[areas][${index}][nombre]" class="regular-text" placeholder="Ej: Carlos Pérez"><br><br>

            <label><strong>Cargo o Área:</strong></label><br>
            <input type="text" name="info_colegio_settings[areas][${index}][cargo]" class="regular-text" placeholder="Ej: Coordinador Académico"><br><br>

            <button type="button" class="button remove-area">Eliminar</button>
        `;
        container.appendChild(div);
    });

    // Eliminar área
    container.addEventListener("click", (e) => {
        if (e.target.classList.contains("remove-area")) {
            e.target.closest(".area-item").remove();
        }
    });

    // Subir imagen con wp.media
    jQuery(document).ready(function($) {
        let frame;
        $(document).on('click', '.upload-foto-btn', function(e) {
            e.preventDefault();
            const button = $(this);
            if (frame) frame.close();
            frame = wp.media({
                title: 'Seleccionar o subir foto',
                button: { text: 'Usar esta imagen' },
                multiple: false
            });
            frame.on('select', function() {
                const attachment = frame.state().get('selection').first().toJSON();
                button.siblings('.upload-foto-url').val(attachment.url);
            });
            frame.open();
        });
    });
});
</script>


                <?php submit_button(); ?>
        </form>
    </div>

<?php
}
