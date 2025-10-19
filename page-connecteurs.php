<?php


$args = [
    'wfPage' => '6467914f7bc477f1ffcf1a54',
    'body' => 'body',
    'head' => 'head/front-page',
];   

if (function_exists('udesly_set_frontend_editor_data')) {
    udesly_set_frontend_editor_data('page-connecteurs');
}
     
get_header('', $args);

/* Start the Loop */
while ( have_posts() ) :
    the_post();
    udesly_get_content_template( 'page-connecteurs' );
endwhile;
// End of the loop.

$args = [
  'footer' => 'footer/page-style-guide',
];  

if (function_exists('udesly_output_frontend_editor_data')) {
     udesly_output_frontend_editor_data('page-connecteurs');
}

get_footer('', $args);
