<?php


$args = [
    'wfPage' => '644ecd120aef4316a932c2e5',
    'body' => '',
    'head' => 'head/front-page',
];   

if (function_exists('udesly_set_frontend_editor_data')) {
    udesly_set_frontend_editor_data('page-conditions-generales-de-vente');
}
     
get_header('', $args);

/* Start the Loop */
while ( have_posts() ) :
    the_post();
    udesly_get_content_template( 'page-conditions-generales-de-vente' );
endwhile;
// End of the loop.

$args = [
  'footer' => 'footer/page-style-guide',
];  

if (function_exists('udesly_output_frontend_editor_data')) {
     udesly_output_frontend_editor_data('page-conditions-generales-de-vente');
}

get_footer('', $args);
