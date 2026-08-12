<?php
/**
 * Attitude functions and definitions
 *
 * This file contains all the functions and it's defination that particularly can't be
 * in other files.
 * 
 * @package Theme Horse
 * @subpackage Attitude
 * @since Attitude 1.0
 */

/****************************************************************************************/

add_action( 'wp_enqueue_scripts', 'attitude_scripts_styles_method' );
/**
 * Register jquery scripts
 */
function attitude_scripts_styles_method() {

	global $options, $array_of_default_settings;
	$options = wp_parse_args( get_option( 'attitude_theme_options', array() ), attitude_get_option_defaults());

   /**
	 * Loads our main stylesheet.
	 */
	wp_enqueue_style( 'attitude_style', get_stylesheet_uri() );
	wp_enqueue_style('attitude-font-awesome', get_template_directory_uri().'/font-awesome/css/font-awesome.css');
	// Load the html5 shiv.
	wp_enqueue_script( 'html5', get_template_directory_uri() . '/library/js/html5.min.js', array(), '3.7.3' );
	wp_script_add_data( 'html5', 'conditional', 'lt IE 9' );

	/**
	 * Adds JavaScript to pages with the comment form to support
	 * sites with threaded comments (when in use).
	 */
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) )
		wp_enqueue_script( 'comment-reply' );

	/**
	 * Register JQuery cycle js file for slider.
	 * Register Jquery fancybox js and css file for fancybox effect.
	 */
	wp_register_script( 'jquery_cycle', ATTITUDE_JS_URL . '/jquery.cycle.all.js', array( 'jquery' ), '3.0.3', true );

   wp_register_style( 'google_fonts', '//fonts.googleapis.com/css?family=PT+Sans|Philosopher' );    
	
	/**
	 * Enqueue Slider setup js file.
	 * Enqueue Fancy Box setup js and css file.	 
	 */	
	if( ( is_home() || is_front_page() ) && 0 == $options[ 'disable_slider' ] ) {
		wp_enqueue_script( 'attitude_slider', ATTITUDE_JS_URL . '/attitude-slider-setting.js', array( 'jquery_cycle' ), false, true );
	}
   wp_enqueue_script( 'attitude-scripts', ATTITUDE_JS_URL . '/scripts.js', array( 'jquery' ) );
   wp_enqueue_script( 'backtotop', ATTITUDE_JS_URL. '/backtotop.js', array( 'jquery' ) );

   wp_enqueue_style( 'google_fonts' );
   /****************************************************************************************/

function attitude_add_editor_styles() {
	$font_url = str_replace( ',', '%2C', '//fonts.googleapis.com/css?family=PT+Sans:400,700italic,700,400italic' );
	add_editor_style( $font_url );
}
add_action( 'after_setup_theme', 'attitude_add_editor_styles' );

} 

/****************************************************************************************/

add_filter( 'wp_page_menu', 'attitude_wp_page_menu' );
/**
 * Remove div from wp_page_menu() and replace with ul.
 * @uses wp_page_menu filter
 */
function attitude_wp_page_menu ( $page_markup ) {
	preg_match('/^<div class=\"([a-z0-9-_]+)\">/i', $page_markup, $matches);
	$divclass = $matches[1];
	$replace = array('<div class="'.$divclass.'">', '</div>');
	$new_markup = str_replace($replace, '', $page_markup);
	$new_markup = preg_replace('/^<ul>/i', '<ul class="'.$divclass.'">', $new_markup);
	return $new_markup; 
}

/****************************************************************************************/

if ( ! function_exists( 'attitude_pass_cycle_parameters' ) ) :
/**
 * Function to pass the slider effectr parameters from php file to js file.
 */
function attitude_pass_cycle_parameters() {
    
   global $options, $array_of_default_settings;
	$options = wp_parse_args( get_option( 'attitude_theme_options', array() ), attitude_get_option_defaults());

    $transition_effect = $options[ 'transition_effect' ];
    $transition_delay = $options[ 'transition_delay' ] * 1000;
    $transition_duration = $options[ 'transition_duration' ] * 1000;
    wp_localize_script( 
        'attitude_slider',
        'attitude_slider_value',
        array(
            'transition_effect' => $transition_effect,
            'transition_delay' => $transition_delay,
            'transition_duration' => $transition_duration
        )
    );
    
}
endif;

/****************************************************************************************/

add_filter( 'excerpt_length', 'attitude_excerpt_length' );
/**
 * Sets the post excerpt length to 30 words.
 *
 * function tied to the excerpt_length filter hook.
 *
 * @uses filter excerpt_length
 */
function attitude_excerpt_length( $length ) {
	return 40;
}

add_filter( 'excerpt_more', 'attitude_continue_reading' );
/**
 * Returns a "Continue Reading" link for excerpts
 */
function attitude_continue_reading() {
	return '&hellip; ';
}

/****************************************************************************************/

add_filter( 'body_class', 'attitude_body_class' );
/**
 * Filter the body_class
 *
 * Throwing different body class for the different layouts in the body tag
 */
function attitude_body_class( $classes ) {
	global $post;	
	global $options, $array_of_default_settings;
	$options = wp_parse_args( get_option( 'attitude_theme_options', array() ), attitude_get_option_defaults());

	if( $post ) {
		$layout = get_post_meta( $post->ID,'attitude_sidebarlayout', true ); 
	}
	if( empty( $layout ) || is_archive() || is_search() || is_home() ) {
		$layout = 'default';
	}
	if( 'default' == $layout ) {

		$themeoption_layout = $options[ 'default_layout' ];

		if( 'left-sidebar' == $themeoption_layout ) {
			$classes[] = 'left-sidebar-template';
		}
		elseif( 'right-sidebar' == $themeoption_layout  ) {
			$classes[] = '';
		}
		elseif( 'no-sidebar-full-width' == $themeoption_layout ) {
			$classes[] = 'full-width-template';
		}
		elseif( 'no-sidebar-one-column' == $themeoption_layout ) {
			$classes[] = 'one-column-template';
		}		
		elseif( 'no-sidebar' == $themeoption_layout ) {
			$classes[] = 'no-sidebar-template';
		}
	}
	elseif( 'left-sidebar' == $layout ) {
      $classes[] = 'left-sidebar-template';
   }
   elseif( 'right-sidebar' == $layout ) {
		$classes[] = '';
	}
	elseif( 'no-sidebar-full-width' == $layout ) {
		$classes[] = '';
	}
	elseif( 'no-sidebar-one-column' == $layout ) {
		$classes[] = 'one-column-template';
	}
	elseif( 'no-sidebar' == $layout ) {
		$classes[] = 'no-sidebar-template';
	}

	if( is_page_template( 'page-template-blog-image-medium.php' ) ) {
		$classes[] = 'blog-medium';
	}
	if( 'wide-layout' == $options[ 'site_layout' ] ) {
		$classes[] = 'wide-layout';
	}

	return $classes;
}

/****************************************************************************************/

add_action('wp_head', 'attitude_internal_css');
/**
 * Hooks the Custom Internal CSS to head section
 */
function attitude_internal_css() { 
	$attitude_internal_css = '';

	global $options, $array_of_default_settings;
	$options = wp_parse_args( get_option( 'attitude_theme_options', array() ), attitude_get_option_defaults());

		if( !empty( $options[ 'custom_css' ] ) ) {
			$attitude_internal_css = '<!-- '.get_bloginfo('name').' Custom CSS Styles -->' . "\n";
			$attitude_internal_css .= '<style type="text/css" media="screen">' . "\n";
			$attitude_internal_css .=  $options['custom_css'] . "\n";
			$attitude_internal_css .= '</style>' . "\n";
		}
	echo $attitude_internal_css;
}

/****************************************************************************************/

add_action('wp_head', 'attitude_verification');
/**
 * Header Script Option
 *
 */ 
function attitude_verification() {

	global $options, $array_of_default_settings;
	$options = wp_parse_args( get_option( 'attitude_theme_options', array() ), attitude_get_option_defaults());

		$attitude_verification = '';

		// site stats, analytics header code
		if ( !empty( $options['analytic_header'] ) ) {
		$attitude_verification .=  $options[ 'analytic_header' ] ;
		}
	echo $attitude_verification;
}

/****************************************************************************************/

add_action('wp_footer', 'attitude_footercode');
/**
 * Footer Analytics Code
 */
function attitude_footercode() { 
    
   $attitude_footercode = '';

	global $options, $array_of_default_settings;
	$options = wp_parse_args( get_option( 'attitude_theme_options', array() ), attitude_get_option_defaults());

		// site stats, analytics footer code
		if ( !empty( $options['analytic_footer'] ) ) {  
		$attitude_footercode .=  $options[ 'analytic_footer' ] ;
		}
	echo $attitude_footercode;
}

/****************************************************************************************/

add_action('template_redirect', 'attitude_feed_redirect');
/**
 * Redirect WordPress Feeds To FeedBurner
 */
function attitude_feed_redirect() {
	global $options, $array_of_default_settings;
	$options = wp_parse_args( get_option( 'attitude_theme_options', array() ), attitude_get_option_defaults());

	if ( !empty( $options['feed_url'] ) ) {
		$url = 'Location: '.$options['feed_url'];
		if ( is_feed() && !preg_match('/feedburner|feedvalidator/i', $_SERVER['HTTP_USER_AGENT'])) {
			header($url);
			header('HTTP/1.1 302 Temporary Redirect');
		}
	}
}

/****************************************************************************************/

add_action( 'pre_get_posts','attitude_alter_home' );
/**
 * Alter the query for the main loop in home page
 *
 * @uses pre_get_posts hook
 */
function attitude_alter_home( $query ){
	global $options, $array_of_default_settings;
	$options = wp_parse_args( get_option( 'attitude_theme_options', array() ), attitude_get_option_defaults());
	$cats = $options[ 'front_page_category' ];

	if ( $options[ 'exclude_slider_post'] != 0 && !empty( $options[ 'featured_post_slider' ] ) ) {
		if( $query->is_main_query() && $query->is_home() ) {
			$query->query_vars['post__not_in'] = $options[ 'featured_post_slider' ];
		}
	}

	if ( !in_array( '0', $cats ) ) {
		if( $query->is_main_query() && $query->is_home() ) {
			$query->query_vars['category__in'] = $options[ 'front_page_category' ];
		}
	}
}

/*************************************************************************************/

add_action('wp_head', 'attitude_check_background_color');
/**
 * Checking if background color is empty
 * If the background color is not empty background-image should be set to none 
 * else background color will be not displayed in the site.
 */
function attitude_check_background_color() {

	$background_color = esc_attr(get_background_color());
			if ( $background_color != "" ) {
				$attitude_css  = '<!-- '.get_bloginfo('name').' Custom CSS Styles -->' . "\n";
		      $attitude_css .= '<style type="text/css" media="screen">' . "\n";
				$attitude_css .= 'body { background-image: none; }' . "\n";
				$attitude_css .= '</style>' . "\n";
			}
	if( isset( $attitude_css ) ) {
		echo $attitude_css;
	}
}

/****************************************************************************************/

add_filter('wp_page_menu', 'attitude_wp_page_menu_filter');
/**
 * @uses wp_page_menu filter hook
 */
if ( !function_exists('attitude_wp_page_menu_filter') ) {
	function attitude_wp_page_menu_filter( $text ) {
		$replace = array(
			'current_page_item'     => 'current-menu-item'
	 	);

	  $text = str_replace(array_keys($replace), $replace, $text);
	  return $text;
	}
}

/**************************************************************************************/

add_action( 'admin_print_scripts', 'attitude_media_js' );
/**
 * Register scripts for image upload
 *
 * @uses wp_register_script
 * Hooked to admin_print_scripts action hook
 */
function attitude_media_js() {
    wp_enqueue_script( 'attitude_meta_upload_widget', ATTITUDE_ADMIN_JS_URL . '/add-image-script-widget.js', array( 'jquery','media-upload','thickbox' ) );
    wp_enqueue_media();
}


// 管理画面全体のカスタマイズ


//--------------------------
//基本
//--------------------------
//タイトルタグ、画像設定
function gw_setup_theme() {
	add_theme_support('post-thumbnails');//アイキャッチ有効
}
add_action('after_setup_theme', 'gw_setup_theme');

//レスポンシブイメージの無効化（RSS吐き出しエラー対策）
add_filter( 'wp_calculate_image_srcset', '__return_false' );

//--------------------------
//ブログ
//--------------------------
//RSSにアイキャッチを追加
//http://crearc-design.com/2016/05/08/wordpress-feedly/
function rss_post_thumbnail($content) {
	global $post;
	if(has_post_thumbnail($post->ID)) {
		$content = '<p>' . get_the_post_thumbnail($post->ID,'medium') . '</p>' . $content;
	}
return $content;
}
add_filter('the_excerpt_rss', 'rss_post_thumbnail');
add_filter('the_content_feed', 'rss_post_thumbnail');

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

//--------------------------
//検索
//検索対象はformとWP_Queryで設定
//https://wordpress.org/support/topic/ssshowposts-1
//--------------------------

//検索の全角・半角問題に対応
//http://works.coldsleep.jp/blog/multibyte/
if(isset($_GET['s'])) $_GET['s']=mb_convert_kana($_GET['s'],'s','UTF-8');

//-----------------------------
//管理画面：基本
//-----------------------------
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

// バージョン更新を非表示にする・3系以降
add_filter('pre_site_transient_update_core', '__return_zero');

// APIによるバージョンチェックの通信をさせない
remove_action('wp_version_check', 'wp_version_check');
remove_action('admin_init', '_maybe_update_core');

// フッターの文言を変更
function custom_footer_admin () {
	return '';
}
add_filter('admin_footer_text', 'custom_footer_admin');
function custom_footer_update () {
	return '© WEB-SHOTEN. All rights reserved.';
}
add_filter('update_footer', 'custom_footer_update', 11);


//-----------------------------
//管理画面：投稿
//-----------------------------
// 画像のキャプション非表示
define('captions_off', true);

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

//投稿一覧にアイキャッチを表示
//http://www.webantena.net/wordpress/add-posts-columns-thumbnail/
function add_posts_columns_thumbnail($columns) {
	$columns['thumbnail'] = 'キービジュアル';
	return $columns;
}
function add_posts_columns_thumbnail_row($column_name, $post_id) {
	if ( 'thumbnail' == $column_name ) {
	$thumb = get_the_post_thumbnail($post_id, array(100), 'img-s');
	echo ( $thumb ) ? $thumb : '－';
	}
}
add_filter( 'manage_posts_columns', 'add_posts_columns_thumbnail' );
add_action( 'manage_posts_custom_column', 'add_posts_columns_thumbnail_row', 10, 2 );

//投稿画面のアイキャッチ説明文変更・追加
//http://hirashimatakumi.com/blog/1256.html
function translate_my_stuff($translation, $text, $domain) {
	if ($text == 'Featured Image') {
		return 'キービジュアル';
	}
	if ($text == 'Use as featured image') {
		return 'キービジュアルとして使用';
	}
	return $translation;
}
add_filter('gettext', 'translate_my_stuff', null, 3);

function custom_admin_post_thumbnail_html( $content ) {
	$content = str_replace( __('アイキャッチ画像を削除'), __('キービジュアルを削除'), $content);
	$content = str_replace( __('アイキャッチ画像を設定'), __('キービジュアルを設定'), $content);
	$content .= '<p>記事一覧に表示するキービジュアルを登録してください。</p>';
	return $content;
}
add_filter('admin_post_thumbnail_html', 'custom_admin_post_thumbnail_html');

//-----------------------------
//管理画面：メディア
//-----------------------------
//画像アップロード時の画質を変更
//https://zibunlog.com/wordpress/picture-quality/
add_filter('jpeg_quality', function($arg){return 100;});

//--------------------------
//セキュリティ
//--------------------------

//xmlrpc_enabledフィルタ
//http://blog.makotokw.com/2014/05/16/disable-wordpress-xml-rpc-again/
add_filter('xmlrpc_enabled', '__return_false');

?>