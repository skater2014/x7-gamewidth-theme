<?php
// sidebar.php（プロキシ：入口を unified に固定）
get_template_part(
  'templates/template-sidebar-parts/sidebar',
  'unified',
  function_exists('gw_sidebar_args')
    ? gw_sidebar_args()
    : [
        'cats' => [],
        'post_types' => ['post'],
        'show_materials' => false,
        'allow_movies_fallback' => true,
        'featured_post_id' => 0,
        'tagcloud_mode' => 'category',
        'scope' => ['post_id'=>0, 'tax'=>null],
      ]
);
