<?php
/**
 * Guide — Languages with Polylang.
 *
 * @package Spark_VN
 */

sparkvn_cms_guide_toc(
	array(
		'lang-plugin'   => '1. Activate Polylang',
		'lang-wizard'   => '2. Setup wizard (languages)',
		'lang-list'     => '3. Languages screen',
		'lang-translate'=> '4. Translate pages & posts',
		'lang-menus'    => '5. Menus per language',
		'lang-switcher' => '6. Language switcher',
		'lang-tips'     => '7. Spark tips',
	)
);

sparkvn_cms_guide_open( 'admin.php?page=mlang', __( 'Open Languages (Polylang)', 'sparkvn' ) );
?>
<div class="spark-guide__note">
	<strong>Plugin:</strong> Spark uses free <strong>Polylang</strong> (not Polylang Pro). Typical pair: <strong>English (en)</strong> + <strong>Tiếng Việt (vi)</strong>.
	Editors translate content; Administrators manage languages and URL settings.
	<span class="spark-guide__vi">Dùng Polylang bản miễn phí. Thường cấu hình Anh + Việt. Editor dịch nội dung; Admin quản lý ngôn ngữ và URL.</span>
</div>
<?php

sparkvn_cms_guide_step(
	'lang-plugin',
	'1. Activate Polylang',
	'1. Kích hoạt Polylang',
	array(
		'Go to <strong>Plugins</strong> and find <strong>Polylang</strong>.',
		'Click <strong>Activate</strong> if it is not active yet.',
		'WordPress may redirect you to the Polylang <strong>setup wizard</strong> on first activation.',
	),
	'Polylang is active and Languages appears in the admin menu.',
	'Polylang đã active; menu Languages hiện ở sidebar admin.',
	'lang-01-plugin.png',
	array(
		array( 'n' => 1, 'label' => 'Plugins → Polylang', 'top' => '45%', 'left' => '7%' ),
		array( 'n' => 2, 'label' => 'Activate / active status', 'top' => '40%', 'left' => '35%' ),
	)
);

sparkvn_cms_guide_step(
	'lang-wizard',
	'2. Run the setup wizard',
	'2. Chạy setup wizard',
	array(
		'Add at least two languages (e.g. <strong>English</strong> and <strong>Vietnamese</strong>). Set one as the <strong>default</strong> (usually English for this site).',
		'Choose how URLs look: language code in the path is the usual choice (<code>/vi/about/</code> vs <code>/about/</code>).',
		'Finish the wizard — you can change settings later under <strong>Languages → Settings</strong>.',
	),
	'Both languages exist and a default language is set.',
	'Đã có đủ 2 ngôn ngữ và một ngôn ngữ mặc định.',
	'lang-02-wizard.png',
	array(
		array( 'n' => 1, 'label' => 'Add / select languages', 'top' => '35%', 'left' => '40%' ),
		array( 'n' => 2, 'label' => 'Continue / next step', 'top' => '80%', 'left' => '55%' ),
	)
);

sparkvn_cms_guide_step(
	'lang-list',
	'3. Review the Languages list',
	'3. Xem danh sách Languages',
	array(
		'Open <strong>Languages</strong> in the left admin menu (or use the button at the top of this chapter).',
		'Confirm flags, locale, slug (<code>en</code>, <code>vi</code>), order, and which language is default (★).',
		'Use <strong>Languages → Settings</strong> for URL, media, and detection options if you need to adjust after the wizard.',
	),
	'Languages table shows EN + VI (or your chosen pair) correctly.',
	'Bảng Languages hiện đúng EN + VI (hoặc cặp bạn chọn).',
	'lang-03-list.png',
	array(
		array( 'n' => 1, 'label' => 'Languages admin menu', 'top' => '50%', 'left' => '7%' ),
		array( 'n' => 2, 'label' => 'Languages table', 'top' => '40%', 'left' => '45%' ),
	)
);

sparkvn_cms_guide_step(
	'lang-translate',
	'4. Translate a page or post',
	'4. Dịch một Page / Post',
	array(
		'Open <strong>Pages</strong> (or Posts). After languages exist, Polylang adds language columns (e.g. <strong>English</strong>, <strong>Tiếng Việt</strong>).',
		'If columns are empty, finish/skip the setup wizard and let Polylang assign the default language to existing content (follow the admin notices).',
		'On a row, click the <strong>+</strong> under Vietnamese to create a linked translation draft — or open the page editor and use the Languages panel / flags in the sidebar.',
		'Replace title, slug, and body for Vietnamese. Reuse Spark patterns/blocks; swap copy and media. Publish — EN and VI stay linked.',
	),
	'EN and VI versions are linked and each has its own content.',
	'Bản EN và VI đã liên kết, mỗi bản có nội dung riêng.',
	'lang-04-translate.png',
	array(
		array( 'n' => 1, 'label' => 'Language columns (EN / VI)', 'top' => '28%', 'left' => '68%' ),
		array( 'n' => 2, 'label' => 'Add translation (+)', 'top' => '38%', 'left' => '78%' ),
	)
);

sparkvn_cms_guide_step(
	'lang-menus',
	'5. Menus per language + language switcher item',
	'5. Menu theo ngôn ngữ + language switcher',
	array(
		'Polylang treats menus as language-specific. Create (or duplicate) a menu for Vietnamese with VI page links, then assign <strong>Primary</strong> for that language.',
		'On <strong>Appearance → Menus</strong>, open the <strong>Language switcher</strong> panel (left column) to add a switcher item into the menu if you want EN/VI toggles in the header.',
		'See also <a href="' . esc_url( admin_url( 'admin.php?page=sparkvn-guide-menus' ) ) . '">Menus</a> for structure / locations.',
	),
	'Each language has a Primary menu; optional switcher item is available.',
	'Mỗi ngôn ngữ có menu Primary; có thể thêm Language switcher vào menu.',
	'lang-05-menus.png',
	array(
		array( 'n' => 1, 'label' => 'Language switcher panel', 'top' => '35%', 'left' => '18%' ),
		array( 'n' => 2, 'label' => 'Primary display location', 'top' => '72%', 'left' => '40%' ),
	)
);

sparkvn_cms_guide_step(
	'lang-switcher',
	'6. Language switcher (optional)',
	'6. Language switcher (tuỳ chọn)',
	array(
		'Polylang can output a language switcher via <strong>Appearance → Widgets / Menus</strong> (add “Language switcher”) or a theme integration.',
		'Spark header does not ship a built-in switcher block — add one in a menu or ask a developer to place <code>pll_the_languages()</code> in the header if you need flags in the nav.',
		'Always test switching on a translated page pair so visitors land on the matching translation, not the homepage only.',
	),
	'Visitors can move between EN and VI on translated URLs.',
	'User chuyển được EN ↔ VI trên URL đã có bản dịch.',
	'lang-06-switcher.png',
	array(
		array( 'n' => 1, 'label' => 'Language switcher settings / menu item', 'top' => '40%', 'left' => '40%' ),
	)
);
?>
<section class="spark-guide__step" id="lang-tips">
	<header class="spark-guide__step-head">
		<h2>7. Spark-specific tips</h2>
		<p class="spark-guide__vi">7. Lưu ý riêng cho Spark</p>
	</header>
	<ol class="spark-guide__actions">
		<li>Translate <strong>Pages</strong> used in the Primary menu first (Home, Programs hub, Assessment, Contact…), then blog posts.</li>
		<li>Custom post types (Programs, Prizes, Resources, Leads): enable them for translation under <strong>Languages → Settings</strong> if Polylang does not show flags yet.</li>
		<li>Forms / Leads stay operational per language URL — staff email template is English; lead fields still capture what the visitor typed.</li>
		<li>Do not duplicate the whole site by copying HTML files — always create Polylang-linked translations inside WordPress.</li>
	</ol>
	<p class="spark-guide__result"><strong><?php esc_html_e( 'Expected result:', 'sparkvn' ); ?></strong> EN default site works; VI translations are linked and reachable via <code>/vi/…</code> (or your chosen URL mode).</p>
	<p class="spark-guide__vi">Site EN mặc định chạy ổn; bản VI đã liên kết và vào được qua <code>/vi/…</code> (hoặc kiểu URL bạn chọn).</p>
</section>
