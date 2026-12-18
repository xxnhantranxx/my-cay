<?php
/**
 * Plugin Name: ACF PRO Dev License Unlocker
 * Description: Mock active license status cho môi trường local development. Tự động load trước mọi plugin khác nhờ Must-Use Plugin.
 * Version: 1.0.0
 * Author: Developer
 *
 * ⚠️ CHỈ DÙNG CHO MÔI TRƯỜNG DEVELOPMENT/LOCAL.
 * KHÔNG triển khai file này lên Production/Staging.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Giả lập license key hợp lệ cho ACF PRO.
 *
 * Hook vào `pre_option_acf_pro_license` để trả về license data
 * trước khi WordPress query database, tránh tốn query không cần thiết.
 */
add_filter( 'pre_option_acf_pro_license', function () {
	$license_data = array(
		'key' => 'DEV-LOCAL-LICENSE-KEY-ACF-PRO',
		'url' => home_url(),
	);

	return base64_encode( maybe_serialize( $license_data ) );
} );

/**
 * Giả lập trạng thái license luôn ở mức "active" + "lifetime".
 *
 * Hook vào `pre_option_acf_pro_license_status` để bypass toàn bộ
 * các kiểm tra bản quyền ở cả tầng Server (PHP redirect) và
 * tầng Client (CSS lock icon, pointer-events: none).
 *
 * Giá trị `next_check` được đặt xa trong tương lai (1 năm)
 * để ACF không gửi request validation tới connect.advancedcustomfields.com.
 */
add_filter( 'pre_option_acf_pro_license_status', function () {
	return array(
		'status'                  => 'active',
		'created'                 => time(),
		'expiry'                  => 0,
		'name'                    => 'Agency Lifetime (Dev)',
		'lifetime'                => true,
		'refunded'                => false,
		'view_licenses_url'       => '',
		'manage_subscription_url' => '',
		'error_msg'               => '',
		'next_check'              => time() + YEAR_IN_SECONDS,
	);
} );

/**
 * Ẩn Notice `_load_textdomain_just_in_time` trên WordPress 6.7+ khi bật WP_DEBUG
 * do các plugin bản cũ (như ACF PRO 6.2.7, WooCommerce) nạp textdomain trước hook `init`.
 *
 * Tránh việc PHP in Notice ra output sớm làm phát sinh hàng loạt cảnh báo
 * `Cannot modify header information - headers already sent`.
 */
add_filter( 'doing_it_wrong_trigger_error', function ( $trigger, $function_name, $message ) {
	if ( '_load_textdomain_just_in_time' !== $function_name ) {
		return $trigger;
	}

	foreach ( array( 'acf', 'woocommerce' ) as $domain ) {
		if ( false !== strpos( $message, '<code>' . $domain . '</code>' ) ) {
			return false;
		}
	}

	return $trigger;
}, 10, 3 );
