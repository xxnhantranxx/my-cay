jQuery(document).ready(function ($) {
    let searchTimeout;
    $('.search-field').on('keyup', function () {
        clearTimeout(searchTimeout);

        let query = $(this).val().trim();

        if (query.length < 2) { // Chỉ tìm khi có ít nhất 2 ký tự
            $('.live-search-results-dropdown').removeClass("active");
            return;
        }

        searchTimeout = setTimeout(function () {
            $.ajax({
                url: ajax_object.ajax_url,
                method: "POST",
                data: {
                    action: 'live_search_products',
                    query: query,
                    nonce: ajax_object.nonce
                },
                beforeSend: function () {
                    $('.live-search-results-dropdown').addClass("active");
                    $('.live-search-results-dropdown').html('<p>Đang tìm kiếm...</p>');
                },
                success: function (response) {
                    if (response.success) {
                        let foundCounts = response.data.found;
                        let listProducts = response.data.products;
                        $(".live-search-results-dropdown").html(renderProducts(listProducts, foundCounts, query));
                    } else {
                        // Xử lý lỗi từ server
                        let errorMessage = 'Có lỗi xảy ra khi tìm kiếm.';
                        if (response.data && response.data.message) {
                            errorMessage = response.data.message;
                        }
                        $('.live-search-results-dropdown').html('<p class="error-message">' + errorMessage + '</p>');

                        // Nếu lỗi nonce, thông báo người dùng refresh trang
                        if (response.data && response.data.error_code === 'invalid_nonce') {
                            console.warn('Live Search: Nonce verification failed. Please refresh the page.');
                        }
                    }
                },
                error: function (xhr, status, error) {
                    let errorMessage = 'Lỗi khi tìm kiếm. Vui lòng thử lại.';

                    // Xử lý các loại lỗi khác nhau
                    if (xhr.status === 403) {
                        errorMessage = 'Truy cập bị từ chối. Vui lòng làm mới trang và thử lại.';
                        console.error('Live Search: 403 Forbidden - Possible causes: nonce expired, security plugin blocking, or server security rules');
                    } else if (xhr.status === 404) {
                        errorMessage = 'Không tìm thấy endpoint. Vui lòng liên hệ quản trị viên.';
                    } else if (xhr.status === 500) {
                        errorMessage = 'Lỗi máy chủ. Vui lòng thử lại sau.';
                    }

                    // Kiểm tra nếu có response từ server với thông báo lỗi
                    if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
                        errorMessage = xhr.responseJSON.data.message;
                    }

                    $('.live-search-results-dropdown').html('<p class="error-message">' + errorMessage + '</p>');
                    console.error('Live Search AJAX Error:', {
                        status: xhr.status,
                        statusText: xhr.statusText,
                        error: error,
                        response: xhr.responseJSON
                    });
                }
            });
        }, 300); // Delay 300ms tránh gọi API liên tục
    });

    // Hiển thị kết quả khi focus vào input
    $('.search-field').on('focus', function () {
        if ($('.live-search-results-dropdown').html().trim() !== '' && $(this).val().trim().length >= 2) {
            $('.live-search-results-dropdown').addClass("active");
        }
    });
    let mousedownInsideLiveSearch = false;
    $(document).on('mousedown.liveSearchTrack', function (e) {
        mousedownInsideLiveSearch = $(e.target).closest('.search-field, .live-search-results-dropdown').length > 0;
    });

    // Ẩn kết quả khi click ra ngoài
    $(document).on('click', function (e) {
        if (e.isTrigger || !e.originalEvent) return;
        if (!mousedownInsideLiveSearch && !$(e.target).closest('.search-field, .live-search-results-dropdown').length) {
            $('.live-search-results-dropdown').removeClass('active');
        }
    });

    // Render danh sách kết quả tìm kiếm
    function renderProducts(products, foundCounts, query) {
        let home_url = ajax_object.home_url;
        if (!products || products.length === 0) {
            return `<p>Không tìm thấy kết quả nào.</p>`;
        }
        return `
            <ul class="results-list-search">
                <li class="_9myg item-label">${foundCounts} Kết quả tìm kiếm</li>
                ${products.map(renderProductItem).join('')}
                <li class="button-rmSearch"><a href="${home_url}/?s=${encodeURIComponent(query)}" class="button _8yya">Xem tất cả <span class="count-search">(${foundCounts})</span></a></li>
            </ul>
        `;
    }

    // Render một kết quả tìm kiếm
    function renderProductItem(product) {
        // Giới hạn excerpt để không quá dài
        let excerpt = product.excerpt || '';
        if (excerpt.length > 100) {
            excerpt = excerpt.substring(0, 100) + '...';
        }

        return `
            <li class="product-item">
                <a href="${product.permalink}">
                    <div class="box-image">
                        <img src="${product.thumbnail}" alt="${product.title}">
                    </div>
                    <div class="box-text">
                        <h3 class="title-product">${product.title}</h3>
                        <div class="type-label">${product.type_label || ''}</div>
                        ${excerpt ? `<div class="excerpt textLine-2">${excerpt}</div>` : ''}
                    </div>
                </a>
            </li>
        `;
    }
});