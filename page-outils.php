<?php


$args = [
    'wfPage' => '646791e86dc927d70b66986a',
    'body' => 'body',
    'head' => 'head/front-page',
];   

if (function_exists('udesly_set_frontend_editor_data')) {
    udesly_set_frontend_editor_data('page-outils');
}
     
get_header('', $args);

/* Start the Loop */
while ( have_posts() ) :
    the_post();
    udesly_get_content_template( 'page-outils' );
endwhile;
// End of the loop.

$args = [
  'footer' => 'footer/page-style-guide',
];  

if (function_exists('udesly_output_frontend_editor_data')) {
     udesly_output_frontend_editor_data('page-outils');
}

get_footer('', $args);
