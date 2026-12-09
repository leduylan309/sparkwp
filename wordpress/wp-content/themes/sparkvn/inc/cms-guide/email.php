<?php
/**
 * Guide — Spark Email (Admin only).
 *
 * @package Spark_VN
 */

if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Administrators only.', 'sparkvn' ) );
}

sparkvn_cms_guide_toc(
	array(
		'email-open'   => '1. Open settings',
		'email-toggle' => '2. Send emails toggle',
		'email-smtp'   => '3. SMTP + From / To / CC',
		'email-test'   => '4. Send test email',
		'email-flow'   => '5. Form → lead → mail',
	)
);

sparkvn_cms_guide_open( 'options-general.php?page=sparkvn-email', __( 'Open Settings → Spark Email', 'sparkvn' ) );
?>
<div class="spark-guide__note">
	<strong>Administrators only.</strong> Editors do not see this chapter.
	<span class="spark-guide__vi">Chỉ Administrator. Editor không thấy chương này.</span>
</div>
<?php

sparkvn_cms_guide_step(
	'email-open',
	'1. Open Spark Email settings',
	'1. Mở cài đặt Spark Email',
	array(
		'Go to <strong>Settings → Spark Email</strong> (or use the button above).',
		'You can also jump here from Spark Guide → Spark Email.',
	),
	'Spark Email settings screen is visible.',
	'Màn hình Spark Email hiện ra.',
	'email-01-settings.png',
	array(
		array( 'n' => 1, 'label' => 'Settings → Spark Email', 'top' => '70%', 'left' => '8%' ),
		array( 'n' => 2, 'label' => 'Settings form', 'top' => '35%', 'left' => '40%' ),
	)
);

sparkvn_cms_guide_step(
	'email-toggle',
	'2. Enable or disable sending',
	'2. Bật / tắt gửi mail',
	array(
		'Under <strong>Lead notifications → Send emails</strong>, check to send staff mail on form submit.',
		'Uncheck to pause email while still saving Leads (<code>spark_mail_status=disabled</code>).',
		'Click <strong>Save settings</strong>.',
	),
	'Toggle matches whether you want live notifications.',
	'Toggle khớp nhu cầu có/không gửi mail.',
	'email-02-toggle.png',
	array(
		array( 'n' => 1, 'label' => 'Send emails checkbox', 'top' => '28%', 'left' => '35%' ),
	)
);

sparkvn_cms_guide_step(
	'email-smtp',
	'3. SMTP, From, To, and CC',
	'3. SMTP, From, To và CC',
	array(
		'Fill <strong>SMTP host / port / encryption / username / password</strong> for your provider (leave host empty to use server default mail).',
		'Set <strong>From name</strong> and <strong>From email</strong> (must match SMTP identity when using authenticated SMTP).',
		'Set <strong>To (primary)</strong> staff inbox and optional <strong>CC</strong> list (comma or newline).',
		'Save settings. Password field shows dots when already saved — leave blank to keep it.',
	),
	'Delivery identity and recipients are saved.',
	'Đã lưu SMTP và người nhận.',
	'email-03-smtp.png',
	array(
		array( 'n' => 1, 'label' => 'SMTP fields', 'top' => '40%', 'left' => '40%' ),
		array( 'n' => 2, 'label' => 'From / To / CC', 'top' => '68%', 'left' => '40%' ),
	)
);

sparkvn_cms_guide_step(
	'email-test',
	'4. Send a test email',
	'4. Gửi email thử',
	array(
		'Scroll to <strong>Send test email</strong> and click the button.',
		'Check the To inbox (and CC).',
		'If it fails, re-check SMTP credentials and server logs; leads will still save on the site.',
	),
	'Test message arrives (or a clear error notice shows).',
	'Nhận được mail test (hoặc thông báo lỗi rõ).',
	'email-04-test.png',
	array(
		array( 'n' => 1, 'label' => 'Send test email button', 'top' => '78%', 'left' => '25%' ),
	)
);

sparkvn_cms_guide_step(
	'email-flow',
	'5. What happens on form submit',
	'5. Khi user gửi form',
	array(
		'Front-end forms POST to <code>/wp-json/sparkvn/v1/lead</code>.',
		'WordPress stores a private <strong>Lead</strong>, then tries <code>wp_mail</code> with the HTML staff template.',
		'Reply-To is the parent email when the form collected one (Contact has no email field).',
		'Mail failure never blocks the thank-you state — check Leads → mail status.',
	),
	'You can trace Lead → mail status after any form test.',
	'Theo dõi được Lead → trạng thái mail sau mỗi lần thử form.',
	'email-05-flow.png',
	array(
		array( 'n' => 1, 'label' => 'Lead with mail status', 'top' => '40%', 'left' => '45%' ),
	)
);
