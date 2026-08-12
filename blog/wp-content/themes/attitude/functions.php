<?php
/**
 * Attitude defining constants, adding files and WordPress core functionality.
 *
 * Defining some constants, loading all the required files and Adding some core functionality.
 * @uses add_theme_support() To add support for post thumbnails and automatic feed links.
 * @uses register_nav_menu() To add support for navigation menu.
 * @uses set_post_thumbnail_size() To set a custom post thumbnail size.
 *
 * @package Theme Horse
 * @subpackage Attitude
 * @since Attitude 1.0
 */

/**
 * Set the content width based on the theme's design and stylesheet.
 */
if ( ! isset( $content_width ) )
	$content_width = 700;

add_action( 'attitude_init', 'attitude_constants', 10 );
/**
 * This function defines the Attitude theme constants
 *
 * @since 1.0
 */
function attitude_constants() {

	/** Define Directory Location Constants */
	define( 'ATTITUDE_PARENT_DIR', get_template_directory() );
	define( 'ATTITUDE_CHILD_DIR', get_stylesheet_directory() );
	define( 'ATTITUDE_IMAGES_DIR', ATTITUDE_PARENT_DIR . '/images' );
	define( 'ATTITUDE_LIBRARY_DIR', ATTITUDE_PARENT_DIR. '/library' );
	define( 'ATTITUDE_ADMIN_DIR', ATTITUDE_LIBRARY_DIR . '/admin' );
	define( 'ATTITUDE_ADMIN_IMAGES_DIR', ATTITUDE_ADMIN_DIR . '/images' );
	define( 'ATTITUDE_ADMIN_JS_DIR', ATTITUDE_ADMIN_DIR . '/js' );
	define( 'ATTITUDE_ADMIN_CSS_DIR', ATTITUDE_ADMIN_DIR . '/css' );
	define( 'ATTITUDE_JS_DIR', ATTITUDE_LIBRARY_DIR . '/js' );
	define( 'ATTITUDE_CSS_DIR', ATTITUDE_LIBRARY_DIR . '/css' );
	define( 'ATTITUDE_FUNCTIONS_DIR', ATTITUDE_LIBRARY_DIR . '/functions' );
	define( 'ATTITUDE_SHORTCODES_DIR', ATTITUDE_LIBRARY_DIR . '/footer_info' );
	define( 'ATTITUDE_STRUCTURE_DIR', ATTITUDE_LIBRARY_DIR . '/structure' );
	if ( ! defined( 'ATTITUDE_LANGUAGES_DIR' ) ) /** So we can define with a child theme */
		define( 'ATTITUDE_LANGUAGES_DIR', ATTITUDE_LIBRARY_DIR . '/languages' );
	define( 'ATTITUDE_WIDGETS_DIR', ATTITUDE_LIBRARY_DIR . '/widgets' );

	/** Define URL Location Constants */
	define( 'ATTITUDE_PARENT_URL', get_template_directory_uri() );
	define( 'ATTITUDE_CHILD_URL', get_stylesheet_directory_uri() );
	define( 'ATTITUDE_IMAGES_URL', ATTITUDE_PARENT_URL . '/images' );
	define( 'ATTITUDE_LIBRARY_URL', ATTITUDE_PARENT_URL . '/library' );
	define( 'ATTITUDE_ADMIN_URL', ATTITUDE_LIBRARY_URL . '/admin' );
	define( 'ATTITUDE_ADMIN_JS_URL', ATTITUDE_ADMIN_URL . '/js' );
	define( 'ATTITUDE_JS_URL', ATTITUDE_LIBRARY_URL . '/js' );
	define( 'ATTITUDE_CSS_URL', ATTITUDE_LIBRARY_URL . '/css' );
	define( 'ATTITUDE_FUNCTIONS_URL', ATTITUDE_LIBRARY_URL . '/functions' );
	define( 'ATTITUDE_SHORTCODES_URL', ATTITUDE_LIBRARY_URL . '/footer_info' );
	define( 'ATTITUDE_STRUCTURE_URL', ATTITUDE_LIBRARY_URL . '/structure' );
	if ( ! defined( 'ATTITUDE_LANGUAGES_URL' ) ) /** So we can predefine to child theme */
		define( 'ATTITUDE_LANGUAGES_URL', ATTITUDE_LIBRARY_URL . '/languages' );
	define( 'ATTITUDE_WIDGETS_URL', ATTITUDE_LIBRARY_URL . '/widgets' );

}

add_action( 'attitude_init', 'attitude_load_files', 15 );
/**
 * Loading the included files.
 *
 * @since 1.0
 */
function attitude_load_files() {
	/**
	 * attitude_add_files hook
	 *
	 * Adding other addtional files if needed.
	 */
	do_action( 'attitude_add_files' );

	/** Load functions */
	require_once( ATTITUDE_FUNCTIONS_DIR . '/i18n.php' );
	require_once( ATTITUDE_FUNCTIONS_DIR . '/custom-header.php' );
	require_once( ATTITUDE_FUNCTIONS_DIR . '/functions.php' );
	require_once( ATTITUDE_FUNCTIONS_DIR . '/customizer.php' );

	require_once( ATTITUDE_ADMIN_DIR . '/attitude-themeoptions-defaults.php' );
	require_once( ATTITUDE_ADMIN_DIR . '/attitude-metaboxes.php' );
	require_once( ATTITUDE_ADMIN_DIR . '/attitude-show-post-id.php' );

	/** Load Shortcodes */
	require_once( ATTITUDE_SHORTCODES_DIR . '/attitude-footer_info.php' );

	/** Load Structure */
	require_once( ATTITUDE_STRUCTURE_DIR . '/header-extensions.php' );
	require_once( ATTITUDE_STRUCTURE_DIR . '/searchform-extensions.php' );
	require_once( ATTITUDE_STRUCTURE_DIR . '/sidebar-extensions.php' );
	require_once( ATTITUDE_STRUCTURE_DIR . '/footer-extensions.php' );
	require_once( ATTITUDE_STRUCTURE_DIR . '/content-extensions.php' );

	/** Load Widgets and Widgetized Area */
	require_once( ATTITUDE_WIDGETS_DIR . '/attitude_widgets.php' );
}

add_action( 'attitude_init', 'attitude_core_functionality', 20 );
/**
 * Adding the core functionality of WordPess.
 *
 * @since 1.0
 */
function attitude_core_functionality() {
	/**
	 * attitude_add_functionality hook
	 *
	 * Adding other addtional functionality if needed.
	 */
	do_action( 'attitude_add_functionality' );

	// Add default posts and comments RSS feed links to head
	add_theme_support( 'automatic-feed-links' );

	/*
	* Let WordPress manage the document title.
	* By adding theme support, we declare that this theme does not use a
	* hard-coded <title> tag in the document head, and expect WordPress to
	* provide it for us.
	*/
	add_theme_support( 'title-tag' );


	// This theme uses Featured Images (also known as post thumbnails) for per-post/per-page.
	add_theme_support( 'post-thumbnails' );

	// Remove WordPress version from header for security concern
	remove_action( 'wp_head', 'wp_generator' );

	// This theme uses wp_nav_menu() in header menu location.
	register_nav_menu( 'primary', __( 'Primary Menu', 'attitude' ) );

	// Add Attitude custom image sizes
	add_image_size( 'featured', 670, 300, true );
	add_image_size( 'featured-medium', 230, 230, true );
	add_image_size( 'slider-narrow', 1038, 460, true ); 		// used on Featured Slider on Homepage Header for narrow layout
	add_image_size( 'slider-wide', 1400, 460, true ); 			// used on Featured Slider on Homepage Header for wide layout
	add_image_size( 'gallery', 474, 342, true ); 				// used to show gallery all images
	add_image_size( 'icon', 80, 80, true );						//used for icon on business layout

	// Support for WooCommerce Product gallery
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	/**
	 * This theme supports custom background color and image
	 */
	add_theme_support( 'custom-background' );

	// Adding excerpt option box for pages as well
	add_post_type_support( 'page', 'excerpt' );
}

/**
 * attitude_init hook
 *
 * Hooking some functions of functions.php file to this action hook.
 */
do_action( 'attitude_init' );

add_action( 'after_setup_theme', 'attitude_woocommerce_support' );
function attitude_woocommerce_support() {
    add_theme_support( 'woocommerce' );
}
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);

remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);


add_action('woocommerce_before_main_content', 'attitude_wrapper_start', 10);
add_action('woocommerce_after_main_content', 'attitude_wrapper_end', 10);
function attitude_wrapper_start() { echo '<div id="primary"> <div id="content">'; }

function attitude_wrapper_end() { echo '</div></div>'; }

//更新非表示関係：管理者以外
//http://chikuzo.hatenablog.com/entry/2015/04/24/100000
function gw_admin_update() {
	if (! current_user_can('administrator')) {
		remove_filter('update_footer', 'core_update_footer');//管理画面のバージョンを非表示
		add_filter('pre_site_transient_update_core', '__return_null');//WP本体の更新通知を非表示
		add_filter( 'pre_site_transient_update_themes', '__return_null');//テーマの更新通知を非表示
	}
}
add_action('admin_init', 'gw_admin_update');

// 上部管理バーのメニュー非表示
function my_admin_head(){
	if (!current_user_can('level_10')) { //level10以下のユーザーの場合メニューをunset
		echo '<style type="text/css">#contextual-help-link-wrap{display:none;}</style>';
		echo '<style type="text/css">#screen-options-link-wrap{display:none;}</style>';
	}
}
add_action('admin_head', 'my_admin_head');
function remove_admin_bar_menu( $wp_admin_bar ) {
	if (!current_user_can('level_10')) { //level10以下のユーザーの場合メニューをremove
		$wp_admin_bar->remove_menu('wp-logo'); // WordPressロゴ
		$wp_admin_bar->remove_menu('comments'); // コメント
		$wp_admin_bar->remove_menu('new-content'); // 新規
	}
}
add_action( 'admin_bar_menu', 'remove_admin_bar_menu', 201 );

// ダッシュボードウィジェット非表示
function example_remove_dashboard_widgets() {
	if (!current_user_can('level_10')) { //level10以下のユーザーの場合ウィジェットをunset
		global $wp_meta_boxes;
		unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_right_now']); // 現在の状況
		unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_recent_comments']); // 最近のコメント
		unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_incoming_links']); // 被リンク
		unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_plugins']); // プラグイン
		unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_quick_press']); // クイック投稿
		unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_recent_drafts']); // 最近の下書き
		unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_primary']); // WordPressブログ
		unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_secondary']); // WordPressフォーラム
	}
}
add_action('wp_dashboard_setup', 'example_remove_dashboard_widgets');

// サイドバー非表示
function remove_menus () {
	if (!current_user_can('level_10')) { //level10以下のユーザーの場合メニューをunset
		global $menu;
		remove_menu_page('index.php'); // ダッシュボード
		remove_menu_page('link-manager.php'); // リンク
		remove_menu_page('edit.php?post_type=page'); // 固定ページ
		remove_menu_page('edit-comments.php'); // コメント
		remove_menu_page('themes.php'); // 外観
		remove_menu_page('plugins.php'); // プラグイン
		remove_menu_page('profile.php'); // ユーザー
		remove_menu_page('tools.php'); // ツール
		remove_menu_page('options-general.php'); // 設定
	}
}
add_action('admin_menu', 'remove_menus');


// サイドバーのプラグイン更新数を非表示
add_action('admin_menu', 'remove_counts');
function remove_counts(){
	global $menu,$submenu;
	$menu[65][0] = 'プラグイン';
	$submenu['index.php'][10][0] = 'Updates';
}

// フッターの文言を変更
function custom_footer_admin () {
	return '';
}
add_filter('admin_footer_text', 'custom_footer_admin');
function custom_footer_update () {
	return '© charme wax. all rights reserved.';
}
add_filter('update_footer', 'custom_footer_update', 11);

// 管理画面個別のカスタマイズ
// よく使うものと新規カテゴリーを追加の非表示
function hide_category_tabs_adder() {
	if (!current_user_can('level_10')) { //level10以下のユーザーの場合メニューをremove
		global $pagenow;
		global $post_type;
		if (is_admin() && ($pagenow=='post-new.php' || $pagenow=='post.php')){
			echo '<style type="text/css">
			#category-tabs, #category-adder {display:none;}
			#category-tabs, #category-adder {display:none;}
			.categorydiv .tabs-panel {padding: 0 !important; background: none; border: none !important;}
			</style>';
		}
	}
}
add_action( 'admin_head', 'hide_category_tabs_adder' );

// 画像のキャプション非表示
define('captions_off', true);

//xmlrpc_enabledフィルタ
//http://blog.makotokw.com/2014/05/16/disable-wordpress-xml-rpc-again/
add_filter('xmlrpc_enabled', '__return_false');

//RSSに署名を追加
//https://nendeb.com/224
function gw_embed_rssfooter($content) {
	if( is_feed() ) {
		$postlink = '<a href="'.get_permalink().'">'.get_the_title()."</a>";
		$bloglink = '<a href="'.get_bloginfo('url').'">'.get_bloginfo('name').'</a>';
		$blogdesclink = '<a href="'.get_bloginfo('url').'">'.get_bloginfo('name').' - '.get_bloginfo('description').'</a>';
		//追加する署名とリンクを生成
		$rssfootcontent = $postlink . ' is a post from: ' . $bloglink;
		//記事の最後に追加
		$content .= "<p>" . $rssfootcontent . "</p>\n";
	}
	return $content;
}
add_filter( 'the_content', 'gw_embed_rssfooter' );
add_filter( 'the_excerpt_rss', 'gw_embed_rssfooter' );

?>