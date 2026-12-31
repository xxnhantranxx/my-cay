<?php
get_header();

$current_term = get_queried_object();
$term_name = ($current_term && !empty($current_term->name)) ? $current_term->name : 'Thực đơn';
$term_desc = ($current_term && !empty($current_term->description)) ? trim((string) $current_term->description) : '';

echo do_shortcode('[section label="Banner Top" padding="0px" class="section_page_banner"]
    [BannerWebsite img="388" class="banner-page"]
        <h2>' . esc_html($term_name) . '</h2>
    [/BannerWebsite]
[/section]');
?>

<section class="section MenuTaxonomyArchive">
    <div class="section-bg fill"></div>
    <div class="section-content relative">
        <?php if ($term_desc !== '') : ?>
        <div class="row row-small mt-r1">
            <div class="col large-12 medium-12 small-12 pb-0">
                <div class="col-inner">
                    <div class="menu-taxonomy-desc"><?php echo wp_kses_post($term_desc); ?></div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row row-small mt-r2">
            <div class="col large-12 medium-12 small-12 pb-0">
                <div class="col-inner">
                    <?php if (have_posts()) : ?>
                        <div class="menu-taxonomy-grid">
                            <?php
                            while (have_posts()) :
                                the_post();
                                echo menu_section_render_card(get_post(), false);
                            endwhile;
                            ?>
                        </div>

                        <div class="pagination-cntt">
                            <?php flatsome_posts_pagination(); ?>
                        </div>
                    <?php else : ?>
                        <p class="menu-taxonomy-empty">Chưa có món ăn nào trong danh mục này.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
