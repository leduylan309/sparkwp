<?php
/**
 * Guide — Blog posts.
 *
 * @package Spark_VN
 */

sparkvn_cms_guide_toc(
	array(
		'posts-open'      => '1. Open Add New',
		'posts-title'     => '2. Title & slug',
		'posts-body'      => '3. Body blocks',
		'posts-cats'      => '4. Categories',
		'posts-featured'  => '5. Featured image',
		'posts-excerpt'   => '6. Excerpt',
		'posts-author'    => '7. Author & date',
		'posts-preview'   => '8. Preview',
		'posts-publish'   => '9. Publish / Schedule',
		'posts-media'     => '10. Media Library',
	)
);

sparkvn_cms_guide_open( 'post-new.php', __( 'Open Posts → Add New', 'sparkvn' ) );

sparkvn_cms_guide_step(
	'posts-open',
	'1. Open Posts → Add New',
	'1. Mở Bài viết → Thêm mới',
	array(
		'In the left admin menu click <strong>Posts</strong>.',
		'Click <strong>Add New</strong> (or Add New Post).',
		'The block editor (Gutenberg) opens with a title field and empty canvas.',
	),
	'Blank post editor is open.',
	'Trình soạn thảo bài viết trống đã mở.',
	'posts-01-add-new.png',
	array(
		array( 'n' => 1, 'label' => 'Posts menu', 'top' => '28%', 'left' => '7%' ),
		array( 'n' => 2, 'label' => 'Add New', 'top' => '32%', 'left' => '7%' ),
	)
);

sparkvn_cms_guide_step(
	'posts-title',
	'2. Title and permalink slug',
	'2. Tiêu đề và đường dẫn (slug)',
	array(
		'Click <strong>Add title</strong> and type the post title.',
		'Open the permalink under the title (or Document sidebar → Permalink) and set a clean slug — avoid auto names like <code>my-post…</code>.',
		'Slug becomes the public URL, e.g. <code>/best-phonics-programs-in-hcmc/</code>.',
	),
	'Title and readable slug are set.',
	'Đã có tiêu đề và slug dễ đọc.',
	'posts-02-title.png',
	array(
		array( 'n' => 1, 'label' => 'Title field', 'top' => '22%', 'left' => '40%' ),
		array( 'n' => 2, 'label' => 'Permalink / slug', 'top' => '30%', 'left' => '28%' ),
	)
);

sparkvn_cms_guide_step(
	'posts-body',
	'3. Write the body with blocks',
	'3. Viết nội dung bằng block',
	array(
		'Click the canvas and type, or press <kbd>/</kbd> to insert blocks.',
		'Common blocks: <strong>Paragraph</strong>, <strong>Heading</strong>, <strong>List</strong>, <strong>Image</strong>, <strong>Quote</strong>.',
		'For FAQ-style Q&A use <strong>Details</strong> and set block style <strong>FAQ item</strong> when available.',
		'Keep one clear H2 per major section.',
	),
	'Article body uses proper blocks (not Custom HTML).',
	'Thân bài dùng block chuẩn, không dán HTML tùy tiện.',
	'posts-03-body.png',
	array(
		array( 'n' => 1, 'label' => 'Block inserter (+)', 'top' => '16%', 'left' => '18%' ),
		array( 'n' => 2, 'label' => 'Content canvas', 'top' => '45%', 'left' => '45%' ),
	)
);

sparkvn_cms_guide_step(
	'posts-cats',
	'4. Categories (Document sidebar)',
	'4. Chuyên mục (thanh Document)',
	array(
		'Open the right sidebar → tab <strong>Post</strong> / Document (not Block).',
		'Find <strong>Categories</strong> and check the best match.',
		'Spark categories: <em>Phonics & Reading</em>, <em>Speaking & Pronunciation</em>, <em>Academic English</em>, <em>IELTS</em>, <em>Parent Guides</em>, <em>Comparisons</em>, <em>Teacher Blogs</em>.',
		'Pick one primary category so the blog chip label stays clear (multi-select is allowed).',
	),
	'At least one Spark category is checked.',
	'Đã chọn ít nhất một chuyên mục Spark.',
	'posts-04-categories.png',
	array(
		array( 'n' => 1, 'label' => 'Document / Post tab', 'top' => '14%', 'left' => '88%' ),
		array( 'n' => 2, 'label' => 'Categories panel', 'top' => '48%', 'left' => '88%' ),
	)
);

sparkvn_cms_guide_step(
	'posts-featured',
	'5. Set the featured image',
	'5. Ảnh đại diện',
	array(
		'In Document sidebar open <strong>Featured image</strong>.',
		'Click <strong>Set featured image</strong> → upload or pick from Media Library.',
		'Use a wide photo (roughly 16∶9). This drives the blog card and social/OG image.',
	),
	'Featured image appears on the post and in blog cards.',
	'Ảnh đại diện hiện trên bài và thẻ blog.',
	'posts-05-featured.png',
	array(
		array( 'n' => 1, 'label' => 'Featured image panel', 'top' => '62%', 'left' => '88%' ),
	)
);

sparkvn_cms_guide_step(
	'posts-excerpt',
	'6. Add an excerpt (standfirst)',
	'6. Đoạn tóm tắt (excerpt)',
	array(
		'In Document sidebar open <strong>Excerpt</strong>.',
		'Write 1–2 sentences summarizing the article.',
		'This shows under the title on the single post and is used as SEO description fallback.',
	),
	'Excerpt filled; front-end standfirst will show it.',
	'Đã có excerpt; trang bài sẽ hiện đoạn mở đầu.',
	'posts-06-excerpt.png',
	array(
		array( 'n' => 1, 'label' => 'Excerpt panel', 'top' => '70%', 'left' => '88%' ),
	)
);

sparkvn_cms_guide_step(
	'posts-author',
	'7. Author and publish date',
	'7. Tác giả và ngày đăng',
	array(
		'Confirm <strong>Author</strong> in the Document sidebar.',
		'To backdate or schedule, use the Publish panel date controls (next step).',
	),
	'Correct author is selected.',
	'Đúng tác giả đã được chọn.',
	'posts-07-author.png',
	array(
		array( 'n' => 1, 'label' => 'Author panel', 'top' => '55%', 'left' => '88%' ),
	)
);

sparkvn_cms_guide_step(
	'posts-preview',
	'8. Preview the post',
	'8. Xem trước bài viết',
	array(
		'Click <strong>Preview</strong> (top right) → Preview in new tab.',
		'Check title, standfirst, featured image, categories chip, and body typography.',
	),
	'Preview matches the intended article layout.',
	'Bản xem trước khớp layout bài viết.',
	'posts-08-preview.png',
	array(
		array( 'n' => 1, 'label' => 'Preview button', 'top' => '8%', 'left' => '78%' ),
	)
);

sparkvn_cms_guide_step(
	'posts-publish',
	'9. Publish or schedule',
	'9. Đăng hoặc hẹn giờ',
	array(
		'Click the blue <strong>Publish</strong> button (top right).',
		'Review visibility (Public) and date — set a future date to <strong>Schedule</strong>.',
		'Confirm <strong>Publish</strong> / <strong>Schedule</strong> in the panel.',
	),
	'Status is Published or Scheduled; post appears on /blog/.',
	'Trạng thái Published/Scheduled; bài xuất hiện trên /blog/.',
	'posts-09-publish.png',
	array(
		array( 'n' => 1, 'label' => 'Publish button', 'top' => '8%', 'left' => '92%' ),
		array( 'n' => 2, 'label' => 'Publish panel / date', 'top' => '28%', 'left' => '88%' ),
	)
);

sparkvn_cms_guide_step(
	'posts-media',
	'10. Upload images via Media Library',
	'10. Tải ảnh qua Thư viện Media',
	array(
		'Left menu <strong>Media → Add New Media File</strong> (or Add Media inside the editor).',
		'Drop files or browse; set alt text for accessibility.',
		'Then insert into the post or set as featured image.',
	),
	'Images are in the Media Library and reusable.',
	'Ảnh đã vào Thư viện và dùng lại được.',
	'posts-10-media.png',
	array(
		array( 'n' => 1, 'label' => 'Media menu', 'top' => '36%', 'left' => '7%' ),
		array( 'n' => 2, 'label' => 'Upload area', 'top' => '40%', 'left' => '45%' ),
	)
);
?>
<div class="spark-guide__note">
	<strong>SEO note / Ghi chú SEO:</strong>
	Theme meta <code>_spark_seo_title</code> / <code>_spark_seo_description</code> may be set by import tools. Day-to-day, rely on <strong>Title</strong> + <strong>Excerpt</strong>. If Rank Math is enabled, your team may fill those fields separately.
	<span class="spark-guide__vi">Hàng ngày dùng Title + Excerpt. Rank Math (nếu bật) do team quyết định.</span>
</div>
