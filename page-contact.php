<?php
get_header();
$main = sakamoto_test_get_static_main('contact.html');
echo sakamoto_test_transform_static_html($main);
get_footer();
