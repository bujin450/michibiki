<?php
/**
 * GeneratePress Child (MICHIBIKI)
 */

if ( ! defined('ABSPATH') ) exit;

/**
 * 1) 子テーマCSS/JS読み込み
 */
add_action('wp_enqueue_scripts', function () {
  // 親テーマのstyleはGeneratePressが読み込む前提。必要ならここで追加も可。

  // 子テーマの追加CSS
  wp_enqueue_style(
    'michibiki-custom',
    get_stylesheet_directory_uri() . '/assets/css/custom.css',
    [],
    '1.0.0'
  );

  wp_enqueue_style(
    'michibiki-override',
    get_stylesheet_directory_uri() . '/assets/css/override.css',
    ['michibiki-custom'], // ← 依存関係
    '1.0.0'
  );
	
  // スクロールでクラス付与するJS
  wp_enqueue_script(
    'michibiki-nav',
    get_stylesheet_directory_uri() . '/assets/js/nav.js',
    [],
    '1.0.0',
    true
  );
}, 20);


/**
 * 2) サブメニュー（DCタブ）用のメニュー枠を追加
 * 管理画面「外観 > メニュー」で作って、この場所に割り当てる
 */
add_action('after_setup_theme', function () {
  register_nav_menus([
    'dc_subnav' => 'DC Sub Navigation (Tabs)',
  ]);
});


/**
 * 3) 「DC配下ページか？」判定
 * 前提：DC親ページを作り、その子ページとして各タブページをぶら下げる
 * 親ページのスラッグは例として "michibiki-dc" を想定（必要なら変更）
 */
function michibiki_is_dc_section(): bool {
  if ( is_admin() ) return false;
  if ( ! is_page() ) return false;

  // ★ここを実際のDC親ページのスラッグに合わせる
  $dc_parent_slug = 'michibiki-dc';

  $dc_parent = get_page_by_path($dc_parent_slug);
  if ( ! $dc_parent ) return false;

  $dc_parent_id = (int) $dc_parent->ID;
  $current_id   = get_queried_object_id();

  if ( $current_id === $dc_parent_id ) return true;

  // 祖先に親が含まれるか
  $ancestors = get_post_ancestors($current_id);
  return in_array($dc_parent_id, $ancestors, true);
}


/**
 * 4) bodyに状態クラス追加（CSS側の出し分け用）
 */
add_filter('body_class', function ($classes) {
  if ( is_front_page() ) {
    $classes[] = 'is-top';
  } else {
    $classes[] = 'is-sub';
  }

  if ( michibiki_is_dc_section() ) {
    $classes[] = 'is-dc';
  }
  return $classes;
});

