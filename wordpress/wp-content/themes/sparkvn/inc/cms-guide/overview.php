<?php
/**
 * Guide — Overview.
 *
 * @package Spark_VN
 */

sparkvn_cms_guide_toc(
	array(
		'who'      => 'Who this is for',
		'safety'   => 'Safety rules',
		'patterns' => 'Patterns & blocks (important)',
		'chapters' => 'All chapters',
	)
);
?>
<div class="spark-guide__note">
	<strong>English primary / Tiếng Việt phụ.</strong>
	WordPress admin screenshots stay in English. Follow the numbered circles on each screenshot.
	<br /><span class="spark-guide__vi">Ảnh chụp giao diện Admin giữ tiếng Anh. Làm theo các vòng số trên screenshot.</span>
</div>

<?php
sparkvn_cms_guide_step(
	'who',
	'Who this is for',
	'Dành cho ai',
	array(
		'<strong>Editors</strong> — create and publish Blog posts, Pages (patterns), Programs, Prizes, Resources; review Leads.',
		'<strong>Administrators</strong> — everything Editors can do, plus <em>Menus</em>, <em>Languages (Polylang)</em>, and <em>Spark Email</em>.',
		'Open any chapter from the purple pills above or the left admin menu <strong>Spark Guide</strong>.',
	),
	'You know which menu items apply to your role.',
	'Bạn biết mục nào dành cho Editor và mục nào chỉ Admin.',
	'overview-menu.png',
	array(
		array( 'n' => 1, 'label' => 'Spark Guide in left admin menu', 'top' => '58%', 'left' => '7%' ),
		array( 'n' => 2, 'label' => 'Open Overview / chapter from submenu', 'top' => '61%', 'left' => '9%' ),
	)
);

sparkvn_cms_guide_step(
	'safety',
	'Safety rules before you publish',
	'Quy tắc an toàn trước khi đăng',
	array(
		'Save as <strong>Draft</strong> first; use <strong>Preview</strong> before Publish.',
		'For images inside patterns: use block toolbar <strong>Replace</strong> — do not edit raw image URLs.',
		'Never leave prototype links like <code>about.html</code> — always use WordPress permalinks (<code>/about/</code>).',
		'One H2 per section on marketing pages. End most pages with Related + CTA band.',
	),
	'Content is editable, previewable, and free of broken HTML links.',
	'Nội dung chỉnh được trong editor, xem trước được, không còn link .html hỏng.'
);
?>
<section class="spark-guide__step" id="patterns">
	<header class="spark-guide__step-head">
		<h2>Patterns &amp; blocks (most important for Editors)</h2>
		<p class="spark-guide__vi">Patterns &amp; blocks — phần quan trọng nhất cho Editor</p>
	</header>
	<p>Full walkthrough of every Spark pattern category, sample inserts (Split, FAQ, CTA), Hero/Form/Tabs/Card/Query blocks, and block styles — with annotated screenshots:</p>
	<p class="spark-guide__vi">Hướng dẫn đầy đủ từng category pattern, sample khi chèn, và từng custom block kèm screenshot có khoanh số:</p>
	<?php sparkvn_cms_guide_open( 'admin.php?page=sparkvn-guide-patterns', __( 'Open Patterns & blocks guide', 'sparkvn' ) ); ?>
</section>
<?php


<section class="spark-guide__step" id="chapters">
	<header class="spark-guide__step-head">
		<h2>All chapters</h2>
		<p class="spark-guide__vi">Tất cả các chương hướng dẫn</p>
	</header>
	<div class="spark-guide__cards">
		<?php foreach ( sparkvn_cms_guide_chapters() as $slug => $chapter ) : ?>
			<?php if ( ! current_user_can( $chapter['cap'] ) ) { continue; } ?>
			<a class="spark-guide__card" href="<?php echo esc_url( admin_url( 'admin.php?page=' . $slug ) ); ?>">
				<strong><?php echo esc_html( $chapter['title'] ); ?></strong>
				<span class="spark-guide__vi"><?php echo 'sparkvn-guide' === $slug ? 'Tổng quan' : esc_html( $chapter['title'] ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
</section>
