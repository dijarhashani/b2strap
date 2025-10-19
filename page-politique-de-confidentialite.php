<?php


$args = [
    'wfPage' => '644eceddaf439c1a77c4a2c0',
    'body' => '',
    'head' => 'head/front-page',
];   

if (function_exists('udesly_set_frontend_editor_data')) {
    udesly_set_frontend_editor_data('page-politique-de-confidentialite');
}
     
get_header('', $args);

/* Start the Loop */
while ( have_posts() ) :
    the_post();
    udesly_get_content_template( 'page-politique-de-confidentialite' );
endwhile;
// End of the loop.

$args = [
  'footer' => 'footer/page-style-guide',
];  

if (function_exists('udesly_output_frontend_editor_data')) {
     udesly_output_frontend_editor_data('page-politique-de-confidentialite');
}

get_footer('', $args);
