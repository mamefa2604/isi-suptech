<?php
/**
 * The template for displaying all pages
 *
 * @package hello-elementor-isi
 */

defined( 'ABSPATH' ) || die();

get_header();

while ( have_posts() ) :
    the_post();
    the_content();
endwhile;

get_footer();
