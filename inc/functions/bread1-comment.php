<?php
/**
 * Breadcrumb (SAFE VERSION)
 * - 読み込み時に一切出力しない
 * - echo は使わず return のみ
 * - 管理画面 / ajax を壊さない
 */
defined('ABSPATH') || exit;

if (!function_exists('breadcrumb1')) {
  function breadcrumb1(): string {
    global $post;

    // 管理画面 / ホーム / ajax では何もしない
    if (is_admin() || is_home() || wp_doing_ajax()) {
      return '';
    }

    $pos = 1;
    $items = [];

    // Home
    $items[] =
      '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">' .
      '<a href="' . esc_url(home_url('/')) . '" itemprop="item">' .
      '<span itemprop="name">' . esc_html(get_bloginfo('name')) . '</span>' .
      '</a><meta itemprop="position" content="' . $pos++ . '" />' .
      '</li>';

    /* ===== Search ===== */
    if (is_search()) {
      $q = trim(get_search_query());
      $items[] =
        '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">' .
        '<span itemprop="name">' .
        ($q !== '' ? 'Search Result: ' . esc_html($q) : 'Search Result') .
        '</span><meta itemprop="position" content="' . $pos++ . '" />' .
        '</li>';

    /* ===== 404 ===== */
    } elseif (is_404()) {
      $items[] =
        '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">' .
        '<span itemprop="name">404 Not Found</span>' .
        '<meta itemprop="position" content="' . $pos++ . '" />' .
        '</li>';

    /* ===== Category ===== */
    } elseif (is_category()) {
      $cat = get_queried_object();
      if ($cat && !is_wp_error($cat)) {
        $ancestors = array_reverse(get_ancestors($cat->term_id, 'category'));
        foreach ($ancestors as $aid) {
          $a = get_category($aid);
          if ($a) {
            $items[] =
              '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">' .
              '<a href="' . esc_url(get_category_link($a)) . '" itemprop="item">' .
              '<span itemprop="name">' . esc_html($a->name) . '</span>' .
              '</a><meta itemprop="position" content="' . $pos++ . '" />' .
              '</li>';
          }
        }
        $items[] =
          '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">' .
          '<span itemprop="name">' . esc_html(single_cat_title('', false)) . '</span>' .
          '<meta itemprop="position" content="' . $pos++ . '" />' .
          '</li>';
      }

    /* ===== Page ===== */
    } elseif (is_page() && $post) {
      $ancestors = array_reverse(get_post_ancestors($post->ID));
      foreach ($ancestors as $aid) {
        $p = get_post($aid);
        if ($p) {
          $items[] =
            '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">' .
            '<a href="' . esc_url(get_permalink($p)) . '" itemprop="item">' .
            '<span itemprop="name">' . esc_html($p->post_title) . '</span>' .
            '</a><meta itemprop="position" content="' . $pos++ . '" />' .
            '</li>';
        }
      }
      $items[] =
        '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">' .
        '<span itemprop="name">' . esc_html(get_the_title($post)) . '</span>' .
        '<meta itemprop="position" content="' . $pos++ . '" />' .
        '</li>';

    /* ===== Single ===== */
    } elseif (is_single() && $post) {
      $cats = get_the_category($post->ID);
      if (!empty($cats)) {
        $cat = $cats[0];
        $ancestors = array_reverse(get_ancestors($cat->term_id, 'category'));
        foreach ($ancestors as $aid) {
          $a = get_category($aid);
          if ($a) {
            $items[] =
              '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">' .
              '<a href="' . esc_url(get_category_link($a)) . '" itemprop="item">' .
              '<span itemprop="name">' . esc_html($a->name) . '</span>' .
              '</a><meta itemprop="position" content="' . $pos++ . '" />' .
              '</li>';
          }
        }
        $items[] =
          '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">' .
          '<a href="' . esc_url(get_category_link($cat)) . '" itemprop="item">' .
          '<span itemprop="name">' . esc_html($cat->name) . '</span>' .
          '</a><meta itemprop="position" content="' . $pos++ . '" />' .
          '</li>';
      }
      $items[] =
        '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">' .
        '<span itemprop="name">' . esc_html(get_the_title($post)) . '</span>' .
        '<meta itemprop="position" content="' . $pos++ . '" />' .
        '</li>';
    }

    if (!$items) return '';

    return
      '<nav id="breadcrumb" class="clearfix" itemscope itemtype="https://schema.org/BreadcrumbList">' .
      '<ol>' . implode('', $items) . '</ol>' .
      '</nav>';
  }
}
