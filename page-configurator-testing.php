<?php


$args = [
    'wfPage' => '649826f6087b6a57aaa5a693',
    'body' => 'body-2',
    'head' => 'head/front-page',
];   

if (function_exists('udesly_set_frontend_editor_data')) {
    udesly_set_frontend_editor_data('page-configurator-testing');
}
     
get_header('', $args);

/* Start the Loop */
while ( have_posts() ) :
    the_post();
    udesly_get_content_template( 'page-configurator-testing' );
endwhile;
// End of the loop.

$args = [
  'footer' => 'footer/page-configurator',
];  

if (function_exists('udesly_output_frontend_editor_data')) {
     udesly_output_frontend_editor_data('page-configurator-testing');
}

get_footer('', $args);
