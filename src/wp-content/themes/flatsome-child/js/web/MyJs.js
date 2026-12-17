jQuery(document).ready(function ($) {
    // Tự động thiết lập delay tăng dần cho các card-overview
    // Item đầu tiên: 0s, item thứ 2: 0.2s, item thứ 3: 0.4s, ...
    $('.card-overview').each(function (index) {
        var delay = (index * 0.2).toFixed(1) + 's';
        $(this).attr('data-wow-delay', delay);
    });

    // Khởi tạo WowJs
    wow = new WOW(
        {
            boxClass: 'wow',      // default
            animateClass: 'animated', // default
            offset: 0,          // default
            mobile: true,       // default
            live: true        // default
        }
    )
    wow.init();

    $('.arcontactus-message-button').click(function () {
        $('.messangers-block').toggleClass('show-messageners-block');
        $(this).children('.icons').toggleClass('show-messageners-block');
        $(this).children('.arcontactus-close').toggleClass('show-messageners-block');
    });

    // Hàm khởi tạo select2
    function initSelect2() {
        $('.wpc-filters-widget-select').each(function () {
            // Kiểm tra xem đã được khởi tạo select2 chưa
            if (!$(this).hasClass('select2-hidden-accessible')) {
                $(this).select2({
                    minimumResultsForSearch: -1,
                    theme: "custom",
                    containerCssClass: ':all:',
                });
            }
        });
    }

    // Khởi tạo select2 lần đầu
    initSelect2();

    // Lắng nghe sự kiện thay đổi DOM để rebuild select2
    var observer = new MutationObserver(function (mutations) {
        var shouldRebuild = false;
        mutations.forEach(function (mutation) {
            if (mutation.addedNodes.length > 0) {
                // Kiểm tra xem có element mới chứa class wpc-filters-widget-select không
                $(mutation.addedNodes).find('.wpc-filters-widget-select').each(function () {
                    if (!$(this).hasClass('select2-hidden-accessible')) {
                        shouldRebuild = true;
                    }
                });
                // Kiểm tra chính node được thêm vào
                $(mutation.addedNodes).filter('.wpc-filters-widget-select').each(function () {
                    if (!$(this).hasClass('select2-hidden-accessible')) {
                        shouldRebuild = true;
                    }
                });
            }
        });
        if (shouldRebuild) {
            initSelect2();
        }
    });

    // Bắt đầu quan sát thay đổi trong body
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
    // $('.wpcf7-select').select2({
    //     minimumResultsForSearch: -1,
    //     theme: "custom",
    //     containerCssClass: ':all:',
    // });

    // Hàm khởi tạo Masonry sau khi tất cả hình ảnh đã load xong
    function initMasonry($grid) {
        // Kiểm tra xem grid đã có Masonry instance chưa
        if ($grid.data('masonry')) {
            // Nếu đã có, destroy instance cũ trước khi tạo mới
            $grid.masonry('destroy');
        }

        // Lấy tất cả hình ảnh trong grid
        var $images = $grid.find('img');
        var imagesCount = $images.length;

        // Hàm khởi tạo Masonry
        function setupMasonry() {
            $grid.masonry({
                itemSelector: '.grid-item',
                columnWidth: '.grid-item',
                percentPosition: true,
                gutter: 15
            });
        }

        // Nếu không có hình ảnh nào, khởi tạo Masonry ngay
        if (imagesCount === 0) {
            setupMasonry();
            return;
        }

        // Đếm số hình ảnh đã load xong
        var loadedCount = 0;

        // Hàm kiểm tra xem tất cả hình ảnh đã load chưa
        function checkImagesLoaded() {
            loadedCount++;
            if (loadedCount === imagesCount) {
                // Tất cả hình ảnh đã load xong, khởi tạo Masonry
                setupMasonry();
            }
        }

        // Lắng nghe sự kiện load của từng hình ảnh
        $images.each(function () {
            var $img = $(this);

            // Nếu hình ảnh đã load xong (cached), tăng counter ngay
            if ($img[0].complete && $img[0].naturalHeight !== 0) {
                checkImagesLoaded();
            } else {
                // Lắng nghe sự kiện load
                $img.one('load', checkImagesLoaded);

                // Xử lý trường hợp lỗi load hình ảnh
                $img.one('error', checkImagesLoaded);
            }
        });
    }

    // Khởi tạo Masonry cho tất cả grid hiện có
    $('.grid').each(function () {
        var $grid = $(this);
        // Đánh dấu grid đã được khởi tạo
        if (!$grid.hasClass('masonry-initialized')) {
            $grid.addClass('masonry-initialized');
            initMasonry($grid);
        }
    });

    // Khởi tạo lại Masonry khi có grid mới được thêm vào
    var masonryObserver = new MutationObserver(function (mutations) {
        var hasNewGrid = false;
        mutations.forEach(function (mutation) {
            if (mutation.addedNodes.length > 0) {
                $(mutation.addedNodes).find('.grid').each(function () {
                    var $grid = $(this);
                    if (!$grid.hasClass('masonry-initialized')) {
                        hasNewGrid = true;
                        $grid.addClass('masonry-initialized');
                        initMasonry($grid);
                    }
                });
                // Kiểm tra chính node được thêm vào
                $(mutation.addedNodes).filter('.grid').each(function () {
                    var $grid = $(this);
                    if (!$grid.hasClass('masonry-initialized')) {
                        hasNewGrid = true;
                        $grid.addClass('masonry-initialized');
                        initMasonry($grid);
                    }
                });
            }
        });
    });

    // Quan sát thay đổi trong body để khởi tạo lại Masonry
    masonryObserver.observe(document.body, {
        childList: true,
        subtree: true
    });

    // Toggle FAQ items
    function initFaqsToggle() {
        $('.FaqsItem .heading-faq').off('click').on('click', function () {
            var $faqItem = $(this).closest('.FaqsItem');
            var $otherItems = $('.FaqsItem').not($faqItem);

            // Toggle class active cho item hiện tại
            $faqItem.toggleClass('active');

            // Đóng các item khác nếu muốn accordion style (mở 1 đóng các cái khác)
            if ($faqItem.hasClass('active')) {
                $otherItems.removeClass('active');
            }
        });

        // Mở item đầu tiên mặc định
        var $firstItem = $('.FaqsItem').first();
        if ($firstItem.length && !$firstItem.hasClass('active')) {
            $firstItem.addClass('active');
            // $firstItem.find('.content-faq').show();
        }
    }

    // Khởi tạo FAQ toggle lần đầu
    initFaqsToggle();

    // Khởi tạo lại FAQ toggle khi có DOM mới được thêm vào
    var faqObserver = new MutationObserver(function (mutations) {
        var hasNewFaqs = false;
        mutations.forEach(function (mutation) {
            if (mutation.addedNodes.length > 0) {
                $(mutation.addedNodes).find('.FaqsItem').each(function () {
                    if (!$(this).hasClass('faq-initialized')) {
                        hasNewFaqs = true;
                        $(this).addClass('faq-initialized');
                    }
                });
                $(mutation.addedNodes).filter('.FaqsItem').each(function () {
                    if (!$(this).hasClass('faq-initialized')) {
                        hasNewFaqs = true;
                        $(this).addClass('faq-initialized');
                    }
                });
            }
        });
        if (hasNewFaqs) {
            initFaqsToggle();
        }
    });

    // Quan sát thay đổi trong body để khởi tạo lại FAQ toggle
    faqObserver.observe(document.body, {
        childList: true,
        subtree: true
    });

    // Di chuyển #price-tour vào trong ._4iby (form CF7)
    function movePriceTourTo4iby() {
        var $priceTour = $('#price-tour');
        var $target4iby = $('._4iby');

        // Kiểm tra nếu cả hai element đều tồn tại và price-tour chưa được di chuyển
        if ($priceTour.length && $target4iby.length && $priceTour.parent().hasClass('_4iby') === false) {
            // Di chuyển #price-tour vào trong ._4iby
            $priceTour.appendTo($target4iby);
        }
    }

    // Thực hiện di chuyển ngay khi DOM ready
    movePriceTourTo4iby();

    // Quan sát thay đổi DOM để di chuyển khi form CF7 được render
    var priceTourObserver = new MutationObserver(function (mutations) {
        var shouldMove = false;
        mutations.forEach(function (mutation) {
            if (mutation.addedNodes.length > 0) {
                // Kiểm tra xem có element ._4iby mới được thêm vào không
                $(mutation.addedNodes).find('._4iby').each(function () {
                    if ($('#price-tour').length && $(this).find('#price-tour').length === 0) {
                        shouldMove = true;
                    }
                });
                // Kiểm tra chính node được thêm vào
                $(mutation.addedNodes).filter('._4iby').each(function () {
                    if ($('#price-tour').length && $(this).find('#price-tour').length === 0) {
                        shouldMove = true;
                    }
                });
            }
        });
        if (shouldMove) {
            movePriceTourTo4iby();
        }
    });

    // Quan sát thay đổi trong body để di chuyển price-tour
    priceTourObserver.observe(document.body, {
        childList: true,
        subtree: true
    });

    // Xử lý tab switching cho FaqsPanel
    function initFaqsPanelTabs() {
        $('.FaqsPanel .tab-head-item').off('click.tabSwitch').on('click.tabSwitch', function () {
            var $clickedTab = $(this);
            var $faqsPanel = $clickedTab.closest('.FaqsPanel');
            var tabIndex = $clickedTab.index();

            // Xóa class active từ tất cả tab-head-item
            $faqsPanel.find('.tab-head-item').removeClass('active');

            // Thêm class active cho tab được click
            $clickedTab.addClass('active');

            // Xóa class active từ tất cả tab-content
            $faqsPanel.find('.tab-content').removeClass('active');

            // Thêm class active cho tab-content tương ứng
            $faqsPanel.find('.tab-content').eq(tabIndex).addClass('active');
        });
    }

    // Khởi tạo tab switching lần đầu
    initFaqsPanelTabs();

    // Khởi tạo lại tab switching khi có DOM mới được thêm vào
    var tabObserver = new MutationObserver(function (mutations) {
        var hasNewTabs = false;
        mutations.forEach(function (mutation) {
            if (mutation.addedNodes.length > 0) {
                $(mutation.addedNodes).find('.FaqsPanel').each(function () {
                    if (!$(this).hasClass('tab-initialized')) {
                        hasNewTabs = true;
                        $(this).addClass('tab-initialized');
                    }
                });
                $(mutation.addedNodes).filter('.FaqsPanel').each(function () {
                    if (!$(this).hasClass('tab-initialized')) {
                        hasNewTabs = true;
                        $(this).addClass('tab-initialized');
                    }
                });
            }
        });
        if (hasNewTabs) {
            initFaqsPanelTabs();
        }
    });

    // Quan sát thay đổi trong body để khởi tạo lại tab switching
    tabObserver.observe(document.body, {
        childList: true,
        subtree: true
    });

    $('.SharePost ._2lfc').off('click').on('click', function (e) {
        e.stopPropagation(); // Ngăn event bubble lên document
        $(this).closest('.SharePost').find('._2dzo').show();
    });

    // Ẩn ._2dzo khi click ra ngoài
    $(document).off('click.sharePost').on('click.sharePost', function (e) {
        // Kiểm tra xem click có nằm trong .SharePost hay không
        if (!$(e.target).closest('.SharePost').length) {
            $('.SharePost ._2dzo').hide();
        }
    });

    // Ngăn ẩn khi click vào bên trong ._2dzo
    $('.SharePost ._2dzo').off('click').on('click', function (e) {
        e.stopPropagation(); // Ngăn event bubble lên document
    });

    let mousedownInsideSearch = false;

    // Theo dõi vị trí mousedown để tránh việc kéo chuột (drag/hold) làm tắt popup
    $(document).off('mousedown.searchTrack').on('mousedown.searchTrack', function (e) {
        mousedownInsideSearch = $(e.target).closest('.content-search, .icon-search-customize').length > 0;
    });

    $('.icon-search-customize').off('click').on('click', function (e) {
        e.stopPropagation(); // Ngăn event bubble lên document
        $('.content-search').show();
        $('.overlay-footer').show();
    });

    // Ẩn .content-search khi click ra ngoài
    $(document).off('click.contentSearch').on('click.contentSearch', function (e) {
        // Kiểm tra xem click có nằm trong .content-search hoặc .icon-search-customize hay không
        if (!$(e.target).closest('.content-search').length && !$(e.target).closest('.icon-search-customize').length) {
            $('.content-search').hide();
            $('.overlay-footer').hide();
        }
    });

    // Ngăn ẩn khi click vào bên trong .content-search
    $('.content-search').off('click').on('click', function (e) {
        e.stopPropagation(); // Ngăn event bubble lên document
    });
    $('.overlay-footer').off('click').on('click', function (e) {
        e.stopPropagation(); // Ngăn event bubble lên document
        $('.content-search').hide();
        $('.overlay-footer').hide();
    });

    // Cấu hình mapping giữa data-* attributes và format text
    var bookingDataConfig = {
        'data-concept': {
            format: 'Tôi quan tâm: {value}',
            inputName: 'text-644'
        },
        'data-package': {
            format: 'Tôi quan tâm: {value}',
            inputName: 'text-644'
        },
        'data-package-video': {
            format: 'Tôi quan tâm: {value}',
            inputName: 'text-644'
        },
        'data-package-tour': {
            format: 'Tôi quan tâm: {value}',
            inputName: 'text-644'
        },
        'data-package-thue-trang-phuc': {
            format: 'Tôi quan tâm Thuê: {value}',
            inputName: 'text-644'
        },
        'data-package-make-up': {
            format: 'Tôi quan tâm: Makeup - {value}',
            inputName: 'text-644'
        },
        'data-tour': {
            format: 'Tôi quan tâm: {value}',
            inputName: 'text-314'
        },
        // Có thể thêm các data-* khác ở đây:
        // 'data-tour': {
        //     format: 'Tôi quan tâm: {value}',
        //     inputName: 'text-644'
        // },
        // 'data-service': {
        //     format: 'Tôi quan tâm: {value}',
        //     inputName: 'text-644'
        // }
    };

    // Hàm format giá trị theo config
    function formatBookingValue(value, format) {
        return format.replace('{value}', value);
    }

    // Hàm gán giá trị vào input
    function setValueToInput(value, inputName, format) {
        var $input = $('input[name="' + inputName + '"]');

        if ($input.length) {
            // Format giá trị
            var formattedValue = formatBookingValue(value, format);

            // Gán giá trị vào input
            $input.val(formattedValue);

            // Trigger change event để các plugin/form handler có thể nhận biết
            $input.trigger('change');
        }
    }

    // Hàm xử lý click button Booking với data-* attribute
    function handleBookingClick(dataAttr, value, config) {
        if (!value || !config) {
            return;
        }

        // Gán giá trị vào input ngay lập tức
        setValueToInput(value, config.inputName, config.format);

        // Nếu form chưa được render, đợi một chút rồi thử lại
        setTimeout(function () {
            setValueToInput(value, config.inputName, config.format);
        }, 500);

        // Quan sát DOM để gán giá trị khi form được render
        var formObserver = new MutationObserver(function (mutations) {
            var $input = $('input[name="' + config.inputName + '"]');
            if ($input.length && !$input.val()) {
                setValueToInput(value, config.inputName, config.format);
            }
        });

        // Quan sát trong 5 giây để đảm bảo form được render
        formObserver.observe(document.body, {
            childList: true,
            subtree: true
        });

        setTimeout(function () {
            formObserver.disconnect();
        }, 5000);
    }

    // Đảm bảo button Booking không bị bind lightbox
    function unbindLightboxFromBookingButtons() {
        $('.button.Booking').each(function () {
            var $button = $(this);
            // Unbind các event lightbox có thể có
            $button.off('click.magnificPopup');
            $button.off('click.lightbox');
            // Thêm attribute để Flatsome không bind lightbox
            $button.attr('data-no-lightbox', 'true');
        });
    }

    // Khởi tạo ngay khi DOM ready
    unbindLightboxFromBookingButtons();

    // Quan sát DOM để unbind lightbox cho các button Booking mới
    var bookingButtonObserver = new MutationObserver(function (mutations) {
        var hasNewBookingButtons = false;
        mutations.forEach(function (mutation) {
            if (mutation.addedNodes.length > 0) {
                $(mutation.addedNodes).find('.button.Booking').each(function () {
                    if (!$(this).attr('data-no-lightbox')) {
                        hasNewBookingButtons = true;
                    }
                });
                $(mutation.addedNodes).filter('.button.Booking').each(function () {
                    if (!$(this).attr('data-no-lightbox')) {
                        hasNewBookingButtons = true;
                    }
                });
            }
        });
        if (hasNewBookingButtons) {
            unbindLightboxFromBookingButtons();
        }
    });

    bookingButtonObserver.observe(document.body, {
        childList: true,
        subtree: true
    });

    // Xử lý click event cho button Booking với tất cả các data-* attributes
    $(document).off('click', '.button.Booking').on('click', '.button.Booking', function (e) {
        // Đóng lightbox nếu đang mở
        if (typeof $.magnificPopup !== 'undefined' && $.magnificPopup.instance && $.magnificPopup.instance.isOpen) {
            $.magnificPopup.close();
        }

        e.preventDefault(); // Ngăn chặn hành vi mặc định của link
        e.stopPropagation(); // Ngăn event bubbling
        e.stopImmediatePropagation(); // Ngăn các event handler khác

        var $button = $(this);

        // Duyệt qua tất cả các config để tìm data-* attribute có giá trị
        for (var dataAttr in bookingDataConfig) {
            if (bookingDataConfig.hasOwnProperty(dataAttr)) {
                var value = $button.attr(dataAttr);
                if (value) {
                    var config = bookingDataConfig[dataAttr];
                    handleBookingClick(dataAttr, value, config);

                    // Scroll đến form nếu có href="#booking_package" hoặc href="#booking_album"
                    var href = $button.attr('href');
                    if (href && (href === '#booking_package' || href === '#booking_album')) {
                        // Đợi một chút để đảm bảo form đã được render và lightbox đã đóng
                        setTimeout(function () {
                            var $target = $(href);
                            if ($target.length) {
                                $('html, body').animate({
                                    scrollTop: $target.offset().top - 100
                                }, 500);
                            }
                        }, 500);
                    }

                    break; // Chỉ xử lý data-* đầu tiên tìm thấy
                }
            }
        }

        return false; // Ngăn chặn mọi hành vi mặc định
    });

    // --- Hiệu ứng cuộn dọc logo_partner trên desktop kiểu delay auto run ---
    function initLogoPartnerVerticalScroll() {
        var $cols = $('.s7_r2 .s7_r2_c');
        if ($cols.length === 0) return;

        $cols.each(function (index) {
            var $colInner = $(this).find('.col-inner');
            if ($colInner.hasClass('scroll-initialized')) return;
            $colInner.addClass('scroll-initialized');

            var $items = $colInner.find('.logo_partner');
            if ($items.length === 0) return;

            // Clone thêm DOM để chạy vô cực (áp dụng chung cả mobile/desktop để không bị ngắt quãng)
            $colInner.append($items.clone());
            $colInner.append($items.clone());

            var currentScroll = 0;
            var itemHeight = 0;
            var totalOriginalHeight = 0;

            function calculateHeight() {
                itemHeight = $items.first().outerHeight(true) || 110;
                totalOriginalHeight = itemHeight * $items.length;
            }

            calculateHeight();

            setInterval(function () {
                // Nếu là mobile, xoá css JS để nhường chỗ cho CSS chạy ngang ở responsive.scss
                if ($(window).width() <= 550) {
                    $colInner.css({
                        'transition': 'none',
                        'transform': ''
                    });
                    return;
                }

                calculateHeight();
                currentScroll -= itemHeight; // chạy lên
                $colInner.css('transition', 'transform 0.6s cubic-bezier(0.25, 1, 0.5, 1)');
                $colInner.css('transform', 'translateY(' + currentScroll + 'px)');

                setTimeout(function () {
                    if (Math.abs(currentScroll) >= totalOriginalHeight) {
                        $colInner.css('transition', 'none');
                        currentScroll = 0;
                        $colInner.css('transform', 'translateY(' + currentScroll + 'px)');
                    }
                }, 600);
            }, 5000); // Delay 5 giây sau đó mới chạy item tiếp theo
        });
    }

    setTimeout(initLogoPartnerVerticalScroll, 500); // Đợi DOM sẵn sàng

    // --- Hiệu ứng click đổi ảnh ở Section 4 ---
    function initSection4ImageSwitch() {
        var $iconBoxes = $('.iconbox_s4');
        var $images = $('.image_s4');

        if ($iconBoxes.length === 0 || $images.length === 0) return;

        // Cập nhật giao diện trỏ chuột cho iconbox_s4 để người dùng biết có thể click
        $iconBoxes.css('cursor', 'pointer');

        // Tìm iconbox đang có class active (mặc định)
        var $initialActive = $iconBoxes.filter('.active');
        if ($initialActive.length === 0) {
            $initialActive = $iconBoxes.first().addClass('active');
        }

        // Khởi tạo ảnh đầu tiên dựa trên class anh_
        var anchorClass = '';
        var classes = $initialActive.attr('class').split(' ');
        for (var i = 0; i < classes.length; i++) {
            if (classes[i].indexOf('anh_') === 0) {
                anchorClass = classes[i];
                break;
            }
        }

        if (anchorClass) {
            $images.removeClass('active');
            $images.filter('.' + anchorClass).addClass('active');
        }

        var autoplayTimer;

        function startAutoplay() {
            clearInterval(autoplayTimer);
            autoplayTimer = setInterval(function () {
                var currentIndex = $iconBoxes.index($iconBoxes.filter('.active'));
                var nextIndex = (currentIndex + 1) % $iconBoxes.length;
                $iconBoxes.eq(nextIndex).trigger('click', [true]);
            }, 3000);
        }

        // Bắt sự kiện click
        $iconBoxes.on('click', function (e, isAutoplay) {
            var $this = $(this);
            // Nếu click vào cái đang active thì bỏ qua
            if ($this.hasClass('active')) return;

            // Đổi màu / class active ở iconbox
            $iconBoxes.removeClass('active');
            $this.addClass('active');

            // Tìm class neo (anh_1, anh_2...)
            var currentAnchor = '';
            var currentClasses = $this.attr('class').split(' ');
            for (var j = 0; j < currentClasses.length; j++) {
                if (currentClasses[j].indexOf('anh_') === 0) {
                    currentAnchor = currentClasses[j];
                    break;
                }
            }

            // Đổi ảnh
            if (currentAnchor) {
                $images.removeClass('active');
                $images.filter('.' + currentAnchor).addClass('active');
            }

            if (!isAutoplay) {
                startAutoplay();
            }
        });

        startAutoplay();
    }

    // Đợi DOM render xong rồi mới khởi tạo
    setTimeout(initSection4ImageSwitch, 300);

    // ============================================================
    // Accordion Slider - UngDung
    // ============================================================
    function initAccordionUngDung() {
        var $accordion = $('#accordion-ung-dung');
        if ($accordion.length === 0 || $accordion.hasClass('accordion-ud-initialized')) return;
        $accordion.addClass('accordion-ud-initialized');

        var $items = $accordion.find('.UngDungItem');
        if ($items.length === 0) return;

        var autoplayTimer = null;
        var autoplayDelay = 3500; // ms
        var currentIndex = 0;

        // Hàm kích hoạt item theo index
        function activateItem(index) {
            $items.removeClass('is-active');
            $items.eq(index).addClass('is-active');
            currentIndex = index;
        }

        // Khởi tạo item đầu tiên
        activateItem(0);

        // Hàm bắt đầu autoplay
        function startAutoplay() {
            stopAutoplay();
            autoplayTimer = setInterval(function () {
                var nextIndex = (currentIndex + 1) % $items.length;
                activateItem(nextIndex);
            }, autoplayDelay);
        }

        // Hàm dừng autoplay
        function stopAutoplay() {
            if (autoplayTimer) {
                clearInterval(autoplayTimer);
                autoplayTimer = null;
            }
        }

        // Click để kích hoạt item
        $items.on('click', function () {
            var clickedIndex = parseInt($(this).data('index'));
            if (clickedIndex === currentIndex) return;
            activateItem(clickedIndex);
            // Restart autoplay sau khi click để tránh chuyển quá nhanh
            startAutoplay();
        });

        // Pause khi hover vào accordion
        $accordion.on('mouseenter', function () {
            stopAutoplay();
        });

        // Resume khi rời chuột khỏi accordion
        $accordion.on('mouseleave', function () {
            startAutoplay();
        });

        // Bắt đầu autoplay
        startAutoplay();
    }

    // Khởi tạo lần đầu sau khi DOM ready
    setTimeout(initAccordionUngDung, 300);

    // Quan sát DOM để khởi tạo lại khi component được render (UX Builder)
    var udObserver = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
            if (mutation.addedNodes.length > 0) {
                $(mutation.addedNodes).find('#accordion-ung-dung').each(function () {
                    var $acc = $(this);
                    if (!$acc.hasClass('accordion-ud-initialized')) {
                        initAccordionUngDung();
                    }
                });
            }
        });
    });

    udObserver.observe(document.body, {
        childList: true,
        subtree: true
    });

    // ============================================================
    // Counter Animation cho .count-run
    // ============================================================
    function initCounterAnimation() {
        var $counters = $('.count-run');
        if ($counters.length === 0) return;

        function startCounter($el) {
            var text = $el.text().trim();
            // Tách prefix, number (có thể có dấu phẩy hoặc chấm), suffix
            // Ví dụ: 50+ -> prefix: "", number: 50, suffix: "+"
            // >1,000 -> prefix: ">", number: 1,000, suffix: ""
            var match = text.match(/^([\D]*)(\d+(?:[.,]\d+)*)([\D]*)$/);

            if (match) {
                var prefix = match[1] || '';
                var numStr = match[2];
                var suffix = match[3] || '';

                var hasComma = numStr.indexOf(',') > -1;
                var hasDot = numStr.indexOf('.') > -1 && !hasComma;
                var rawNum = parseFloat(numStr.replace(/,/g, ''));
                if (isNaN(rawNum)) rawNum = 0;
                var isFloat = hasDot || rawNum % 1 !== 0;

                $({ countNum: 0 }).animate({ countNum: rawNum }, {
                    duration: 2000,
                    easing: 'swing',
                    step: function () {
                        var current = isFloat ? this.countNum.toFixed(1) : Math.floor(this.countNum);
                        if (hasComma) {
                            current = current.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                        }
                        $el.text(prefix + current + suffix);
                    },
                    complete: function () {
                        $el.text(text); // Khôi phục chính xác text ban đầu
                    }
                });
            }
        }

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        var $el = $(entry.target);
                        if ($el.hasClass('counted')) return;
                        $el.addClass('counted');

                        startCounter($el);
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });

            $counters.each(function () {
                observer.observe(this);
            });
        } else {
            // Fallback nếu trình duyệt không hỗ trợ IntersectionObserver
            $counters.each(function () {
                if (!$(this).hasClass('counted')) {
                    $(this).addClass('counted');
                    startCounter($(this));
                }
            });
        }
    }

    // Khởi tạo Counter Animation
    setTimeout(initCounterAnimation, 300);

    // Kiểm tra sessionStorage xem người dùng đã đóng prompt chưa
    if (!sessionStorage.getItem('arcontactusPromptClosed')) {
        // Hiện prompt sau 2 giây
        setTimeout(function () {
            $('.arcontactus-prompt').addClass('active');
        }, 2000);
    }

    $('.arcontactus-prompt-close').click(function () {
        $('.arcontactus-prompt').removeClass('active');
        // Lưu trạng thái vào sessionStorage để không hiện lại trong phiên này
        sessionStorage.setItem('arcontactusPromptClosed', 'true');
    });

    // --- Slide show cho các icon bên trong `.icons-line` ---
    function initIconsLineSlider() {
        var $iconsLine = $('.icons-line');
        if ($iconsLine.length === 0) return;

        var $spans = $iconsLine.find('span');
        if ($spans.length <= 1) return;

        // Clone phần tử đầu tiên để làm hiệu ứng cuộn vô tận
        var $firstClone = $spans.first().clone();
        $iconsLine.append($firstClone);

        var currentIndex = 0;
        var totalItems = $spans.length; // số lượng item gốc
        var isTransitioning = false;

        // Đặt CSS ban đầu cho icons-line
        $iconsLine.css({
            'transition': 'transform 0.5s cubic-bezier(0.25, 1, 0.5, 1)',
            'transform': 'translate(-2px, 0px)'
        });

        function getTranslateX(index) {
            var $allSpans = $iconsLine.find('span');
            var $target = $allSpans.eq(index);
            if ($target.length === 0) return -2;

            // Tính offsetLeft của phần tử và trừ đi 2px để căn giữa hoàn hảo
            var offsetLeft = $target[0].offsetLeft;
            return -offsetLeft - 2;
        }

        function slideNext() {
            if (isTransitioning) return;

            // Chỉ chạy slide khi .icons đang hiển thị (chưa click mở messangers-block)
            if (!$iconsLine.closest('.icons').hasClass('show-messageners-block')) {
                return;
            }

            isTransitioning = true;
            currentIndex++;

            var targetX = getTranslateX(currentIndex);
            $iconsLine.css({
                'transition': 'transform 0.5s cubic-bezier(0.25, 1, 0.5, 1)',
                'transform': 'translate(' + targetX + 'px, 0px)'
            });

            // Sau khi hiệu ứng hoàn thành (500ms)
            setTimeout(function () {
                if (currentIndex >= totalItems) {
                    // Tắt transition và chuyển ngay lập tức về item đầu tiên
                    $iconsLine.css({
                        'transition': 'none',
                        'transform': 'translate(-2px, 0px)'
                    });
                    // Force reflow để trình duyệt áp dụng tức thì
                    if ($iconsLine[0]) {
                        $iconsLine[0].offsetHeight;
                    }
                    currentIndex = 0;
                }
                isTransitioning = false;
            }, 500);
        }

        // Tự động chạy mỗi 1 giây (1000ms)
        var intervalId = setInterval(slideNext, 1000);

        // Dừng auto play khi hover vào button và chạy lại khi rời chuột
        var $button = $('.arcontactus-message-button');
        $button.hover(
            function () {
                clearInterval(intervalId);
            },
            function () {
                clearInterval(intervalId);
                intervalId = setInterval(slideNext, 1000);
            }
        );
    }

    setTimeout(initIconsLineSlider, 300);

    // ============================================================
    // Tab switching cho PartnerTab
    // ============================================================
    function initPartnerTabs() {
        $('.PartnerTab .partner-tab-btn').off('click.partnerTab').on('click.partnerTab', function () {
            var $btn = $(this);
            var $wrapper = $btn.closest('.PartnerTab');
            var targetId = $btn.data('target');

            $wrapper.find('.partner-tab-btn').removeClass('active');
            $wrapper.find('.partner-tab-pane').removeClass('active');

            $btn.addClass('active');
            $wrapper.find('#' + targetId).addClass('active');
        });
    }

    initPartnerTabs();

    var partnerTabObserver = new MutationObserver(function (mutations) {
        var hasNewTabs = false;
        mutations.forEach(function (mutation) {
            if (mutation.addedNodes.length > 0) {
                $(mutation.addedNodes).find('.PartnerTab').each(function () {
                    if (!$(this).hasClass('tab-initialized')) {
                        hasNewTabs = true;
                        $(this).addClass('tab-initialized');
                    }
                });
                $(mutation.addedNodes).filter('.PartnerTab').each(function () {
                    if (!$(this).hasClass('tab-initialized')) {
                        hasNewTabs = true;
                        $(this).addClass('tab-initialized');
                    }
                });
            }
        });
        if (hasNewTabs) {
            initPartnerTabs();
        }
    });

    partnerTabObserver.observe(document.body, {
        childList: true,
        subtree: true
    });

    // FAQ Panel Toggle
    $(document).on('click', '.FaqQuestionItem', function() {
        var index = $(this).attr('data-index');
        var parent = $(this).closest('.FaqsPanel');
        
        parent.find('.FaqQuestionItem').removeClass('active');
        $(this).addClass('active');
        
        parent.find('.FaqAnswerItem').removeClass('active');
        parent.find('.FaqAnswerItem[data-index="' + index + '"]').addClass('active');
    });

    // Tính năng đánh dấu khóa học lưu vào LocalStorage
    var bookmarkKey = 'digix_education_bookmarks';
    
    // Hàm lấy danh sách ID đã lưu
    function getBookmarkedIds() {
        var bookmarks = localStorage.getItem(bookmarkKey);
        return bookmarks ? JSON.parse(bookmarks) : [];
    }

    // Hàm cập nhật trạng thái hiển thị của nút
    function updateBookmarkButtonState() {
        $('.button-note-course').each(function() {
            var courseId = $(this).data('id');
            if (!courseId) return;
            
            var savedIds = getBookmarkedIds();
            if (savedIds.indexOf(courseId) !== -1) {
                $(this).addClass('is-bookmarked');
                $(this).find('span').text('Đã đánh dấu');
                $(this).find('i').attr('class', 'fa-solid fa-check'); // Đổi icon sang tích hoàn thành hoặc bookmark
            } else {
                $(this).removeClass('is-bookmarked');
                $(this).find('span').text('Đánh dấu khóa học');
                $(this).find('i').attr('class', 'fa-light fa-arrow-right');
            }
        });
    }

    // Khởi tạo trạng thái nút khi tải trang
    updateBookmarkButtonState();

    // Xử lý sự kiện click Đánh dấu khóa học
    $(document).on('click', '.button-note-course', function(e) {
        e.preventDefault();
        var courseId = $(this).data('id');
        if (!courseId) return;

        var savedIds = getBookmarkedIds();
        var index = savedIds.indexOf(courseId);

        if (index === -1) {
            // Thêm vào danh sách
            savedIds.push(courseId);
            localStorage.setItem(bookmarkKey, JSON.stringify(savedIds));
            alert('Đã lưu khóa học này vào danh sách đánh dấu của bạn!');
        } else {
            // Xóa khỏi danh sách
            savedIds.splice(index, 1);
            localStorage.setItem(bookmarkKey, JSON.stringify(savedIds));
            alert('Đã xóa khóa học khỏi danh sách đánh dấu!');
        }

        updateBookmarkButtonState();
    });

    // Tự động điền tên khóa học / tiêu đề trang vào textarea nội dung tư vấn
    function autoFillCourseTitle() {
        var $textarea = $('textarea[name="content"]');
        if ($textarea.length) {
            // Lấy tiêu đề từ h1._0whe (trang chi tiết khóa học) hoặc h1 bất kỳ, fallback về document.title
            var pageTitle = $('h1._0whe').text().trim() || $('h1').first().text().trim() || document.title;
            
            // Loại bỏ hậu tố tên website nếu có để tiêu đề sạch hơn
            if (pageTitle.indexOf(' - Digix') !== -1) {
                pageTitle = pageTitle.split(' - Digix')[0];
            }
            
            var defaultValue = 'Tôi muốn nhận tư vấn chi tiết về khóa học: ' + pageTitle;
            $textarea.val(defaultValue);
        }
    }

    // Thực thi ngay khi tải trang xong
    autoFillCourseTitle();

    // Đồng thời thực thi khi người dùng click vào nút Đăng ký để đảm bảo gán giá trị chính xác
    $(document).on('click', '.button-register-course', function () {
        autoFillCourseTitle();
    });
});

