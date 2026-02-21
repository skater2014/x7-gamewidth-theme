<?php
/* Template Name: Character Build (Default) */
/* Description: 固定ページに保存したメタボックスの内容を自動で出力する */
get_header(); // 以前どおり footer('home1') を使うなら header も合わせて
?>
<main class="content" style="background:#1c1f46;">
  <?php
    // ここだけでOK：メタボックスのデータを読み込んで全部描画
    echo do_shortcode('[gwc_character_build]');
  ?>
</main>
<?php get_footer('home1'); ?>
