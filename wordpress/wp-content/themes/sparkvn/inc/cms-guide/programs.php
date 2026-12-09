<?php
/**
 * Guide — Programs CPT.
 *
 * @package Spark_VN
 */

sparkvn_cms_guide_toc(
	array(
		'prog-open'   => '1. Add Program',
		'prog-starter'=> '2. Starter template',
		'prog-tabs'   => '3. Edit Tabs',
		'prog-publish'=> '4. Featured image & publish',
	)
);

sparkvn_cms_guide_open( 'post-new.php?post_type=spark_program', __( 'Open Programs → Add New', 'sparkvn' ) );

sparkvn_cms_guide_step(
	'prog-open',
	'1. Programs → Add New',
	'1. Programs → Thêm mới',
	array(
		'Left menu <strong>Programs</strong> → <strong>Add New</strong>.',
		'Enter the program title (e.g. Phonics).',
	),
	'New Program editor opens with the Spark starter layout.',
	'Editor Program mới mở kèm layout starter Spark.',
	'programs-01-add.png',
	array(
		array( 'n' => 1, 'label' => 'Programs menu', 'top' => '48%', 'left' => '7%' ),
		array( 'n' => 2, 'label' => 'Add New', 'top' => '52%', 'left' => '7%' ),
	)
);

sparkvn_cms_guide_step(
	'prog-starter',
	'2. Use the starter sections',
	'2. Dùng các section starter',
	array(
		'New programs load a starter: Hero, Summary, Split, Tabs, FAQ, Related, CTA.',
		'Replace placeholder copy and images (Replace on images).',
		'Tides-style programs may omit Tabs — remove the Tabs block if not needed.',
	),
	'Starter content is customized for this program.',
	'Nội dung starter đã chỉnh theo chương trình.',
	'programs-02-starter.png',
	array(
		array( 'n' => 1, 'label' => 'Hero / summary area', 'top' => '30%', 'left' => '45%' ),
		array( 'n' => 2, 'label' => 'List view of blocks (optional)', 'top' => '20%', 'left' => '12%' ),
	)
);

sparkvn_cms_guide_step(
	'prog-tabs',
	'3. Tabs: add, rename, remove',
	'3. Tabs: thêm, đổi tên, xóa',
	array(
		'Select the <strong>Tabs</strong> block.',
		'Use the tab bar controls to add a panel, rename a label, or remove a tab.',
		'Inside each tab panel, edit split/copy content like a normal section.',
	),
	'Tab labels and panels match the program levels/options.',
	'Nhãn tab và nội dung khớp cấp độ chương trình.',
	'programs-03-tabs.png',
	array(
		array( 'n' => 1, 'label' => 'Tabs block / tab bar', 'top' => '40%', 'left' => '45%' ),
	)
);

sparkvn_cms_guide_step(
	'prog-publish',
	'4. Featured image and publish',
	'4. Ảnh đại diện và đăng',
	array(
		'Set a featured image for cards/listings when used.',
		'Preview the public program URL under <code>/programs/…</code>.',
		'Publish when content is ready.',
	),
	'Program is published and linked from the Programs hub.',
	'Program đã publish và nối từ trang Programs.',
	'programs-04-publish.png',
	array(
		array( 'n' => 1, 'label' => 'Publish', 'top' => '8%', 'left' => '92%' ),
	)
);
