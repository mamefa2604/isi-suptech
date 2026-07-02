<?php
/**
 * Thème enfant "Hello Elementor ISI" - functions.php
 *
 * @package hello-elementor-isi
 */

defined( 'ABSPATH' ) || die();

/**
 * Enfiler correctement les styles du thème parent et de l'enfant
 */
function isi_child_enqueue_styles() {
    // Récupère l'URI du thème parent
    $parent_style = 'hello-elementor-style';
    $parent_version = wp_get_theme( get_template() )->get( 'Version' );

    // Charger le style du thème parent
    wp_enqueue_style(
        $parent_style,
        get_template_directory_uri() . '/style.css',
        array(),
        $parent_version
    );

    // Charger le style du thème enfant (en dépendance du parent)
    wp_enqueue_style(
        'hello-elementor-isi-style',
        get_stylesheet_uri(),
        array( $parent_style ),
        wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'isi_child_enqueue_styles' );

/**
 * Enfiler Tailwind CSS et les polices Google Fonts / Material Icons
 */
function isi_enqueue_tailwind_and_fonts() {
    // Google Fonts
    wp_enqueue_style(
        'isi-google-fonts',
        'https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,400;0,600;0,700;0,800;0,900;1,400&family=Inter:wght@400;500;600;700&display=swap',
        array(),
        null
    );
    
    // Material Icons
    wp_enqueue_style(
        'isi-material-icons',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0',
        array(),
        null
    );
    
    // Tailwind CDN Script
    wp_enqueue_script(
        'isi-tailwind-cdn',
        'https://cdn.tailwindcss.com',
        array(),
        null,
        false
    );
    
    // Configurer les couleurs personnalisées de Tailwind
    wp_add_inline_script(
        'isi-tailwind-cdn',
        'tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#1f4085",
                        "primary-dark": "#162e5f",
                        "primary-mid": "#3a589e",
                        "primary-light": "#dae2ff",
                        gold: "#ffba2d",
                        "gold-light": "#fff3d0",
                        surface: "#f7f9fb",
                        "surface-low": "#f2f4f6",
                        "surface-container": "#eceef0",
                    },
                    fontFamily: {
                        display: ["\"Public Sans\"", "sans-serif"],
                        body: ["Inter", "sans-serif"],
                    }
                }
            }
        }'
    );
}
add_action( 'wp_enqueue_scripts', 'isi_enqueue_tailwind_and_fonts' );

/**
 * Injecter Tailwind et les polices dans l'éditeur d'Elementor pour un affichage correct lors de l'édition
 */
function isi_enqueue_elementor_editor_assets() {
    wp_enqueue_style(
        'isi-google-fonts-editor',
        'https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,400;0,600;0,700;0,800;0,900;1,400&family=Inter:wght@400;500;600;700&display=swap',
        array(),
        null
    );
    
    wp_enqueue_style(
        'isi-material-icons-editor',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0',
        array(),
        null
    );
    
    wp_enqueue_script(
        'isi-tailwind-cdn-editor',
        'https://cdn.tailwindcss.com',
        array(),
        null,
        false
    );
    
    wp_add_inline_script(
        'isi-tailwind-cdn-editor',
        'tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#1f4085",
                        "primary-dark": "#162e5f",
                        "primary-mid": "#3a589e",
                        "primary-light": "#dae2ff",
                        gold: "#ffba2d",
                        "gold-light": "#fff3d0",
                        surface: "#f7f9fb",
                        "surface-low": "#f2f4f6",
                        "surface-container": "#eceef0",
                    },
                    fontFamily: {
                        display: ["\"Public Sans\"", "sans-serif"],
                        body: ["Inter", "sans-serif"],
                    }
                }
            }
        }'
    );
}
add_action( 'elementor/editor/after_enqueue_scripts', 'isi_enqueue_elementor_editor_assets' );

/**
 * Extraction du corps d'un mockup HTML (sans header ni footer)
 */
function isi_extract_body_content( $html ) {
    // Retirer le BOM UTF-8 s'il existe
    $html = preg_replace( '/^\xEF\xBB\xBF/', '', $html );
    
    // Trouver la fin du tag </header>
    $header_pos = strpos( $html, '</header>' );
    if ( $header_pos !== false ) {
        $html = substr( $html, $header_pos + strlen( '</header>' ) );
    }
    
    // Trouver le début du footer
    $footer_pos = strpos( $html, '<!-- ===================== FOOTER ===================== -->' );
    if ( $footer_pos === false ) {
        $footer_pos = strpos( $html, '<!-- FOOTER -->' );
    }
    if ( $footer_pos === false ) {
        $footer_pos = strpos( $html, '<footer' );
    }
    
    if ( $footer_pos !== false ) {
        $html = substr( $html, 0, $footer_pos );
    }
    
    return trim( $html );
}

/**
 * Générer la structure JSON d'Elementor avec le contenu HTML injecté dans un widget HTML
 */
function isi_generate_elementor_json( $html_content ) {
    $section_id = substr( md5( uniqid( rand(), true ) ), 0, 7 );
    $column_id = substr( md5( uniqid( rand(), true ) ), 0, 7 );
    $widget_id = substr( md5( uniqid( rand(), true ) ), 0, 7 );
    
    $data = array(
        array(
            'id'       => $section_id,
            'elType'   => 'section',
            'settings' => array(),
            'elements' => array(
                array(
                    'id'       => $column_id,
                    'elType'   => 'column',
                    'settings' => array(
                        '_column_size' => 100,
                    ),
                    'elements' => array(
                        array(
                            'id'         => $widget_id,
                            'elType'     => 'widget',
                            'widgetType' => 'html',
                            'settings'   => array(
                                'html' => $html_content,
                            ),
                            'elements'   => array(),
                        )
                    )
                )
            )
        )
    );
    
    return wp_slash( json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) );
}

/**
 * Importation automatique des maquettes
 */
function isi_auto_import_maquettes() {
    if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
        return;
    }
    
    // Optionnel : décommenter pour forcer l'importation à des fins de test
    // delete_option( 'isi_maquettes_imported' );
    
    if ( get_option( 'isi_maquettes_imported' ) ) {
        return;
    }
    
    $pages_to_import = array(
        'accueil' => array(
            'title'    => 'Accueil',
            'slug'     => 'accueil',
            'file'     => 'isi-suptech-maquette.html',
            'is_front' => true,
        ),
        'formations' => array(
            'title'    => 'Formations',
            'slug'     => 'formations',
            'file'     => 'formations.html',
        ),
        'formation-detail' => array(
            'title'    => 'Détail de Formation',
            'slug'     => 'formation-detail',
            'file'     => 'formation-detail.html',
        ),
        'admissions' => array(
            'title'    => 'Admissions',
            'slug'     => 'admissions',
            'file'     => 'admissions.html',
        ),
        'vie-etudiante' => array(
            'title'    => 'Vie Étudiante',
            'slug'     => 'vie-etudiante',
            'file'     => 'vie-etudiante.html',
        ),
        'a-propos' => array(
            'title'    => 'À Propos',
            'slug'     => 'a-propos',
            'file'     => 'a-propos.html',
        ),
        'contact' => array(
            'title'    => 'Contact',
            'slug'     => 'contact',
            'file'     => 'contact.html',
        ),
        'actualites' => array(
            'title'    => 'Actualités',
            'slug'     => 'actualites',
            'file'     => 'actualites.html',
        ),
    );
    
    $maquettes_dir = get_stylesheet_directory() . '/maquettes/';
    
    $search_urls = array(
        'isi-suptech-maquette.html',
        'formations.html',
        'formation-detail.html',
        'admissions.html',
        'vie-etudiante.html',
        'a-propos.html',
        'contact.html',
        'actualites.html',
    );
    
    $replace_urls = array(
        home_url( '/' ),
        home_url( '/formations/' ),
        home_url( '/formation-detail/' ),
        home_url( '/admissions/' ),
        home_url( '/vie-etudiante/' ),
        home_url( '/a-propos/' ),
        home_url( '/contact/' ),
        home_url( '/actualites/' ),
    );
    
    foreach ( $pages_to_import as $slug => $info ) {
        $filepath = $maquettes_dir . $info['file'];
        if ( ! file_exists( $filepath ) ) {
            continue;
        }
        
        $html = file_get_contents( $filepath );
        if ( ! $html ) {
            continue;
        }
        
        $body_content = isi_extract_body_content( $html );
        $body_content = str_replace( $search_urls, $replace_urls, $body_content );
        
        $existing_page = get_page_by_path( $info['slug'] );
        $page_id = 0;
        
        if ( $existing_page ) {
            $page_id = $existing_page->ID;
            wp_update_post( array(
                'ID'           => $page_id,
                'post_content' => $body_content,
            ) );
        } else {
            $page_id = wp_insert_post( array(
                'post_title'   => $info['title'],
                'post_name'    => $info['slug'],
                'post_content' => $body_content,
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ) );
        }
        
        if ( $page_id ) {
            // Enregistrer les données structurelles d'Elementor pour édition directe
            $elementor_json = isi_generate_elementor_json( $body_content );
            update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
            update_post_meta( $page_id, '_elementor_data', $elementor_json );
            
            if ( ! empty( $info['is_front'] ) ) {
                update_option( 'show_on_front', 'page' );
                update_option( 'page_on_front', $page_id );
            }
        }
    }
    
    update_option( 'isi_maquettes_imported', true );
}
add_action( 'admin_init', 'isi_auto_import_maquettes' );