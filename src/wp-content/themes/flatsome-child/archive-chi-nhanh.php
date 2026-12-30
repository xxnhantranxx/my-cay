<?php
get_header();

echo do_shortcode('[section label="Banner Top" padding="0px" class="section_page_banner"]
    [BannerWebsite img="388" class="banner-page"]
        <h2>Chi nhánh</h2>
    [/BannerWebsite]
[/section]');

get_template_part('template-parts/branch-locator', null, array(
    'show_filter' => true,
    'term_id'     => 0,
    'empty_text'  => 'Chưa có chi nhánh nào.',
));

get_footer();
