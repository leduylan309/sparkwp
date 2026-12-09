<?php
/**
 * Guide — Prizes / Store.
 *
 * @package Spark_VN
 */

sparkvn_cms_guide_toc(
	array(
		'prize-open'  => '1. Manage prizes',
		'prize-group' => '2. Prize groups',
		'prize-front' => '3. How they appear on the Store',
	)
);

sparkvn_cms_guide_open( 'edit.php?post_type=spark_prize', __( 'Open Prizes list', 'sparkvn' ) );

sparkvn_cms_guide_step(
	'prize-open',
	'1. Add or edit a Prize',
	'1. Thêm / sửa Prize',
	array(
		'Left menu <strong>Prizes</strong> → Add New (or edit an existing prize).',
		'Set <strong>Title</strong>, <strong>Excerpt</strong> (short description), and <strong>Featured image</strong>.',
		'Save / Publish the prize.',
	),
	'Prize appears in the Prizes list.',
	'Prize hiện trong danh sách Prizes.',
	'prizes-01-edit.png',
	array(
		array( 'n' => 1, 'label' => 'Prizes menu', 'top' => '52%', 'left' => '7%' ),
		array( 'n' => 2, 'label' => 'Title / featured image', 'top' => '30%', 'left' => '45%' ),
	)
);

sparkvn_cms_guide_step(
	'prize-group',
	'2. Assign a Prize group',
	'2. Gán Prize group',
	array(
		'In the prize editor, find taxonomy <strong>Prize groups</strong>.',
		'Assign the correct group (store sections use these groups).',
		'You can manage groups under Prizes → Prize groups.',
	),
	'Prize is filed under the right store section.',
	'Prize thuộc đúng nhóm trên Store.',
	'prizes-02-groups.png',
	array(
		array( 'n' => 1, 'label' => 'Prize groups panel', 'top' => '45%', 'left' => '88%' ),
	)
);

sparkvn_cms_guide_step(
	'prize-front',
	'3. Front-end Store display',
	'3. Hiển thị trên Store',
	array(
		'The Spark Store page uses the <strong>query-prizes</strong> block / Store pattern to list live prizes.',
		'After publishing prizes, view the Store page on the front end to confirm cards and groups.',
		'No need to hard-code prize HTML into the page.',
	),
	'Store page shows updated prizes automatically.',
	'Trang Store tự hiện prize mới.',
	'prizes-03-store.png',
	array(
		array( 'n' => 1, 'label' => 'Store front-end cards', 'top' => '50%', 'left' => '50%' ),
	)
);
