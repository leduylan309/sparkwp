<?php
/**
 * Guide — Pages workflow (short). Deep pattern/block steps → Patterns & blocks chapter.
 *
 * @package Spark_VN
 */

sparkvn_cms_guide_toc(
	array(
		'pages-open'    => '1. Add New Page',
		'pages-starter' => '2. Insert a page starter',
		'pages-stack'   => '3. Stack more sections',
		'pages-polish'  => '4. Polish & publish',
		'pages-deep'    => '5. Deep dive link',
	)
);

sparkvn_cms_guide_open( 'post-new.php?post_type=page', __( 'Open Pages → Add New', 'sparkvn' ) );
?>
<div class="spark-guide__note">
	<strong>Short workflow.</strong> For every Pattern category, sample inserts, Hero/Form/Tabs/Query, and block styles, open
	<a href="<?php echo esc_url( admin_url( 'admin.php?page=sparkvn-guide-patterns' ) ); ?>"><strong>Spark Guide → Patterns &amp; blocks</strong></a>.
	<span class="spark-guide__vi">Quy trình ngắn. Chi tiết pattern/block nằm ở chương <em>Patterns &amp; blocks</em>.</span>
</div>
<?php

sparkvn_cms_guide_step(
	'pages-open',
	'1. Pages → Add New',
	'1. Trang → Thêm mới',
	array(
		'Left menu <strong>Pages → Add New</strong>.',
		'Press <kbd>Esc</kbd> if the command palette covers the editor.',
	),
	'Blank page editor is open.',
	'Editor trang trống đã mở.',
	'pages-01-add-new.png',
	array(
		array( 'n' => 1, 'label' => 'Pages in admin menu', 'top' => '34%', 'left' => '7%' ),
		array( 'n' => 2, 'label' => 'Add New / Add Page', 'top' => '38%', 'left' => '8%' ),
	)
);

sparkvn_cms_guide_step(
	'pages-starter',
	'2. Insert a Spark pages starter',
	'2. Chèn starter Spark pages',
	array(
		'Click blue <strong>+</strong> → <strong>Patterns</strong> tab → <strong>Spark pages</strong>.',
		'Pick the closest starter (Guide, About/hub, Form, Programs…).',
		'Full category details and screenshots: <a href="' . esc_url( admin_url( 'admin.php?page=sparkvn-guide-patterns' ) ) . '">Patterns &amp; blocks</a>.',
	),
	'A full-page pattern is on the canvas.',
	'Pattern cả trang đã nằm trên canvas.',
	'pb-03-cat-pages.png',
	array(
		array( 'n' => 1, 'label' => 'Patterns tab', 'top' => '16%', 'left' => '14%' ),
		array( 'n' => 2, 'label' => 'Spark pages patterns', 'top' => '40%', 'left' => '30%' ),
	)
);

sparkvn_cms_guide_step(
	'pages-stack',
	'3. Stack layout / content / CTA patterns',
	'3. Ghép thêm layout / content / CTA',
	array(
		'Add mid-page sections from <em>Spark layout</em>, <em>content</em>, <em>cards</em>.',
		'End with <em>Related</em> + <em>CTA band</em> from Spark CTAs.',
		'Use Form / Tabs / Query blocks when you need live forms or CPT lists.',
	),
	'Page has a clear hero → body → CTA structure.',
	'Trang có cấu trúc hero → thân → CTA rõ.',
	'pb-20-compose.png',
	array(
		array( 'n' => 1, 'label' => 'Stacked sections in List View', 'top' => '35%', 'left' => '12%' ),
		array( 'n' => 2, 'label' => 'Composed canvas', 'top' => '50%', 'left' => '55%' ),
	)
);

sparkvn_cms_guide_step(
	'pages-polish',
	'4. Replace images, fix links, publish',
	'4. Replace ảnh, sửa link, đăng',
	array(
		'Select each image → toolbar <strong>Replace</strong>.',
		'Change buttons/links to permalinks (<code>/assessment/</code>, not <code>.html</code>).',
		'Preview desktop + mobile → Publish.',
		'Solid header pages (Contact, Policy, Joe…): set <code>_spark_solid_header=1</code> if needed.',
	),
	'Page is publish-ready with real media and links.',
	'Trang sẵn sàng publish với media/link thật.',
	'pb-13-replace-image.png',
	array(
		array( 'n' => 1, 'label' => 'Replace on image toolbar', 'top' => '28%', 'left' => '40%' ),
		array( 'n' => 2, 'label' => 'Selected image', 'top' => '45%', 'left' => '32%' ),
	)
);
?>
<section class="spark-guide__step" id="pages-deep">
	<header class="spark-guide__step-head">
		<h2>5. Continue in Patterns &amp; blocks</h2>
		<p class="spark-guide__vi">5. Tiếp tục ở chương Patterns &amp; blocks</p>
	</header>
	<p>Detailed steps with samples for every category, Hero, Form, Tabs, Card, Query blocks, and block styles:</p>
	<p class="spark-guide__vi">Chi tiết từng category, sample chèn pattern, và từng custom block:</p>
	<?php sparkvn_cms_guide_open( 'admin.php?page=sparkvn-guide-patterns', __( 'Open Patterns & blocks guide', 'sparkvn' ) ); ?>
</section>
