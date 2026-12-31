jQuery(function ($) {
    var config = window.fcbContactConfig || {};
    var enablePrompt = config.enablePrompt !== undefined ? Boolean(config.enablePrompt) : true;
    var promptDelay = typeof config.promptDelay === 'number' ? config.promptDelay : 2000;
    var slideInterval = typeof config.slideInterval === 'number' ? config.slideInterval : 1000;

    $('.arcontactus-message-button').on('click', function () {
        var $widget = $(this).closest('.arcontactus-widget');
        $widget.find('.messangers-block').toggleClass('show-messageners-block');
        $(this).children('.icons').toggleClass('show-messageners-block');
        $(this).children('.arcontactus-close').toggleClass('show-messageners-block');
    });

    if (enablePrompt && $('.arcontactus-prompt').length && !sessionStorage.getItem('arcontactusPromptClosed')) {
        setTimeout(function () {
            $('.arcontactus-prompt').addClass('active');
        }, promptDelay);
    }

    $('.arcontactus-prompt-close').on('click', function (e) {
        e.stopPropagation();
        $('.arcontactus-prompt').removeClass('active');
        sessionStorage.setItem('arcontactusPromptClosed', 'true');
    });

    function initIconsLineSlider() {
        var $iconsLine = $('.icons-line');
        if ($iconsLine.length === 0) {
            return;
        }

        var $spans = $iconsLine.find('span');
        if ($spans.length <= 1) {
            return;
        }

        var $firstClone = $spans.first().clone();
        $iconsLine.append($firstClone);

        var currentIndex = 0;
        var totalItems = $spans.length;
        var isTransitioning = false;

        $iconsLine.css({
            'transition': 'transform 0.5s cubic-bezier(0.25, 1, 0.5, 1)',
            'transform': 'translate(-2px, 0px)'
        });

        function getTranslateX(index) {
            var $allSpans = $iconsLine.find('span');
            var $target = $allSpans.eq(index);
            if ($target.length === 0) {
                return -2;
            }
            var offsetLeft = $target[0].offsetLeft;
            return -offsetLeft - 2;
        }

        function slideNext() {
            if (isTransitioning) {
                return;
            }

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

            setTimeout(function () {
                if (currentIndex >= totalItems) {
                    $iconsLine.css({
                        'transition': 'none',
                        'transform': 'translate(-2px, 0px)'
                    });
                    if ($iconsLine[0]) {
                        void $iconsLine[0].offsetHeight;
                    }
                    currentIndex = 0;
                }
                isTransitioning = false;
            }, 500);
        }

        var intervalId = setInterval(slideNext, slideInterval);

        $('.arcontactus-message-button').hover(
            function () {
                clearInterval(intervalId);
            },
            function () {
                clearInterval(intervalId);
                intervalId = setInterval(slideNext, slideInterval);
            }
        );
    }

    setTimeout(initIconsLineSlider, 300);
});
