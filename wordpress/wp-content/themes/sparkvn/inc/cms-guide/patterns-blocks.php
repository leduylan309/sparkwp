<?php
/**
 * Guide — Patterns & blocks (deep dive).
 *
 * @package Spark_VN
 */

sparkvn_cms_guide_toc(
	array(
		'pb-rules'        => '0. Pattern-first rules',
		'pb-open-inserter'=> '1. Open the inserter',
		'pb-patterns-tab' => '2. Patterns tab & Spark categories',
		'pb-cat-pages'    => '3. Spark pages (full starters)',
		'pb-cat-layout'   => '4. Spark layout',
		'pb-cat-cards'    => '5. Spark cards',
		'pb-cat-content'  => '6. Spark content',
		'pb-cat-cta'      => '7. Spark CTAs',
		'pb-cat-forms'    => '8. Spark forms',
		'pb-insert-split' => '9. Sample: insert Split',
		'pb-insert-faq'   => '10. Sample: insert FAQ',
		'pb-insert-cta'   => '11. Sample: insert CTA band',
		'pb-edit-copy'    => '12. Edit copy after insert',
		'pb-replace-img'  => '13. Replace pattern images',
		'pb-block-styles' => '14. Core block styles',
		'pb-block-hero'   => '15. Block: Hero',
		'pb-block-form'   => '16. Block: Form',
		'pb-block-tabs'   => '17. Block: Tabs',
		'pb-block-card'   => '18. Block: Card',
		'pb-block-query'  => '19. Query blocks (CPT)',
		'pb-compose'      => '20. Compose a full page',
	)
);

sparkvn_cms_guide_open( 'post-new.php?post_type=page', __( 'Open a blank Page to practice', 'sparkvn' ) );
?>
<div class="spark-guide__note">
	<strong>This chapter is the detailed Patterns &amp; Blocks manual.</strong>
	Use a blank Page as a sandbox. Patterns are <em>unsynced samples</em> — insert, then edit.
	<span class="spark-guide__vi">Chương này là hướng dẫn chi tiết Pattern &amp; Block. Pattern = mẫu unsynced: chèn rồi sửa.</span>
</div>
<?php

sparkvn_cms_guide_step(
	'pb-rules',
	'0. Pattern-first rules (read first)',
	'0. Rule pattern-first (đọc trước)',
	array(
		'<strong>Repeated section, copy changes per page</strong> → insert an unsynced <em>Pattern</em>.',
		'<strong>Group / Columns / Details / Button / List / Heading</strong> → core block + Spark <em>block style</em>.',
		'<strong>Hero video, Tabs, Form, live CPT lists</strong> → custom <em>Spark block</em>.',
		'<strong>Do not</strong> paste full HTML pages or use Custom HTML for marketing copy.',
		'<strong>Do not</strong> edit raw image URLs — use <em>Replace</em> on the image toolbar.',
	),
	'You know when to pick Pattern vs Block vs Style.',
	'Biết khi nào dùng Pattern, Block hay Style.',
	'pb-00-rules.png',
	array(
		array( 'n' => 1, 'label' => 'Spark Guide → Patterns & blocks (this chapter)', 'top' => '62%', 'left' => '8%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-open-inserter',
	'1. Open the block inserter (+)',
	'1. Mở block inserter (+)',
	array(
		'Edit any <strong>Page</strong> (or create Pages → Add New).',
		'If a command palette / search overlay appears, press <kbd>Esc</kbd> until it closes.',
		'In the editor top bar, click the blue <strong>+</strong> (<em>Block Inserter</em>).',
		'The left panel opens with tabs: <strong>Blocks</strong> | <strong>Patterns</strong> | Media.',
		'On the <strong>Blocks</strong> tab, scroll to category <strong>SPARK VN</strong> — Hero, Tabs, Form, Card, and all Query blocks live here.',
	),
	'Inserter is open; SPARK VN custom blocks are visible under Blocks.',
	'Inserter mở; thấy nhóm block SPARK VN.',
	'pb-01-inserter.png',
	array(
		array( 'n' => 1, 'label' => 'Blue + Block Inserter', 'top' => '11%', 'left' => '18%' ),
		array( 'n' => 2, 'label' => 'SPARK VN custom blocks list', 'top' => '35%', 'left' => '18%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-patterns-tab',
	'2. Open Patterns → Spark categories',
	'2. Tab Patterns → danh mục Spark',
	array(
		'In the inserter, click the <strong>Patterns</strong> tab.',
		'You should see Spark categories (labels may wrap):',
		'<em>Spark pages</em> · <em>Spark layout</em> · <em>Spark cards</em> · <em>Spark content</em> · <em>Spark CTAs</em> · <em>Spark forms</em>',
		'Core WordPress patterns are disabled in this theme so the list stays focused.',
		'Click a category name to browse its patterns as cards/previews.',
	),
	'Pattern categories for Spark are visible and selectable.',
	'Thấy và chọn được các category pattern Spark.',
	'pb-02-patterns-tab.png',
	array(
		array( 'n' => 1, 'label' => 'Patterns tab', 'top' => '16%', 'left' => '14%' ),
		array( 'n' => 2, 'label' => 'Spark category list', 'top' => '40%', 'left' => '16%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-cat-pages',
	'3. Category: Spark pages (full-page starters)',
	'3. Category: Spark pages (trang đủ)',
	array(
		'Open <strong>Spark pages</strong>. These insert a whole page skeleton in one click.',
		'<strong>Page: Home</strong> — homepage starter (hero video capable + sections).',
		'<strong>Page: About</strong> (hub) — hub cards layout.',
		'<strong>Page: Our Story / Joe Evans / English Support / Class Size / Guide</strong> — content-page starters.',
		'<strong>Page: Program / Programs / Assessment (form)</strong> — program or form page starters.',
		'Use a page starter when building a new marketing page from scratch, then replace copy/images.',
	),
	'You can pick the closest full-page starter for a new Page.',
	'Chọn được starter trang gần nhất cho Page mới.',
	'pb-03-cat-pages.png',
	array(
		array( 'n' => 1, 'label' => 'Spark pages category', 'top' => '28%', 'left' => '16%' ),
		array( 'n' => 2, 'label' => 'Full-page pattern cards', 'top' => '45%', 'left' => '35%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-cat-layout',
	'4. Category: Spark layout',
	'4. Category: Spark layout',
	array(
		'Open <strong>Spark layout</strong> for section frames:',
		'<strong>Split / Split reverse / Split tall</strong> — image + copy rows.',
		'<strong>Copy section</strong> — long-form text column.',
		'<strong>Section heading</strong> — centered sec-head.',
		'<strong>Image pair / Photo strip</strong> — photo layouts.',
		'<strong>Tabs levels / Tab panel (split|copy)</strong> — use with Tabs block content.',
		'Stack several layout patterns to build the middle of a page.',
	),
	'Layout patterns are available to stack mid-page.',
	'Pattern layout sẵn để ghép giữa trang.',
	'pb-04-cat-layout.png',
	array(
		array( 'n' => 1, 'label' => 'Spark layout category', 'top' => '32%', 'left' => '16%' ),
		array( 'n' => 2, 'label' => 'Split / copy pattern cards', 'top' => '48%', 'left' => '35%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-cat-cards',
	'5. Category: Spark cards',
	'5. Category: Spark cards',
	array(
		'Open <strong>Spark cards</strong>:',
		'<strong>Hub grid / Info cards / Advantage cards / Q cards / Team / Testimonials</strong>.',
		'<strong>Program card…</strong> variants (Phonics, ESL, IB, Tides, IELTS, Speak Clearly) and <strong>Program listing</strong>.',
		'<strong>Pathway / Program detail</strong> for homepage-style program storytelling.',
		'After insert, edit each card title, text, link, and Replace images.',
	),
	'Card grids can be dropped in without building from scratch.',
	'Ghép được lưới card mà không dựng từ đầu.',
	'pb-05-cat-cards.png',
	array(
		array( 'n' => 1, 'label' => 'Spark cards category', 'top' => '36%', 'left' => '16%' ),
		array( 'n' => 2, 'label' => 'Card pattern previews', 'top' => '50%', 'left' => '40%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-cat-content',
	'6. Category: Spark content',
	'6. Category: Spark content',
	array(
		'Open <strong>Spark content</strong> for teaching/guide sections:',
		'<strong>Summary (In short)</strong>, <strong>Two lists</strong>, <strong>Feature list</strong>, <strong>FAQ</strong>, <strong>Notice</strong> (left copy + image), <strong>Copy center</strong> (centered multi-image), <strong>Flag list</strong>.',
		'<strong>Mapping table / CEFR / Verdict / Pillars / Scorecard</strong>.',
		'<strong>Numbered steps / Step grid / Roadmap / Parent timeline / Chip list</strong>.',
		'FAQ uses core <em>Details</em> blocks — apply style <strong>FAQ item</strong> if needed.',
	),
	'Content patterns cover guide/program educational sections.',
	'Đủ pattern nội dung cho trang guide/program.',
	'pb-06-cat-content.png',
	array(
		array( 'n' => 1, 'label' => 'Spark content category', 'top' => '40%', 'left' => '16%' ),
		array( 'n' => 2, 'label' => 'FAQ / summary / roadmap cards', 'top' => '52%', 'left' => '40%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-cat-cta',
	'7. Category: Spark CTAs',
	'7. Category: Spark CTAs',
	array(
		'Open <strong>Spark CTAs</strong>:',
		'<strong>CTA band</strong> — purple assessment band (usually page end).',
		'<strong>Related pages</strong> — related pills (edit links per page — unsynced).',
		'<strong>Inline CTA / Promo band</strong> — mid-page prompts.',
		'Always rewrite CTA button URLs to real permalinks (<code>/assessment/</code>).',
	),
	'CTA/Related patterns are ready to place at the end of pages.',
	'Pattern CTA/Related sẵn để đặt cuối trang.',
	'pb-07-cat-cta.png',
	array(
		array( 'n' => 1, 'label' => 'Spark CTAs category', 'top' => '44%', 'left' => '16%' ),
		array( 'n' => 2, 'label' => 'CTA band / Related cards', 'top' => '55%', 'left' => '40%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-cat-forms',
	'8. Category: Spark forms (connect)',
	'8. Category: Spark forms',
	array(
		'Open <strong>Spark forms</strong>:',
		'<strong>Form split</strong> — assessment form + copy.',
		'<strong>Contact + map / Map card</strong> — contact layouts (map may use Custom HTML iframe — allowed exception).',
		'<strong>Portal card / Store catalog</strong> — portal & store anchors (store uses query-prizes).',
		'Form block variations: assessment, contact, resource, ask-teacher (see Block: Form below).',
	),
	'Form/connect patterns are available for lead-capture pages.',
	'Pattern form/connect sẵn cho trang thu lead.',
	'pb-08-cat-forms.png',
	array(
		array( 'n' => 1, 'label' => 'Spark forms category', 'top' => '48%', 'left' => '16%' ),
		array( 'n' => 2, 'label' => 'Form split / contact patterns', 'top' => '58%', 'left' => '40%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-insert-split',
	'9. Sample: insert pattern “Split”',
	'9. Sample: chèn pattern Split',
	array(
		'Patterns → <strong>Spark layout</strong> → click <strong>Split</strong>.',
		'The canvas now shows an image column + copy column (sample text/photo).',
		'This is unsynced: editing it does not change other pages.',
		'Next steps: rewrite headings/paragraphs; Replace the image; fix button links.',
	),
	'A Split section sample is on the page canvas.',
	'Canvas đang có sẵn section Split mẫu.',
	'pb-09-sample-split.png',
	array(
		array( 'n' => 1, 'label' => 'Inserted Split on canvas', 'top' => '45%', 'left' => '55%' ),
		array( 'n' => 2, 'label' => 'Image side (Replace later)', 'top' => '45%', 'left' => '35%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-insert-faq',
	'10. Sample: insert pattern “FAQ”',
	'10. Sample: chèn pattern FAQ',
	array(
		'Patterns → <strong>Spark content</strong> → <strong>FAQ</strong>.',
		'You get a FAQ list built from <strong>Details</strong> blocks.',
		'Click each question to edit the summary; open the panel to edit the answer.',
		'In the Block sidebar, confirm style <strong>FAQ item</strong> on Details when available.',
	),
	'FAQ accordion sample is editable on the canvas.',
	'FAQ mẫu đã nằm trên canvas và sửa được.',
	'pb-10-sample-faq.png',
	array(
		array( 'n' => 1, 'label' => 'FAQ details list', 'top' => '48%', 'left' => '50%' ),
		array( 'n' => 2, 'label' => 'Block sidebar / styles', 'top' => '30%', 'left' => '90%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-insert-cta',
	'11. Sample: insert “CTA band”',
	'11. Sample: chèn CTA band',
	array(
		'Patterns → <strong>Spark CTAs</strong> → <strong>CTA band</strong>.',
		'Purple band with headline, lead, and gold/primary button appears.',
		'Edit the headline and button label; set button URL to <code>/assessment/</code> or Contact.',
		'Place this near the end of most marketing pages (with Related).',
	),
	'CTA band sample sits on the canvas with editable button.',
	'CTA band mẫu trên canvas, nút sửa được.',
	'pb-11-sample-cta.png',
	array(
		array( 'n' => 1, 'label' => 'Purple CTA band', 'top' => '55%', 'left' => '50%' ),
		array( 'n' => 2, 'label' => 'CTA button to edit/link', 'top' => '65%', 'left' => '45%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-edit-copy',
	'12. Edit copy after inserting a pattern',
	'12. Sửa chữ sau khi chèn pattern',
	array(
		'Click any heading or paragraph inside the pattern.',
		'Type over sample English copy — keep one H2 per section.',
		'Use List View (top bar) if you need to select a nested Group/Columns wrapper.',
		'Save Draft often while practicing.',
	),
	'Sample lorem/placeholder text is replaced with real copy.',
	'Đã thay chữ mẫu bằng nội dung thật.',
	'pb-12-edit-copy.png',
	array(
		array( 'n' => 1, 'label' => 'Selected heading/paragraph', 'top' => '40%', 'left' => '55%' ),
		array( 'n' => 2, 'label' => 'List View (optional)', 'top' => '11%', 'left' => '28%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-replace-img',
	'13. Replace images (never edit raw src)',
	'13. Replace ảnh (không sửa raw src)',
	array(
		'Click an image inside the pattern until the image toolbar appears.',
		'Click <strong>Replace</strong> → Open Media Library / Upload.',
		'Pick a Media Library image (seeded campus photos exist) → Select.',
		'Do <strong>not</strong> switch to Code editor to paste URLs.',
	),
	'Image shows the new Media Library asset; toolbar Replace was used.',
	'Ảnh mới từ Media Library; đã dùng Replace trên toolbar.',
	'pb-13-replace-image.png',
	array(
		array( 'n' => 1, 'label' => 'Selected image', 'top' => '45%', 'left' => '32%' ),
		array( 'n' => 2, 'label' => 'Replace on block toolbar', 'top' => '28%', 'left' => '40%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-block-styles',
	'14. Apply Spark block styles on core blocks',
	'14. Gắn Spark block styles cho core block',
	array(
		'Select a <strong>Group</strong> → sidebar Styles: <em>Ivory 2</em>, <em>Purple</em>, <em>Tight</em>.',
		'Select <strong>Columns</strong> → <em>Split</em> / <em>Split reverse</em>.',
		'Select <strong>Details</strong> → <em>FAQ item</em>.',
		'Select <strong>Button</strong> → <em>Gold</em> (on purple) or <em>Ghost</em>.',
		'Select <strong>List</strong> → <em>Chips</em>; <strong>Heading</strong> → <em>Title hair</em> when needed.',
	),
	'Core blocks pick up Spark visual styles from the sidebar.',
	'Core block nhận style Spark từ sidebar.',
	'pb-14-block-styles.png',
	array(
		array( 'n' => 1, 'label' => 'Selected Group/Columns', 'top' => '45%', 'left' => '45%' ),
		array( 'n' => 2, 'label' => 'Styles panel in sidebar', 'top' => '35%', 'left' => '90%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-block-hero',
	'15. Custom block: Hero (sparkvn/hero)',
	'15. Block Hero',
	array(
		'Inserter → <strong>Blocks</strong> tab → search <strong>Hero</strong> (category Spark).',
		'Insert Hero. In the sidebar set variation <em>page</em> (image hero) or <em>home</em> (video capable).',
		'Fill eyebrow, title, lead, CTA label/URL; set image (or video/poster for home).',
		'Place Hero at the top of marketing pages (page starters often already include it).',
	),
	'Hero block is on the canvas with sidebar fields filled.',
	'Block Hero trên canvas, field sidebar đã điền.',
	'pb-15-block-hero.png',
	array(
		array( 'n' => 1, 'label' => 'Hero on canvas', 'top' => '35%', 'left' => '50%' ),
		array( 'n' => 2, 'label' => 'Hero settings sidebar', 'top' => '40%', 'left' => '90%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-block-form',
	'16. Custom block: Form (sparkvn/form)',
	'16. Block Form',
	array(
		'Blocks → search <strong>Form</strong>.',
		'In sidebar choose variation: <em>assessment</em>, <em>contact</em>, <em>resource</em>, or <em>ask-teacher</em>.',
		'Optional heading/subtext fields.',
		'Submissions create <strong>Leads</strong> and may email staff (Spark Email settings).',
	),
	'Form variation matches the page purpose.',
	'Dúng variation form với mục đích trang.',
	'pb-16-block-form.png',
	array(
		array( 'n' => 1, 'label' => 'Form card on canvas', 'top' => '45%', 'left' => '50%' ),
		array( 'n' => 2, 'label' => 'Variation in sidebar', 'top' => '35%', 'left' => '90%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-block-tabs',
	'17. Custom block: Tabs (+ tab panels)',
	'17. Block Tabs (+ tab panel)',
	array(
		'Insert <strong>Tabs</strong>. Child <strong>Tab panel</strong> blocks hold each panel’s content.',
		'Use the tab bar UI to add, rename, or remove tabs.',
		'Variations: default, opt-tabs, school-tabs, letters — pick in sidebar.',
		'You can also start from pattern <em>Program levels (tabs)</em> then edit panels.',
	),
	'Tabs render with editable labels and panel content.',
	'Tabs hiện đúng, sửa được nhãn và nội dung panel.',
	'pb-17-block-tabs.png',
	array(
		array( 'n' => 1, 'label' => 'Tab bar', 'top' => '38%', 'left' => '45%' ),
		array( 'n' => 2, 'label' => 'Active panel content', 'top' => '55%', 'left' => '50%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-block-card',
	'18. Custom block: Card',
	'18. Block Card',
	array(
		'Insert <strong>Card</strong> for a single hub/advantage/team/testimonial/program teaser.',
		'Sidebar: variation, title, excerpt, image, link URL, optional cite/role fields.',
		'Prefer card <em>patterns</em> (grids) when you need many cards at once; use the block for one-off cards.',
	),
	'Single card block is configured in the sidebar.',
	'Một card block đã cấu hình trong sidebar.',
	'pb-18-block-card.png',
	array(
		array( 'n' => 1, 'label' => 'Card on canvas', 'top' => '45%', 'left' => '40%' ),
		array( 'n' => 2, 'label' => 'Card attributes sidebar', 'top' => '40%', 'left' => '90%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-block-query',
	'19. Query blocks (live CPT data)',
	'19. Query blocks (dữ liệu CPT sống)',
	array(
		'<strong>Query programs</strong> — live program teasers from Programs CPT (prefer over static program-card clones on the hub).',
		'<strong>Query posts</strong> — blog grids (variations: blog / featured / more).',
		'<strong>Query prizes</strong> — Spark Store prize grids.',
		'<strong>Query resources</strong> — Resource Library cards.',
		'Insert from Blocks → search the query name; publish CPT items to see them appear.',
	),
	'Query block lists update when CPT content changes.',
	'Query block tự cập nhật khi CPT đổi.',
	'pb-19-block-query.png',
	array(
		array( 'n' => 1, 'label' => 'Query block on canvas', 'top' => '45%', 'left' => '50%' ),
		array( 'n' => 2, 'label' => 'Query settings', 'top' => '35%', 'left' => '90%' ),
	)
);

sparkvn_cms_guide_step(
	'pb-compose',
	'20. Compose a full page (checklist)',
	'20. Ghép một trang đủ (checklist)',
	array(
		'Start: <strong>Spark pages</strong> starter <em>or</em> Hero block + blank page.',
		'Middle: stack <em>layout</em> + <em>content</em> + <em>cards</em> patterns as needed.',
		'Dynamic bits: Form / Tabs / Query blocks where data must stay live.',
		'End: <strong>Related</strong> + <strong>CTA band</strong> (unless page type opts out).',
		'Replace all images; fix all links to WP permalinks; Preview desktop + mobile; Publish.',
	),
	'Page is built only from patterns/blocks — no pasted HTML document.',
	'Trang chỉ ghép từ pattern/block — không dán HTML cả trang.',
	'pb-20-compose.png',
	array(
		array( 'n' => 1, 'label' => 'List View of stacked sections', 'top' => '35%', 'left' => '12%' ),
		array( 'n' => 2, 'label' => 'Canvas page composition', 'top' => '50%', 'left' => '55%' ),
	)
);
?>
<div class="spark-guide__note">
	<strong>Catalog reference / Tham chiếu catalog:</strong>
	Full pattern list lives in the repo at <code>PATTERN-SYSTEM/02-pattern-catalog.md</code>.
	Blocks &amp; styles: <code>PATTERN-SYSTEM/03-blocks-and-styles.md</code>.
	<span class="spark-guide__vi">Danh sách đầy đủ nằm trong folder PATTERN-SYSTEM của repo.</span>
</div>
