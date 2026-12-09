<?php
/**
 * Guide — Menus (Appearance → Menus).
 *
 * @package Spark_VN
 */

sparkvn_cms_guide_toc(
	array(
		'menus-open'      => '1. Open Menus',
		'menus-structure'  => '2. Edit menu structure',
		'menus-add'        => '3. Add pages / custom links',
		'menus-locations'  => '4. Assign Primary location',
		'menus-save'       => '5. Save & check front-end',
	)
);

sparkvn_cms_guide_open( 'nav-menus.php', __( 'Open Appearance → Menus', 'sparkvn' ) );
?>
<div class="spark-guide__note">
	<strong>Theme locations.</strong> Spark registers <code>Primary</code> (<code>menu-1</code>) for the header + mobile drawer.
	The <code>Footer</code> location exists in the theme but the footer markup is still hard-coded — use <strong>Primary</strong> for navigation changes.
	<span class="spark-guide__vi">Spark dùng location <em>Primary</em> cho header và menu mobile. Location <em>Footer</em> đã đăng ký nhưng footer hiện vẫn hard-code — chỉnh nav chính ở Primary.</span>
</div>
<?php

sparkvn_cms_guide_step(
	'menus-open',
	'1. Open Appearance → Menus',
	'1. Mở Giao diện → Menu',
	array(
		'In the left admin menu go to <strong>Appearance → Menus</strong> (or use the button above).',
		'You should see tabs: <strong>Edit Menus</strong> and <strong>Manage Locations</strong>.',
		'If no menu exists yet, WordPress shows “Create a new menu” — give it a name (e.g. <code>Primary</code>) and create it.',
	),
	'The Menus screen is open with Edit Menus selected.',
	'Màn hình Menus đã mở, tab Edit Menus đang chọn.',
	'menus-01-open.png',
	array(
		array( 'n' => 1, 'label' => 'Appearance → Menus', 'top' => '55%', 'left' => '7%' ),
		array( 'n' => 2, 'label' => 'Edit Menus screen', 'top' => '20%', 'left' => '40%' ),
	)
);

sparkvn_cms_guide_step(
	'menus-structure',
	'2. Edit the menu structure',
	'2. Sửa cấu trúc menu',
	array(
		'Select the menu you use for the header (usually named <strong>Primary</strong> / similar) from the dropdown at the top, then <strong>Select</strong>.',
		'In the middle column, drag items to reorder. Indent an item slightly to the right to make it a <strong>submenu</strong> (dropdown).',
		'Expand an item’s arrow to rename the <strong>Navigation Label</strong> (what visitors see) without changing the page title.',
		'Remove an item with <strong>Remove</strong> inside that panel — this does not delete the page itself.',
	),
	'Order and labels match the intended header nav.',
	'Thứ tự và nhãn khớp menu header mong muốn.',
	'menus-02-structure.png',
	array(
		array( 'n' => 1, 'label' => 'Menu item list (drag to reorder)', 'top' => '45%', 'left' => '45%' ),
		array( 'n' => 2, 'label' => 'Expand item → Navigation Label', 'top' => '35%', 'left' => '55%' ),
	)
);

sparkvn_cms_guide_step(
	'menus-add',
	'3. Add pages, posts, or custom links',
	'3. Thêm trang, bài, hoặc custom link',
	array(
		'Left column: open <strong>Pages</strong> (or View All / Search), check the pages you need, click <strong>Add to Menu</strong>.',
		'For external or special URLs use <strong>Custom Links</strong>: paste URL + link text → Add to Menu.',
		'Prefer real WordPress pages (permalinks like <code>/assessment/</code>) over prototype <code>.html</code> paths.',
		'After adding, drag new items into the correct position in the structure list.',
	),
	'New items appear in the menu structure ready to reorder.',
	'Item mới đã nằm trong cấu trúc menu, sẵn sàng kéo sắp xếp.',
	'menus-03-add.png',
	array(
		array( 'n' => 1, 'label' => 'Pages / Custom Links panels', 'top' => '40%', 'left' => '18%' ),
		array( 'n' => 2, 'label' => 'Add to Menu', 'top' => '55%', 'left' => '18%' ),
	)
);

sparkvn_cms_guide_step(
	'menus-locations',
	'4. Assign the Primary theme location',
	'4. Gán location Primary',
	array(
		'Still on Edit Menus: scroll to <strong>Menu Settings → Display location</strong> and check <strong>Primary</strong>.',
		'Or open the <strong>Manage Locations</strong> tab and choose your menu in the <strong>Primary</strong> dropdown, then Save.',
		'Only one menu should be assigned to Primary. The same menu powers desktop header links and the mobile drawer.',
	),
	'Primary location points at your header menu.',
	'Location Primary đã trỏ đúng menu header.',
	'menus-04-locations.png',
	array(
		array( 'n' => 1, 'label' => 'Manage Locations tab / Primary row', 'top' => '25%', 'left' => '35%' ),
		array( 'n' => 2, 'label' => 'Primary display location', 'top' => '40%', 'left' => '45%' ),
	)
);

sparkvn_cms_guide_step(
	'menus-save',
	'5. Save and verify on the front-end',
	'5. Lưu và kiểm tra ngoài site',
	array(
		'Click <strong>Save Menu</strong> (top or bottom of the structure column).',
		'Open the site front-end (new tab): check desktop header links and the mobile hamburger drawer.',
		'If a link 404s, edit that menu item or fix the page slug — do not leave broken custom URLs.',
		'With Polylang active, create / assign a menu per language (see <a href="' . esc_url( admin_url( 'admin.php?page=sparkvn-guide-languages' ) ) . '">Languages (Polylang)</a>).',
	),
	'Header and mobile nav show the updated items.',
	'Header và menu mobile hiện đúng các mục vừa lưu.',
	'menus-05-save.png',
	array(
		array( 'n' => 1, 'label' => 'Save Menu button', 'top' => '18%', 'left' => '78%' ),
	)
);
