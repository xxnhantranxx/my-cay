<?php
function SearchButton()
{
    ob_start();?>
<div class="SearchButton">
    <div class="icon-search-customize" aria-label="Search">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/img/icons/icon_search.svg" alt="Search"
            class="search-icon">
    </div>
    <div class="content-search">
        <?php echo get_search_form(); ?>
    </div>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}
add_shortcode('SearchButton', 'SearchButton');


// Language Switcher (GTranslate: VI / EN)
function LanguageSwitcher()
{
    static $assets_rendered = false;

    $vi_link = shortcode_exists('gt-link')
        ? do_shortcode('[gt-link lang="vi" label="VI" widget_look="lang_codes"]')
        : '<a href="#" data-gt-lang="vi" class="gt-current-lang notranslate">VI</a>';

    $en_link = shortcode_exists('gt-link')
        ? do_shortcode('[gt-link lang="en" label="EN" widget_look="lang_codes"]')
        : '<a href="#" data-gt-lang="en" class="notranslate">EN</a>';

    // Xác định ngôn ngữ mặc định ban đầu từ cấu hình GTranslate
    $gt_options = get_option('GTranslate');
    $default_lang = !empty($gt_options['default_language']) ? strtolower($gt_options['default_language']) : 'vi';
    $initial_label = ($default_lang === 'en') ? 'EN' : 'VI';

    ob_start();
    if (!$assets_rendered) :
        $assets_rendered = true;
    ?>
<style>
.gt-lang-switcher {
    position: relative;
    display: inline-flex;
    align-items: center;
    z-index: 99;
}

.gt-lang-switcher .gt-lang-trigger {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0;
    margin: 0;
    min-height: 0;
    height: auto;
    border: none;
    background: transparent;
    color: #F8D18A;
    font-family: inherit;
    font-size: 15px;
    font-weight: 500;
    line-height: 1;
    letter-spacing: 0.02em;
    cursor: pointer;
    text-transform: uppercase;
    box-shadow: none;
}

.gt-lang-switcher .gt-lang-trigger:hover,
.gt-lang-switcher .gt-lang-trigger:focus {
    color: #F8D18A;
    background: transparent;
    outline: none;
    opacity: 0.9;
}

.gt-lang-switcher .gt-lang-trigger i {
    color: #F8D18A;
    font-size: 16px;
    line-height: 1;
}

.gt-lang-switcher .gt-lang-dropdown {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    min-width: 72px;
    margin: 0;
    padding: 4px 0;
    list-style: none;
    background: #2b0707;
    border: 1px solid rgba(248, 209, 138, 0.3);
    border-radius: 6px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.28);
    opacity: 0;
    visibility: hidden;
    transform: translateY(-4px);
    transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
    z-index: 9999;
}

.gt-lang-switcher.is-open .gt-lang-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.gt-lang-switcher .gt-lang-dropdown li {
    margin: 0;
    padding: 0;
}

.gt-lang-switcher .gt-lang-dropdown a {
    display: block;
    padding: 6px 14px;
    color: #F8D18A;
    font-size: 14px;
    font-weight: 400;
    text-align: center;
    text-decoration: none;
    transition: background-color 0.15s ease;
}

.gt-lang-switcher .gt-lang-dropdown a:hover {
    background: rgba(248, 209, 138, 0.14);
    color: #F8D18A;
}

.gt-lang-switcher .gt-lang-dropdown a.gt-current-lang {
    font-weight: 700;
    background: rgba(248, 209, 138, 0.1);
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var switchers = document.querySelectorAll('.gt-lang-switcher');
    if (!switchers.length) return;

    function syncSwitcherLabel(switcher) {
        var labelEl = switcher.querySelector('.gt-lang-current');
        if (!labelEl) return;

        var activeLink = switcher.querySelector('.gt-lang-dropdown a.gt-current-lang');
        if (activeLink) {
            var code = (activeLink.getAttribute('data-gt-lang') || '').toUpperCase();
            if (code === 'VI' || code === 'EN') {
                labelEl.textContent = code;
            }
        }
    }

    switchers.forEach(function(switcher) {
        var trigger = switcher.querySelector('.gt-lang-trigger');
        if (!trigger) return;

        syncSwitcherLabel(switcher);

        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var isOpen = switcher.classList.contains('is-open');
            switchers.forEach(function(item) {
                item.classList.remove('is-open');
                var btn = item.querySelector('.gt-lang-trigger');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });
            if (!isOpen) {
                switcher.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });

        switcher.querySelectorAll('.gt-lang-dropdown a[data-gt-lang]').forEach(function(link) {
            link.addEventListener('click', function() {
                var langCode = (link.getAttribute('data-gt-lang') || '').toUpperCase();
                var labelEl = switcher.querySelector('.gt-lang-current');
                if (labelEl && (langCode === 'VI' || langCode === 'EN')) {
                    labelEl.textContent = langCode;
                }
                switcher.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
            });
        });
    });

    document.addEventListener('click', function(e) {
        switchers.forEach(function(switcher) {
            if (!switcher.contains(e.target)) {
                switcher.classList.remove('is-open');
                var trigger = switcher.querySelector('.gt-lang-trigger');
                if (trigger) trigger.setAttribute('aria-expanded', 'false');
            }
        });
    });
});
</script>
<?php endif; ?>
<div class="gt-lang-switcher notranslate">
    <button type="button" class="gt-lang-trigger" aria-haspopup="true" aria-expanded="false">
        <span class="gt-lang-current"><?php echo esc_html($initial_label); ?></span>
        <i class="fa-light fa-globe" aria-hidden="true"></i>
    </button>
    <ul class="gt-lang-dropdown">
        <li><?php echo $vi_link; ?></li>
        <li><?php echo $en_link; ?></li>
    </ul>
</div>
<?php
    $contentShortcode = ob_get_contents();
    ob_end_clean();
    return $contentShortcode;
}
add_shortcode('LanguageSwitcher', 'LanguageSwitcher');