<?php
/**
 * The template for displaying the header
 *
 * @package hello-elementor-isi
 */

defined( 'ABSPATH' ) || die();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-surface font-body text-gray-900 antialiased'); ?>>

<?php
wp_body_open();

// Determine active page
$current_slug = '';
if ( is_page() ) {
    global $post;
    $current_slug = $post->post_name;
} elseif ( is_front_page() || is_home() ) {
    $current_slug = 'accueil';
}

// Helper to set active classes
if ( ! function_exists( 'isi_nav_class' ) ) {
    function isi_nav_class( $slug, $current_slug ) {
        $is_active = ( $slug === $current_slug );
        if ( $slug === 'accueil' && ( is_front_page() || is_home() ) ) {
            $is_active = true;
        }
        
        if ( $is_active ) {
            return 'nav-link active font-display font-semibold text-sm text-primary';
        } else {
            return 'nav-link font-display font-medium text-sm text-slate-600 hover:text-primary transition-colors';
        }
    }
}
?>

<!-- ===================== HEADER ===================== -->
<header id="top" class="bg-white/95 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-sm">
  <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">

    <!-- Logo -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-3 group flex-shrink-0">
      <div class="w-11 h-11 bg-primary rounded-xl flex items-center justify-center text-white font-black text-[15px] shadow-lg group-hover:bg-primary-mid transition-colors duration-200">
        IS
      </div>
      <div class="hidden sm:block">
        <div class="font-display font-extrabold text-xl text-primary tracking-tight leading-none">ISI SUPTECH</div>
        <div class="text-[10px] text-slate-400 font-semibold tracking-widest uppercase">Institut Superieur d'Informatique</div>
      </div>
    </a>

    <!-- Navigation -->
    <nav class="hidden lg:flex items-center gap-8">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo esc_attr( isi_nav_class( 'accueil', $current_slug ) ); ?>">Accueil</a>
      <a href="<?php echo esc_url( home_url( '/formations/' ) ); ?>" class="<?php echo esc_attr( isi_nav_class( 'formations', $current_slug ) ); ?>">Formations</a>
      <a href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>" class="<?php echo esc_attr( isi_nav_class( 'admissions', $current_slug ) ); ?>">Admissions</a>
      <a href="<?php echo esc_url( home_url( '/vie-etudiante/' ) ); ?>" class="<?php echo esc_attr( isi_nav_class( 'vie-etudiante', $current_slug ) ); ?>">Vie Etudiante</a>
      <a href="<?php echo esc_url( home_url( '/a-propos/' ) ); ?>" class="<?php echo esc_attr( isi_nav_class( 'a-propos', $current_slug ) ); ?>">A Propos</a>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="<?php echo esc_attr( isi_nav_class( 'contact', $current_slug ) ); ?>">Contact</a>
    </nav>

    <!-- Actions -->
    <div class="flex items-center gap-3">
      <a href="#" class="hidden md:inline text-sm font-semibold text-slate-500 hover:text-primary transition-colors px-3">Espace Etudiant</a>
      <a href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>" class="bg-primary hover:bg-primary-mid text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow-md hover:shadow-lg transition-all active:scale-95">
        S'inscrire
      </a>
    </div>
  </div>
</header>
