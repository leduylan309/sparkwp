<?php
/**
 * Guide — Resources CPT.
 *
 * @package Spark_VN
 */

sparkvn_cms_guide_toc(
	array(
		'res-open'  => '1. Add Resource',
		'res-fields'=> '2. Fields & image',
		'res-front' => '3. Library + signup form',
	)
);

sparkvn_cms_guide_open( 'edit.php?post_type=spark_resource', __( 'Open Resources list', 'sparkvn' ) );

sparkvn_cms_guide_step(
	'res-open',
	'1. Resources → Add New',
	'1. Resources → Thêm mới',
	array(
		'Left menu <strong>Resources</strong> → <strong>Add New</strong>.',
		'Enter a clear resource title.',
	),
	'Resource editor is open.',
	'Editor Resource đã mở.',
	'resources-01-add.png',
	array(
		array( 'n' => 1, 'label' => 'Resources menu', 'top' => '56%', 'left' => '7%' ),
	)
);

sparkvn_cms_guide_step(
	'res-fields',
	'2. Excerpt, image, and details',
	'2. Tóm tắt, ảnh và chi tiết',
	array(
		'Fill <strong>Excerpt</strong> with a short blurb for cards.',
		'Set a <strong>Featured image</strong>.',
		'Use custom fields only if your team stores extra links/meta here.',
		'Publish the resource.',
	),
	'Resource is ready for the library grid.',
	'Resource sẵn sàng cho lưới thư viện.',
	'resources-02-fields.png',
	array(
		array( 'n' => 1, 'label' => 'Excerpt / featured image', 'top' => '40%', 'left' => '50%' ),
	)
);

sparkvn_cms_guide_step(
	'res-front',
	'3. Resource Library page & form',
	'3. Trang Resource Library & form',
	array(
		'The Resource Library page lists items via <strong>query-resources</strong>.',
		'The signup form uses variation <em>resource</em> and stores a Lead; staff email depends on Spark Email settings.',
		'After publishing resources, refresh the front-end library to confirm cards.',
	),
	'Library shows the new resource; form still submits leads.',
	'Thư viện hiện resource mới; form vẫn tạo lead.',
	'resources-03-library.png',
	array(
		array( 'n' => 1, 'label' => 'Library cards / form area', 'top' => '55%', 'left' => '50%' ),
	)
);
