<?php 

add_action( 'wp_enqueue_scripts', function() {
  wp_enqueue_style( 'reset-style', 'https://unpkg.com/ress@4.0.0/dist/ress.min.css' );
}, 10 );


add_action( 'wp_enqueue_scripts', function() {
  wp_enqueue_style( 'main-style', get_template_directory_uri() . '/assets/css/main.css' );
}, 20 );

function my_enqueue_scripts() {
  wp_enqueue_script(
    'original-js', // ハンドル名（任意・一意）
    get_template_directory_uri() . '/assets/js/main.js', // JSファイルのパス
    array(), // 依存関係（不要なら空配列）
    null,    // バージョン
    true     // true = </body>直前に読み込む
  );
}
add_action('wp_enqueue_scripts', 'my_enqueue_scripts');


// カスタマイズからメニューを削除 https://meshikui.com/2019/02/12/1497/
function my_custom_customizer( $wp_customize ) {
  $wp_customize->remove_section( 'add_menu' ); // メニュー
  // $wp_customize->remove_panel( 'widgets' ); // ウィジェット
  $wp_customize->remove_section( 'colors' ); // 色
  // $wp_customize->remove_section( 'static_front_page' ); // 固定フロントページ
  // $wp_customize->remove_section( 'title_tagline' ); // サイト基本情報
  // $wp_customize->remove_section( 'custom_css' ); // 追加CSS
}
add_action( 'customize_register', 'my_custom_customizer', 20 );

// https://note.com/bamboo0116/n/nc0db6a962de4
add_theme_support( 'post-thumbnails' );


