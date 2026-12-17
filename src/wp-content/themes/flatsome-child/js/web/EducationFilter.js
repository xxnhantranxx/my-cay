jQuery(document).ready(function ($) {
    'use strict';

    var $listEducation      = $('.inner-list-education');
    var $paginationEducation = $('#pagination-education');
    var $btnFilter          = $('#btn-filter-education');
    var $filterChuongTrinh  = $('#flter_chuong_trinh');
    var $filterNgayDang     = $('#flter_ngay_dang');
    var $filterText         = $('#flter_text');
    var currentPage         = 1;
    var isLoading           = false;
    var searchTimeout       = null;

    /**
     * Gửi AJAX request lọc & phân trang khóa học
     */
    function loadEducation(page) {
        if (isLoading) return;
        isLoading = true;
        currentPage = page || 1;

        // Hiển thị loading
        $listEducation.find('.item-education-card').remove();
        $listEducation.empty();
        $listEducation.addClass('loading');
        $listEducation.html('<div class="education-loading"><div class="spinner"></div><span>Đang tải...</span></div>');

        $.ajax({
            url: education_ajax.ajax_url,
            type: 'POST',
            data: {
                action              : 'filter_education',
                nonce               : education_ajax.nonce,
                paged               : currentPage,
                filter_chuong_trinh : $filterChuongTrinh.val(),
                filter_ngay_dang    : $filterNgayDang.val(),
                filter_text         : $filterText.val(),
            },
            success: function (response) {
                if (response.success) {
                    $listEducation.html(response.data.html);
                    updatePagination(response.data.max_pages);
                } else {
                    $listEducation.html('<div class="education-no-results"><p>Đã có lỗi xảy ra. Vui lòng thử lại.</p></div>');
                    $paginationEducation.empty();
                }
            },
            error: function () {
                $listEducation.html('<div class="education-no-results"><p>Lỗi kết nối. Vui lòng thử lại.</p></div>');
                $paginationEducation.empty();
            },
            complete: function () {
                isLoading = false;
                $listEducation.removeClass('loading');
            }
        });
    }

    /**
     * Cập nhật phân trang
     */
    function updatePagination(maxPages) {
        $paginationEducation.empty();

        if (maxPages <= 1) return;

        var paginationHTML = '';

        // Nút Previous
        if (currentPage > 1) {
            paginationHTML += '<button data-page="' + (currentPage - 1) + '" class="pagination-feature-btn text-btn"><i class="fa-light fa-chevron-left"></i></button>';
        }

        // Trang đầu tiên
        paginationHTML += '<button data-page="1" class="pagination-feature-btn' + (currentPage === 1 ? ' active' : '') + '">1</button>';

        // Ellipsis đầu
        if (currentPage > 3) {
            paginationHTML += '<span class="pagination-ellipsis pagination-feature-btn">...</span>';
        }

        // Các trang lân cận
        var start = Math.max(2, currentPage - 1);
        var end = Math.min(maxPages - 1, currentPage + 1);
        for (var i = start; i <= end; i++) {
            paginationHTML += '<button data-page="' + i + '" class="pagination-feature-btn' + (i === currentPage ? ' active' : '') + '">' + i + '</button>';
        }

        // Ellipsis cuối
        if (currentPage < maxPages - 2) {
            paginationHTML += '<span class="pagination-ellipsis pagination-feature-btn">...</span>';
        }

        // Trang cuối cùng
        if (maxPages > 1) {
            paginationHTML += '<button data-page="' + maxPages + '" class="pagination-feature-btn' + (currentPage === maxPages ? ' active' : '') + '">' + maxPages + '</button>';
        }

        // Nút Next
        if (currentPage < maxPages) {
            paginationHTML += '<button data-page="' + (currentPage + 1) + '" class="pagination-feature-btn text-btn"><i class="fa-light fa-chevron-right"></i></button>';
        }

        $paginationEducation.html(paginationHTML);
    }

    // Load lần đầu khi trang mở
    loadEducation(1);

    // Click nút Tìm kiếm
    $btnFilter.on('click', function (e) {
        e.preventDefault();
        loadEducation(1);
    });

    // Thay đổi bộ lọc select -> tự động tìm kiếm
    $filterChuongTrinh.add($filterNgayDang).on('change', function () {
        currentPage = 1;
        loadEducation(1);
    });

    // Xử lý sự kiện phân trang (event delegation)
    $(document).on('click', '#pagination-education .pagination-feature-btn', function (e) {
        e.preventDefault();
        if ($(this).hasClass('pagination-ellipsis')) return;

        currentPage = $(this).data('page');
        loadEducation(currentPage);
        $('html, body').animate({
            scrollTop: $listEducation.offset().top - 100
        }, 500);
    });

    // Xử lý sự kiện tìm kiếm text (debounce)
    $filterText.on('input', function () {
        var keyword = $(this).val().trim();

        // Xóa timeout cũ nếu có
        if (searchTimeout) {
            clearTimeout(searchTimeout);
        }

        // Nếu từ khóa rỗng, tìm kiếm ngay lập tức
        if (keyword === '') {
            currentPage = 1;
            loadEducation(1);
            return;
        }

        // Chỉ tìm kiếm khi từ khóa có độ dài >= 2
        if (keyword.length >= 2) {
            searchTimeout = setTimeout(function () {
                currentPage = 1;
                loadEducation(1);
            }, 1000);
        }
    });
});
