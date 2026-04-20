<?php
get_header();
$main = sakamoto_test_get_static_main('recruitment.html');
echo sakamoto_test_transform_static_html($main);
get_footer();
