<?php
/**
 * The main template file
 *
 * @package hello-elementor-isi
 */

defined( 'ABSPATH' ) || die();

get_header();

if ( have_posts() ) :
    while ( have_posts() ) :
        the_post();
        the_content();
    endwhile;
endif;

get_footer();
