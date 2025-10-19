<?php


$args = [
    'wfPage' => '6446868c20b27c0501bc2001',
    'body' => 'body',
    'head' => 'head/front-page',
];   

if (function_exists('udesly_set_frontend_editor_data')) {
    udesly_set_frontend_editor_data('taxonomy-product_cat');
}
     
get_header('', $args);

udesly_get_content_template( 'taxonomy-product_cat' );

$args = [
  'footer' => 'footer/page-style-guide',
];  

if (function_exists('udesly_output_frontend_editor_data')) {
     udesly_output_frontend_editor_data('taxonomy-product_cat');
}

get_footer('', $args);
