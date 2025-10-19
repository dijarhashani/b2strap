<?php


$args = [
    'wfPage' => '6446868c20b27c17ecbc2000',
    'body' => 'body',
    'head' => 'head/front-page',
];   

if (function_exists('udesly_set_frontend_editor_data')) {
    udesly_set_frontend_editor_data('single-product');
}
     
get_header('', $args);

/* Start the Loop */
while ( have_posts() ) :
    the_post();
    udesly_get_content_template( 'single-product' );
endwhile;
// End of the loop.

$args = [
  'footer' => 'footer/single-product',
];  

if (function_exists('udesly_output_frontend_editor_data')) {
     udesly_output_frontend_editor_data('single-product');
}

get_footer('', $args);
