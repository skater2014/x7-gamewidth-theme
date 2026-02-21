<?php

/**
 * Template: Single for Custom Post Type "genshin_build"
 * File: /wp-content/themes/あなたの(子)テーマ/single-genshin_build.php
 */
if (!defined('ABSPATH')) exit;

get_header();

if (have_posts()) :
  while (have_posts()) : the_post();

    // ✅ ここで「プラグインのショートコード」を直接実行して表示する
    if (shortcode_exists('gwc_character_build')) {
      echo do_shortcode('[gwc_character_build id="' . get_the_ID() . '"]');
    } else {
      // 予備：functions.php の gwc_render_build があるならそれでもOK
      if (function_exists('gwc_render_build')) {
        gwc_render_build(get_the_ID());
      } else if (current_user_can('edit_post', get_the_ID())) {
        echo '<div style="padding:12px;border:1px dashed #c00;margin:12px 0;color:#c00;">';
        echo '表示関数が見つかりません（ショートコードも gwc_render_build も無い）';
        echo '</div>';
      }
    }

  endwhile;
endif;

get_footer();
