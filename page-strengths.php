<?php
get_header();
$main = sakamoto_test_get_static_main('strengths.html');
echo sakamoto_test_transform_static_html($main);
get_footer();
