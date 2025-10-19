<?php


$args = [
    'wfPage' => '6446868c20b27c71c5bc200f',
    'body' => '',
    'head' => 'head/front-page',
];   

if (function_exists('udesly_set_frontend_editor_data')) {
    udesly_set_frontend_editor_data('thank-you');
}
     
get_header('', $args);

udesly_get_content_template( 'thank-you' );

$args = [
  'footer' => 'footer/page-style-guide',
];  

if (function_exists('udesly_output_frontend_editor_data')) {
     udesly_output_frontend_editor_data('thank-you');
}

get_footer('', $args);
