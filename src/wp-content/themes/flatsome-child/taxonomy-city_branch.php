<?php
get_header();

$current_term = get_queried_object();
$term_id = ($current_term && !empty($current_term->term_id)) ? (int) $current_term->term_id : 0;
$term_name = ($current_term && !empty($current_term->name)) ? $current_term->name : '';
$banner_title = $term_name !== '' ? ('Chi nhánh ' . $term_name) : 'Chi nhánh';

echo do_shortcode('[section label="Banner Top" padding="0px" class="section_page_banner"]
    [BannerWebsite img="388" class="banner-page"]
        <h2>' . esc_html($banner_title) . '</h2>
    [/BannerWebsite]
[/section]');

get_template_part('template-parts/branch-locator', null, array(
    'show_filter' => false,
    'term_id'     => $term_id,
    'empty_text'  => 'Chưa có chi nhánh nào tại khu vực này.',
));

get_footer();
