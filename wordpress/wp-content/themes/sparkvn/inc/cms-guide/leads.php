<?php
/**
 * Guide — Leads inbox.
 *
 * @package Spark_VN
 */

sparkvn_cms_guide_toc(
	array(
		'leads-list'   => '1. Open Leads',
		'leads-read'   => '2. Read a lead',
		'leads-mail'   => '3. Mail status meta',
	)
);

sparkvn_cms_guide_open( 'edit.php?post_type=spark_lead', __( 'Open Leads', 'sparkvn' ) );

sparkvn_cms_guide_step(
	'leads-list',
	'1. Open the Leads inbox',
	'1. Mở hộp thư Leads',
	array(
		'Left menu <strong>Leads</strong>.',
		'Each row is a private submission from Assessment, Contact, Resource, or Ask a Teacher forms.',
		'Title format is usually <code>[form] Name</code>.',
	),
	'Leads list shows recent submissions.',
	'Danh sách Leads hiện các đăng ký mới.',
	'leads-01-list.png',
	array(
		array( 'n' => 1, 'label' => 'Leads menu', 'top' => '60%', 'left' => '7%' ),
		array( 'n' => 2, 'label' => 'Lead rows', 'top' => '35%', 'left' => '45%' ),
	)
);

sparkvn_cms_guide_step(
	'leads-read',
	'2. Open a lead and read fields',
	'2. Mở lead và đọc field',
	array(
		'Click a lead title.',
		'Custom fields / meta show submitted values (<code>spark_email</code>, <code>spark_phone</code>, <code>spark_msg</code>, etc.).',
		'Leads are for staff review — they are not public pages.',
	),
	'You can see the parent’s submitted details.',
	'Xem được thông tin phụ huynh đã gửi.',
	'leads-02-detail.png',
	array(
		array( 'n' => 1, 'label' => 'Lead title', 'top' => '20%', 'left' => '40%' ),
		array( 'n' => 2, 'label' => 'Custom fields / meta', 'top' => '55%', 'left' => '40%' ),
	)
);

sparkvn_cms_guide_step(
	'leads-mail',
	'3. Understand mail status',
	'3. Hiểu trạng thái email',
	array(
		'Look for meta <code>spark_mail_status</code>:',
		'<strong>sent</strong> — staff notification email succeeded.',
		'<strong>skipped</strong> — no valid To address configured.',
		'<strong>disabled</strong> — Spark Email “Send emails” toggle is off.',
		'<strong>failed</strong> — SMTP/send failed; lead is still saved. Check <code>spark_mail_error</code>.',
		'Admins fix delivery under <strong>Spark Guide → Spark Email</strong> or <strong>Settings → Spark Email</strong>.',
	),
	'You can tell whether staff were notified.',
	'Biết được staff đã nhận mail hay chưa.',
	'leads-03-mail-status.png',
	array(
		array( 'n' => 1, 'label' => 'spark_mail_status meta', 'top' => '65%', 'left' => '40%' ),
	)
);
