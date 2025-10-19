<?php


$args = [
    'wfPage' => '64a332dc7457503c5bdd496a',
    'body' => 'body-2',
    'head' => 'head/front-page',
];   

if (function_exists('udesly_set_frontend_editor_data')) {
    udesly_set_frontend_editor_data('page-configurator-test-v3');
}
     
get_header('', $args);

/* Start the Loop */
while ( have_posts() ) :
    the_post();
    udesly_get_content_template( 'page-configurator-test-v3' );
endwhile;
// End of the loop.

$args = [
  'footer' => 'footer/page-configurator',
];  

if (function_exists('udesly_output_frontend_editor_data')) {
     udesly_output_frontend_editor_data('page-configurator-test-v3');
}

get_footer('', $args);
