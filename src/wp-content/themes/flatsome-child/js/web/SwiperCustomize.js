/**
 * Quản lý và khởi tạo tất cả Swiper Sliders
 */
(function () {
    'use strict';

    // Lưu trữ các instance Swiper đã khởi tạo
    const swiperInstances = {};

    // Cấu hình các slider
    const sliderConfigs = {
        HomeSlider: {
            selector: '.HomeSlider',
            options: {
                loop: true,
                slidesPerView: 1,
                grabCursor: true,
                effect: 'fade',
                autoHeight: true,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.pagination-home-slider',
                    clickable: true,
                    dynamicBullets: true,
                },
                navigation: {
                    nextEl: '.navigation-next',
                    prevEl: '.navigation-prev',
                },
                on: {
                    autoplayTimeLeft(s, time, progress) {
                        const progressCircle = document.querySelector('.autoplay-progress svg');
                        const progressContent = document.querySelector('.autoplay-progress span');
                        if (progressCircle && progressContent) {
                            progressCircle.style.setProperty('--progress', 1 - progress);
                            progressContent.textContent = `${Math.ceil(time / 1000)}`;
                        }
                    }
                }
            }
        },
        BlogsBFF: {
            selector: '.SlideBlogsBFF',
            options: {
                loop: true, // Bật chế độ vòng lặp vô hạn
                slidesPerView: 4,
                spaceBetween: 24,
                // slidesPerGroup: 3,
                navigation: {
                    nextEl: ".cntt-button-blogs-next",
                    prevEl: ".cntt-button-blogs-prev",
                },
                grabCursor: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    320: {
                        slidesPerView: 2,
                        spaceBetween: 10,
                    },
                    768: {
                        slidesPerView: 3,
                        spaceBetween: 16,
                    },
                    1024: {
                        slidesPerView: 4,
                        spaceBetween: 24,
                    },
                },
            }
        },
        ServiceOther: {
            selector: '.SlideServiceOther',
            options(element) {
                const container = element.closest('.ServiceOther');
                const prevEl = container ? container.querySelector('.cntt-button-service-other-prev') : null;
                const nextEl = container ? container.querySelector('.cntt-button-service-other-next') : null;

                return {
                    loop: true,
                    slidesPerView: 4,
                    spaceBetween: 24,
                    navigation: (prevEl && nextEl) ? { nextEl, prevEl } : {
                        nextEl: '.cntt-button-service-other-next',
                        prevEl: '.cntt-button-service-other-prev',
                    },
                    grabCursor: true,
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    },
                    breakpoints: {
                        320: {
                            slidesPerView: 2,
                            spaceBetween: 10,
                        },
                        768: {
                            slidesPerView: 3,
                            spaceBetween: 16,
                        },
                        1024: {
                            slidesPerView: 4,
                            spaceBetween: 24,
                        },
                    },
                };
            }
        },
        SliderHot: {
            selector: '.SlideSliderHot',
            options: {
                loop: true,
                slidesPerView: 2,
                spaceBetween: 24,
                grabCursor: true,
                pagination: {
                    el: '.pagination-slider-hot',
                    clickable: true,
                },
                // autoplay: {
                //     delay: 3500,
                //     disableOnInteraction: false,
                // },
                breakpoints: {
                    320: {
                        slidesPerView: 1,
                        spaceBetween: 12,
                    },
                    768: {
                        slidesPerView: 2,
                        spaceBetween: 20,
                    },
                    1024: {
                        slidesPerView: 2,
                        spaceBetween: 24,
                    },
                },
            }
        },
        ThuVien: {
            selector: '.SlideThuVien',
            options: {
                loop: true,
                slidesPerView: 6,
                spaceBetween: 16,
                grabCursor: true,
                navigation: {
                    nextEl: '.cntt-button-thu-vien-next',
                    prevEl: '.cntt-button-thu-vien-prev',
                },
                autoplay: {
                    delay: 3500,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    320: {
                        slidesPerView: 2,
                        spaceBetween: 10,
                    },
                    768: {
                        slidesPerView: 4,
                        spaceBetween: 14,
                    },
                    1024: {
                        slidesPerView: 6,
                        spaceBetween: 16,
                    },
                },
            }
        },
        ReviewsHome: {
            selector: '.Reviews',
            options: {
                loop: true, // Bật chế độ vòng lặp vô hạn
                slidesPerView: 3,
                spaceBetween: 20,
                navigation: {
                    nextEl: ".cntt-button-reviews-next",
                    prevEl: ".cntt-button-reviews-prev",
                },
                grabCursor: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    320: {
                        slidesPerView: 1,
                        spaceBetween: 10,
                    },
                    768: {
                        slidesPerView: 2,
                        spaceBetween: 16,
                    },
                    1024: {
                        slidesPerView: 3,
                        spaceBetween: 20,
                    },
                },
            }
        },
        Tours: {
            selector: '.SlideTours',
            options: {
                loop: true, // Bật chế độ vòng lặp vô hạn
                slidesPerView: 4,
                spaceBetween: 20,
                navigation: {
                    nextEl: ".cntt-button-tours-next",
                    prevEl: ".cntt-button-tours-prev",
                },
                grabCursor: true,
                centeredSlides: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    320: {
                        slidesPerView: 1.5,
                        spaceBetween: 10,
                    },
                    768: {
                        slidesPerView: 3,
                        spaceBetween: 16,
                    },
                    1024: {
                        slidesPerView: 4,
                        spaceBetween: 20,
                    },
                },
            }
        },
        Album: {
            selector: '.HotTrendAlbumSlider',
            options: {
                loop: true,
                slidesPerView: 1,
                spaceBetween: 20,
                grabCursor: true,
                // autoHeight: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },
                navigation: {
                    nextEl: ".cntt-button-album-next",
                    prevEl: ".cntt-button-album-prev",
                },
            }
        },
        Gallery: {
            selector: '._3rac',
            options: {
                loop: true,
                slidesPerView: 1,
                spaceBetween: 20,
                grabCursor: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },
                navigation: {
                    nextEl: ".cntt-button-gallery-next",
                    prevEl: ".cntt-button-gallery-prev",
                },
            }
        },
        SlideThueTrangPhuc: {
            selector: '.SlideThueTrangPhuc ',
            options: {
                loop: true, // Bật chế độ vòng lặp vô hạn
                slidesPerView: 3,
                spaceBetween: 20,
                navigation: {
                    nextEl: ".cntt-button-thue-next",
                    prevEl: ".cntt-button-thue-prev",
                },
                grabCursor: true,
                autoplay: {
                    delay: 3500,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    320: {
                        slidesPerView: 1,
                        spaceBetween: 10,
                    },
                    768: {
                        slidesPerView: 2,
                        spaceBetween: 16,
                    },
                    1024: {
                        slidesPerView: 3,
                        spaceBetween: 20,
                    },
                },
            }
        },
        SlideGoiTour: {
            selector: '.SlideGoiTour ',
            options: {
                loop: true, // Bật chế độ vòng lặp vô hạn
                slidesPerView: 3,
                spaceBetween: 20,
                navigation: {
                    nextEl: ".cntt-button-thue-tours-next",
                    prevEl: ".cntt-button-thue-tours-prev",
                },
                grabCursor: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    320: {
                        slidesPerView: 1,
                        spaceBetween: 10,
                    },
                    768: {
                        slidesPerView: 2,
                        spaceBetween: 16,
                    },
                    1024: {
                        slidesPerView: 3,
                        spaceBetween: 20,
                    },
                },
            }
        },
        SlideMakeUp: {
            selector: '.SlideMakeUp ',
            options: {
                loop: true, // Bật chế độ vòng lặp vô hạn
                spaceBetween: 20,
                navigation: {
                    nextEl: ".cntt-button-make-up-next",
                    prevEl: ".cntt-button-make-up-prev",
                },
                grabCursor: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    768: {
                        slidesPerView: 1,
                        spaceBetween: 16,
                    },
                    1024: {
                        slidesPerView: 2,
                        spaceBetween: 20,
                    },
                },
            }
        },
        QuyTrinh: {
            selector: '.QuyTrinh ',
            options: {
                loop: false, // Bật chế độ vòng lặp vô hạn
                slidesPerView: 1,
                // spaceBetween: 16,
                // slidesPerGroup: 3,
                navigation: {
                    nextEl: ".cntt-button-next",
                    prevEl: ".cntt-button-prev",
                },
                grabCursor: true,
                // autoplay: {
                //     delay: 5000,
                //     disableOnInteraction: false,
                // },
                // freeMode: true,
                // pagination: {
                //     el: '.swiper-pagination',
                //     clickable: true,
                // },
                breakpoints: {
                    320: {
                        slidesPerView: 1.5,
                    },
                    768: {
                        slidesPerView: 3,
                    },
                    1024: {
                        slidesPerView: 4,
                    },
                },
            }
        },
        MenuSection: {
            selector: '.menu-section-slider',
            options(element) {
                const section = element.closest('.menu-section');
                const prevEl = section ? section.querySelector('.menu-section-prev') : null;
                const nextEl = section ? section.querySelector('.menu-section-next') : null;
                return {
                    slidesPerView: 1.5,
                    spaceBetween: 16,
                    watchOverflow: true,
                    grabCursor: true,
                    observer: true,
                    observeParents: true,
                    navigation: (prevEl && nextEl) ? { nextEl, prevEl } : false,
                    breakpoints: {
                        576: {
                            slidesPerView: 2,
                            spaceBetween: 16,
                        },
                        768: {
                            slidesPerView: 3,
                            spaceBetween: 20,
                        },
                        1024: {
                            slidesPerView: 5,
                            spaceBetween: 20,
                        },
                    },
                };
            }
        },
    };

    /**
     * Kiểm tra xem có đang trong UX Builder không
     */
    function isUXBuilder() {
        return (
            document.body.classList.contains('ux-builder-iframe') ||
            window.location.search.includes('uxb_iframe') ||
            typeof window.UxBuilder !== 'undefined' ||
            (window.self !== window.top && (
                document.querySelector('#ux-builder') !== null ||
                window.location.href.includes('uxbuilder') ||
                document.body.classList.contains('uxbuilder')
            ))
        );
    }

    /**
     * Chuẩn hoá jQuery object / DOM element về DOM node
     */
    function unwrapElement(root) {
        if (!root) return document;
        return root[0] && typeof root[0].querySelectorAll === 'function' ? root[0] : root;
    }

    /**
     * Khởi tạo một slider cụ thể trong phạm vi root
     */
    function initSlider(name, config, root = document) {
        if (typeof Swiper === 'undefined') return;

        const selector = config.selector.trim();
        const scope = unwrapElement(root);
        if (typeof scope.querySelectorAll !== 'function') return;

        const elements = [];
        if (scope !== document && scope.matches?.(selector)) {
            elements.push(scope);
        }
        scope.querySelectorAll(selector).forEach(el => {
            if (!elements.includes(el)) elements.push(el);
        });

        if (!elements.length) return;

        const inUXBuilder = isUXBuilder();

        elements.forEach((element, index) => {
            // Tránh destroy/recreate liên tục nếu Swiper trên element vẫn đang hoạt động
            if (element.swiper && !element.swiper.destroyed) {
                element.swiper.update();
                return;
            }

            const wrapper = element.querySelector('.swiper-wrapper');
            if (!wrapper) {
                if (inUXBuilder) {
                    const tempWrapper = document.createElement('div');
                    tempWrapper.className = 'swiper-wrapper';
                    element.appendChild(tempWrapper);
                } else {
                    return;
                }
            }

            const hasSlides = element.querySelector('.swiper-slide');
            if (!inUXBuilder && !hasSlides) return;

            const baseOptions = typeof config.options === 'function'
                ? config.options(element)
                : config.options;
            const options = inUXBuilder
                ? Object.assign({}, baseOptions, { observer: true, observeParents: true })
                : baseOptions;

            const customId = element.dataset.swiperId || element.closest('.menu-section')?.id;
            const instanceKey = customId
                ? `${name}_${customId}`
                : (index === 0 ? name : `${name}_${index}`);

            if (scope === document && swiperInstances[instanceKey]?.destroy && swiperInstances[instanceKey].el !== element) {
                swiperInstances[instanceKey].destroy(true, true);
            }

            try {
                swiperInstances[instanceKey] = new Swiper(element, options);
            } catch (error) {
                console.error(`Lỗi khi khởi tạo ${name}:`, error);
            }
        });
    }

    /**
     * Destroy Swiper khi UX Builder gỡ bỏ element khỏi DOM
     */
    function destroySlidersIn(root) {
        const scope = unwrapElement(root);
        if (!scope || scope === document || typeof scope.querySelectorAll !== 'function') return;

        Object.values(sliderConfigs).forEach(config => {
            const selector = config.selector.trim();
            const targets = [];
            if (scope.matches?.(selector)) targets.push(scope);
            scope.querySelectorAll(selector).forEach(el => targets.push(el));

            targets.forEach(el => {
                if (el.swiper && !el.swiper.destroyed) {
                    el.swiper.destroy(true, true);
                }
            });
        });
    }

    /**
     * Khởi tạo tất cả slider
     */
    function initAllSliders(root = document) {
        Object.keys(sliderConfigs).forEach(name => {
            initSlider(name, sliderConfigs[name], root);
        });
        initMenuSectionTabsUX(root);
    }

    /**
     * Kiểm tra xem node có chứa slider nào không
     */
    function hasSlider(node) {
        return Object.values(sliderConfigs).some(config => {
            const selector = config.selector.trim();
            return node.matches?.(selector) || node.querySelector?.(selector);
        });
    }

    let behaviorRegistered = false;
    function registerFlatsomeBehavior() {
        if (behaviorRegistered || !window.Flatsome || typeof window.Flatsome.behavior !== 'function') {
            return;
        }
        behaviorRegistered = true;
        window.Flatsome.behavior('custom-swiper', {
            attach(context) {
                const scope = unwrapElement(context);
                requestAnimationFrame(() => initAllSliders(scope));
            },
            detach(context) {
                destroySlidersIn(context);
            }
        });
    }

    /**
     * Khởi tạo khi DOM ready
     */
    function onReady() {
        registerFlatsomeBehavior();
        initAllSliders(document);

        let observerTimer = null;
        // MutationObserver để detect khi slider được thêm vào DOM (vd: UX Builder / AJAX)
        const observer = new MutationObserver(mutations => {
            const shouldInit = mutations.some(mutation =>
                Array.from(mutation.addedNodes).some(node =>
                    node.nodeType === 1 && hasSlider(node)
                )
            );
            if (shouldInit) {
                clearTimeout(observerTimer);
                observerTimer = setTimeout(() => initAllSliders(document), 50);
            }
        });

        observer.observe(document.body, { childList: true, subtree: true });

        // Lắng nghe sự kiện shortcode của UX Builder (nếu Flatsome.behavior chưa bắt được)
        if (window.UxBuilder && typeof window.UxBuilder.on === 'function') {
            window.UxBuilder.on('shortcode-attached', shortcode => {
                setTimeout(() => initAllSliders(shortcode?.$element || document), 50);
            });
        }
    }

    // ---- MenuSection: Thanh cuộn tab mobile (nút mũi tên + kéo chuột PC) ----
    function initMenuSectionTabsUX(root = document) {
        const scope = unwrapElement(root);
        if (!scope || typeof scope.querySelectorAll !== 'function') return;

        const wraps = [];
        if (scope !== document && scope.matches?.('.menu-section-tabs-wrap')) {
            wraps.push(scope);
        }
        scope.querySelectorAll('.menu-section-tabs-wrap').forEach(el => {
            if (!wraps.includes(el)) wraps.push(el);
        });

        wraps.forEach(wrap => {
            if (wrap.dataset.tabsUxInit === '1') return;
            const tabsEl = wrap.querySelector('.menu-section-tabs');
            if (!tabsEl) return;

            wrap.dataset.tabsUxInit = '1';

            const prevBtn = wrap.querySelector('.menu-section-tabs-prev');
            const nextBtn = wrap.querySelector('.menu-section-tabs-next');

            function updateArrows() {
                const isScrollable = tabsEl.scrollWidth > tabsEl.clientWidth + 2;
                if (prevBtn) {
                    prevBtn.hidden = !isScrollable;
                    prevBtn.disabled = tabsEl.scrollLeft <= 2;
                }
                if (nextBtn) {
                    nextBtn.hidden = !isScrollable;
                    nextBtn.disabled = tabsEl.scrollLeft + tabsEl.clientWidth >= tabsEl.scrollWidth - 2;
                }
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    const step = Math.max(140, Math.round(tabsEl.clientWidth * 0.65));
                    tabsEl.scrollBy({ left: -step, behavior: 'smooth' });
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    const step = Math.max(140, Math.round(tabsEl.clientWidth * 0.65));
                    tabsEl.scrollBy({ left: step, behavior: 'smooth' });
                });
            }

            let isPointerDown = false;
            let hasDragged = false;
            let startX = 0;
            let startScrollLeft = 0;

            tabsEl.addEventListener('mousedown', e => {
                if (e.button !== 0 || tabsEl.scrollWidth <= tabsEl.clientWidth + 2) return;
                isPointerDown = true;
                hasDragged = false;
                startX = e.pageX;
                startScrollLeft = tabsEl.scrollLeft;
            });

            window.addEventListener('mousemove', e => {
                if (!isPointerDown) return;
                const deltaX = e.pageX - startX;
                if (!hasDragged && Math.abs(deltaX) > 5) {
                    hasDragged = true;
                    tabsEl.classList.add('is-dragging');
                }
                if (hasDragged) {
                    tabsEl.scrollLeft = startScrollLeft - deltaX;
                }
            });

            function endDrag() {
                if (!isPointerDown) return;
                isPointerDown = false;
                if (hasDragged) {
                    tabsEl.classList.remove('is-dragging');
                    tabsEl.dataset.justDragged = '1';
                    setTimeout(() => {
                        delete tabsEl.dataset.justDragged;
                    }, 80);
                }
            }

            window.addEventListener('mouseup', endDrag);
            window.addEventListener('blur', endDrag);

            tabsEl.addEventListener('scroll', updateArrows, { passive: true });
            window.addEventListener('resize', updateArrows);

            if (typeof ResizeObserver !== 'undefined') {
                const ro = new ResizeObserver(updateArrows);
                ro.observe(tabsEl);
            }

            requestAnimationFrame(updateArrows);
        });
    }

    // ---- MenuSection: Lọc danh mục AJAX & re-init Swiper ----
    const menuAbortRegistry = new WeakMap();
    const menuRequestSeqRegistry = new WeakMap();

    function setMenuSectionActiveTab(section, activeBtn) {
        section.querySelectorAll('.menu-section-tab').forEach(btn => {
            const isActive = btn === activeBtn;
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
    }

    function updateMenuSectionDOM(section, data) {
        const titleEl = section.querySelector('.menu-section-title');
        if (titleEl && typeof data.title === 'string') {
            titleEl.textContent = data.title;
        }

        const descEl = section.querySelector('.menu-section-desc');
        if (descEl && typeof data.description === 'string') {
            descEl.innerHTML = data.description;
            descEl.style.display = data.description.trim() === '' ? 'none' : '';
        }

        const sliderEl = section.querySelector('.menu-section-slider');
        const wrapperEl = sliderEl?.querySelector('.swiper-wrapper');
        if (wrapperEl && typeof data.cards_html === 'string') {
            if (sliderEl.swiper && !sliderEl.swiper.destroyed) {
                sliderEl.swiper.destroy(true, true);
            }
            wrapperEl.innerHTML = data.cards_html;
            initSlider('MenuSection', sliderConfigs.MenuSection, section);
        }

        const btnLink = section.querySelector('.menu-section-footer .button-bff');
        if (btnLink) {
            if (typeof data.button_url === 'string' && data.button_url !== '') {
                btnLink.setAttribute('href', data.button_url);
            }
            const btnLabelEl = btnLink.querySelector('._7vko');
            if (btnLabelEl && typeof data.button_label === 'string') {
                btnLabelEl.textContent = data.button_label;
            }
        }
    }

    function handleMenuSectionTabClick(section, tabBtn) {
        if (tabBtn.classList.contains('is-active')) return;
        if (typeof menu_section_ajax === 'undefined' || !menu_section_ajax.ajax_url) return;

        const prevController = menuAbortRegistry.get(section);
        if (prevController) {
            prevController.abort();
        }

        const controller = new AbortController();
        menuAbortRegistry.set(section, controller);

        const nextSeq = (menuRequestSeqRegistry.get(section) || 0) + 1;
        menuRequestSeqRegistry.set(section, nextSeq);

        const formData = new FormData();
        formData.append('action', 'menu_section_filter');
        formData.append('nonce', menu_section_ajax.nonce);
        formData.append('term_id', tabBtn.getAttribute('data-term-id') || '0');
        formData.append('posts_per_page', section.getAttribute('data-posts-per-page') || '10');
        formData.append('orderby', section.getAttribute('data-orderby') || 'date');
        formData.append('order', section.getAttribute('data-order') || 'DESC');
        formData.append('enable_link', section.getAttribute('data-enable-link') || 'no');
        formData.append('btn_text', section.getAttribute('data-btn-text') || '');

        section.classList.add('is-loading');

        fetch(menu_section_ajax.ajax_url, {
            method: 'POST',
            body: formData,
            signal: controller.signal,
            credentials: 'same-origin',
        })
            .then(response => response.json())
            .then(payload => {
                if (menuRequestSeqRegistry.get(section) !== nextSeq) return;
                if (!payload || !payload.success || !payload.data) {
                    throw new Error('Invalid AJAX response');
                }
                setMenuSectionActiveTab(section, tabBtn);
                updateMenuSectionDOM(section, payload.data);
            })
            .catch(err => {
                if (err && err.name === 'AbortError') return;
                console.error('MenuSection AJAX error:', err);
            })
            .finally(() => {
                if (menuRequestSeqRegistry.get(section) === nextSeq) {
                    section.classList.remove('is-loading');
                }
            });
    }

    document.addEventListener('click', e => {
        const tabBtn = e.target.closest?.('.menu-section-tab');
        if (!tabBtn) return;
        const tabsEl = tabBtn.closest('.menu-section-tabs');
        if (tabsEl && tabsEl.dataset.justDragged === '1') {
            e.preventDefault();
            return;
        }
        const section = tabBtn.closest('.menu-section');
        if (!section) return;
        e.preventDefault();
        if (typeof tabBtn.scrollIntoView === 'function') {
            tabBtn.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
        handleMenuSectionTabClick(section, tabBtn);
    });

    // Đăng ký sớm nếu Flatsome đã load trước script này
    registerFlatsomeBehavior();

    // Khởi động
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', onReady);
    } else {
        onReady();
    }

})();
