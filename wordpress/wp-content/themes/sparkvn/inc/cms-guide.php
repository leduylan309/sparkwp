<?php
/**
 * Spark CMS Guide — Admin help for Editors & Admins.
 *
 * @package Spark_VN
 */

/**
 * Guide chapters registry.
 *
 * @return array<string, array{title:string,cap:string,file:string}>
 */
function sparkvn_cms_guide_chapters(): array {
	return array(
		'sparkvn-guide'           => array(
			'title' => __( 'Overview', 'sparkvn' ),
			'cap'   => 'edit_posts',
			'file'  => 'overview.php',
		),
		'sparkvn-guide-posts'     => array(
			'title' => __( 'Blog posts', 'sparkvn' ),
			'cap'   => 'edit_posts',
			'file'  => 'posts.php',
		),
		'sparkvn-guide-pages'     => array(
			'title' => __( 'Pages & patterns', 'sparkvn' ),
			'cap'   => 'edit_posts',
			'file'  => 'pages.php',
		),
		'sparkvn-guide-patterns'  => array(
			'title' => __( 'Patterns & blocks', 'sparkvn' ),
			'cap'   => 'edit_posts',
			'file'  => 'patterns-blocks.php',
		),
		'sparkvn-guide-programs'  => array(
			'title' => __( 'Programs', 'sparkvn' ),
			'cap'   => 'edit_posts',
			'file'  => 'programs.php',
		),
		'sparkvn-guide-prizes'    => array(
			'title' => __( 'Prizes / Store', 'sparkvn' ),
			'cap'   => 'edit_posts',
			'file'  => 'prizes.php',
		),
		'sparkvn-guide-resources' => array(
			'title' => __( 'Resources', 'sparkvn' ),
			'cap'   => 'edit_posts',
			'file'  => 'resources.php',
		),
		'sparkvn-guide-leads'     => array(
			'title' => __( 'Leads', 'sparkvn' ),
			'cap'   => 'edit_posts',
			'file'  => 'leads.php',
		),
		'sparkvn-guide-menus'     => array(
			'title' => __( 'Menus', 'sparkvn' ),
			'cap'   => 'edit_posts',
			'file'  => 'menus.php',
		),
		'sparkvn-guide-languages' => array(
			'title' => __( 'Languages (Polylang)', 'sparkvn' ),
			'cap'   => 'edit_posts',
			'file'  => 'languages.php',
		),
		'sparkvn-guide-email'     => array(
			'title' => __( 'Spark Email', 'sparkvn' ),
			'cap'   => 'manage_options',
			'file'  => 'email.php',
		),
	);
}

/**
 * Register admin menu.
 */
function sparkvn_cms_guide_menu(): void {
	add_menu_page(
		__( 'Spark Guide', 'sparkvn' ),
		__( 'Spark Guide', 'sparkvn' ),
		'edit_posts',
		'sparkvn-guide',
		'sparkvn_cms_guide_render_page',
		'dashicons-welcome-learn-more',
		58
	);

	foreach ( sparkvn_cms_guide_chapters() as $slug => $chapter ) {
		if ( 'sparkvn-guide' === $slug ) {
			continue;
		}
		add_submenu_page(
			'sparkvn-guide',
			$chapter['title'],
			$chapter['title'],
			$chapter['cap'],
			$slug,
			'sparkvn_cms_guide_render_page'
		);
	}
}
add_action( 'admin_menu', 'sparkvn_cms_guide_menu' );

/**
 * Rename the auto-cloned first submenu to Overview.
 */
function sparkvn_cms_guide_menu_label(): void {
	global $submenu;
	if ( empty( $submenu['sparkvn-guide'][0][0] ) ) {
		return;
	}
	$submenu['sparkvn-guide'][0][0] = __( 'Overview', 'sparkvn' );
}
add_action( 'admin_menu', 'sparkvn_cms_guide_menu_label', 999 );

/**
 * Enqueue guide assets on guide screens only.
 *
 * @param string $hook Hook suffix.
 */
function sparkvn_cms_guide_assets( string $hook ): void {
	if ( ! isset( $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$page = sanitize_key( (string) wp_unslash( $_GET['page'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! str_starts_with( $page, 'sparkvn-guide' ) ) {
		return;
	}

	$css = get_template_directory() . '/assets/cms-guide/guide.css';
	wp_enqueue_style(
		'sparkvn-cms-guide',
		get_template_directory_uri() . '/assets/cms-guide/guide.css',
		array(),
		file_exists( $css ) ? (string) filemtime( $css ) : '1.0.0'
	);
}
add_action( 'admin_enqueue_scripts', 'sparkvn_cms_guide_assets' );

/**
 * Render current guide page.
 */
function sparkvn_cms_guide_render_page(): void {
	$page = isset( $_GET['page'] ) ? sanitize_key( (string) wp_unslash( $_GET['page'] ) ) : 'sparkvn-guide'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$chapters = sparkvn_cms_guide_chapters();
	if ( ! isset( $chapters[ $page ] ) ) {
		$page = 'sparkvn-guide';
	}
	$chapter = $chapters[ $page ];
	if ( ! current_user_can( $chapter['cap'] ) ) {
		wp_die( esc_html__( 'You do not have permission to view this guide.', 'sparkvn' ) );
	}

	$file = get_template_directory() . '/inc/cms-guide/' . $chapter['file'];
	echo '<div class="wrap spark-guide">';
	echo '<div class="spark-guide__head">';
	echo '<p class="spark-guide__eyebrow">SPARK CMS</p>';
	echo '<h1>' . esc_html( $chapter['title'] ) . '</h1>';
	echo '<p class="spark-guide__vi">Hướng dẫn CMS — English chính, tiếng Việt phụ.</p>';
	echo '</div>';

	sparkvn_cms_guide_nav( $page );

	echo '<div class="spark-guide__body">';
	if ( file_exists( $file ) ) {
		require $file;
	} else {
		echo '<p>' . esc_html__( 'This chapter is not available yet.', 'sparkvn' ) . '</p>';
	}
	echo '</div></div>';
}

/**
 * Chapter sub-navigation.
 *
 * @param string $current Current page slug.
 */
function sparkvn_cms_guide_nav( string $current ): void {
	echo '<nav class="spark-guide__nav" aria-label="' . esc_attr__( 'Guide chapters', 'sparkvn' ) . '"><ul>';
	foreach ( sparkvn_cms_guide_chapters() as $slug => $chapter ) {
		if ( ! current_user_can( $chapter['cap'] ) ) {
			continue;
		}
		$url = admin_url( 'admin.php?page=' . $slug );
		$cls = $slug === $current ? ' is-active' : '';
		printf(
			'<li><a class="spark-guide__nav-link%s" href="%s">%s</a></li>',
			esc_attr( $cls ),
			esc_url( $url ),
			esc_html( $chapter['title'] )
		);
	}
	echo '</ul></nav>';
}

/**
 * Render bilingual step.
 *
 * @param string               $id      Step id (anchor).
 * @param string               $en      English title.
 * @param string               $vi      Vietnamese one-liner.
 * @param string[]             $actions Action bullets (EN; may include HTML).
 * @param string               $result  Expected result EN.
 * @param string               $result_vi Expected result VI.
 * @param string               $shot    Screenshot basename without path (e.g. posts-01-add-new.png).
 * @param array<int,array{n:int,label:string,top:string,left:string}> $hotspots Callout dots.
 */
function sparkvn_cms_guide_step(
	string $id,
	string $en,
	string $vi,
	array $actions,
	string $result,
	string $result_vi,
	string $shot = '',
	array $hotspots = array()
): void {
	echo '<section class="spark-guide__step" id="' . esc_attr( $id ) . '">';
	echo '<header class="spark-guide__step-head">';
	echo '<h2>' . esc_html( $en ) . '</h2>';
	echo '<p class="spark-guide__vi">' . esc_html( $vi ) . '</p>';
	echo '</header>';

	if ( $actions ) {
		echo '<ol class="spark-guide__actions">';
		foreach ( $actions as $action ) {
			echo '<li>' . wp_kses_post( $action ) . '</li>';
		}
		echo '</ol>';
	}

	if ( $shot ) {
		sparkvn_cms_guide_shot( $shot, $hotspots, $en );
	}

	echo '<p class="spark-guide__result"><strong>' . esc_html__( 'Expected result:', 'sparkvn' ) . '</strong> ' . esc_html( $result ) . '</p>';
	echo '<p class="spark-guide__vi">' . esc_html( $result_vi ) . '</p>';
	echo '</section>';
}

/**
 * Clamp a CSS percent string into 3–96.
 *
 * @param string $value e.g. 42.3%.
 * @return string
 */
function sparkvn_cms_guide_clamp_pct( string $value ): string {
	$num = (float) rtrim( $value, '%' );
	if ( $num < 3 ) {
		$num = 3.0;
	}
	if ( $num > 96 ) {
		$num = 96.0;
	}
	return round( $num, 1 ) . '%';
}

/**
 * Load calibrated hotspots from assets/cms-guide/hotspots.json (capture script).
 * Empty array means numbers are baked into the PNG (preferred).
 *
 * @param string $shot Screenshot filename.
 * @return array<int, array{n:int,label:string,top:string,left:string}>
 */
function sparkvn_cms_guide_hotspots_for( string $shot ): array {
	static $map = null;
	if ( null === $map ) {
		$file = get_template_directory() . '/assets/cms-guide/hotspots.json';
		$raw  = ( file_exists( $file ) ) ? file_get_contents( $file ) : false;
		$decoded = ( false !== $raw ) ? json_decode( $raw, true ) : null;
		$map = is_array( $decoded ) ? $decoded : array();
	}
	$entry = $map[ $shot ] ?? array();
	return is_array( $entry ) ? $entry : array();
}

/**
 * Legend labels for baked screenshots (assets/cms-guide/legends.json).
 *
 * @param string $shot Screenshot filename.
 * @return array<int, array{n:int,label:string}>
 */
function sparkvn_cms_guide_legend_for( string $shot ): array {
	static $map = null;
	if ( null === $map ) {
		$file = get_template_directory() . '/assets/cms-guide/legends.json';
		$raw  = ( file_exists( $file ) ) ? file_get_contents( $file ) : false;
		$decoded = ( false !== $raw ) ? json_decode( $raw, true ) : null;
		$map = is_array( $decoded ) ? $decoded : array();
	}
	$entry = $map[ $shot ] ?? array();
	return is_array( $entry ) ? $entry : array();
}

/**
 * Annotated screenshot figure.
 *
 * @param string $shot     Filename under assets/cms-guide/shots/.
 * @param array  $hotspots Hotspots.
 * @param string $alt      Alt text.
 */
function sparkvn_cms_guide_shot( string $shot, array $hotspots, string $alt ): void {
	static $hotspot_map = null;
	if ( null === $hotspot_map ) {
		$file         = get_template_directory() . '/assets/cms-guide/hotspots.json';
		$raw          = file_exists( $file ) ? file_get_contents( $file ) : false;
		$decoded      = ( false !== $raw ) ? json_decode( $raw, true ) : null;
		$hotspot_map  = is_array( $decoded ) ? $decoded : array();
	}

	// If shot is listed in hotspots.json, trust it ( [] = numbers baked into PNG ).
	if ( array_key_exists( $shot, $hotspot_map ) ) {
		$hotspots = is_array( $hotspot_map[ $shot ] ) ? $hotspot_map[ $shot ] : array();
	}

	$legend = sparkvn_cms_guide_legend_for( $shot );
	if ( ! $legend && $hotspots ) {
		$legend = $hotspots;
	}

	$uri  = get_template_directory_uri() . '/assets/cms-guide/shots/' . ltrim( $shot, '/' );
	$path = get_template_directory() . '/assets/cms-guide/shots/' . ltrim( $shot, '/' );
	$ver  = file_exists( $path ) ? (string) filemtime( $path ) : '1';
	echo '<figure class="spark-guide__shot">';
	echo '<div class="spark-guide__shot-frame">';
	if ( file_exists( $path ) ) {
		printf(
			'<img src="%s?v=%s" alt="%s" loading="lazy" width="1280" height="800" />',
			esc_url( $uri ),
			esc_attr( $ver ),
			esc_attr( $alt )
		);
	} else {
		echo '<div class="spark-guide__shot-missing"><p>' . esc_html( sprintf( /* translators: filename */ __( 'Screenshot pending: %s', 'sparkvn' ), $shot ) ) . '</p></div>';
	}
	foreach ( $hotspots as $dot ) {
		$n     = (int) ( $dot['n'] ?? 0 );
		$top   = sparkvn_cms_guide_clamp_pct( (string) ( $dot['top'] ?? '10%' ) );
		$left  = sparkvn_cms_guide_clamp_pct( (string) ( $dot['left'] ?? '10%' ) );
		$label = (string) ( $dot['label'] ?? '' );
		printf(
			'<span class="spark-guide__dot" style="top:%s;left:%s;" title="%s"><span>%d</span></span>',
			esc_attr( $top ),
			esc_attr( $left ),
			esc_attr( $label ),
			$n
		);
	}
	echo '</div>';
	if ( $legend ) {
		echo '<figcaption class="spark-guide__legend"><ol>';
		foreach ( $legend as $dot ) {
			printf( '<li>%s</li>', esc_html( (string) ( $dot['label'] ?? '' ) ) );
		}
		echo '</ol></figcaption>';
	}
	echo '</figure>';
}

/**
 * In-page TOC from anchors.
 *
 * @param array<string,string> $items id => label.
 */
function sparkvn_cms_guide_toc( array $items ): void {
	echo '<nav class="spark-guide__toc" aria-label="' . esc_attr__( 'On this page', 'sparkvn' ) . '">';
	echo '<p class="spark-guide__toc-title">' . esc_html__( 'On this page', 'sparkvn' ) . ' <span class="spark-guide__vi">/ Trong trang này</span></p>';
	echo '<ol>';
	foreach ( $items as $id => $label ) {
		printf( '<li><a href="#%s">%s</a></li>', esc_attr( $id ), esc_html( $label ) );
	}
	echo '</ol></nav>';
}

/**
 * Admin URL button.
 *
 * @param string $path Relative admin path or full admin.php?… .
 * @param string $label Button label.
 */
function sparkvn_cms_guide_open( string $path, string $label ): void {
	$url = str_starts_with( $path, 'http' ) ? $path : admin_url( $path );
	printf(
		'<p class="spark-guide__open"><a class="button button-primary" href="%s" target="_blank" rel="noopener noreferrer">%s</a></p>',
		esc_url( $url ),
		esc_html( $label )
	);
}
