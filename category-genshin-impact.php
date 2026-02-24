<?php

/**
 * category-genshin-impact.php（共通広告テンプレ対応版）
 *
 * - view=list/grid 切替（?view=list / ?view=grid）
 * - 検索中は広告OFF（?s=...）
 * - #main は必ず出す（AJAX差し替え用）
 * - 広告は共通テンプレ templates/adcense/infeed-main-dual に統一（4件ごと）
 * - ページャー：gw_render_pager()（メインクエリ）
 *
 * 重要：
 * - JSは #main の class を切替えるだけ
 * - 広告DOM（list/grid両方）は PHPで最初から出す（infeed-main-dual）
 */

get_header();

/** view パラメータ（grid/list のみ） */
$view_param = function_exists('gw_get_view_param')
  ? gw_get_view_param()
  : ((isset($_GET['view']) && $_GET['view'] === 'grid') ? 'grid' : 'list');

$view_class = ($view_param === 'grid') ? 'gallery-view' : 'list-view';

/** 検索中は広告OFF */
$kw = get_search_query();
$show_ads = (trim((string) $kw) === '');
?>

<div id="main" class="<?php echo esc_attr($view_class); ?>" data-gw-module="live-search">

  <!-- 表示切替UI -->
  <div class="view-toggle-bar">
    <span class="view-toggle-control">
      <input id="view-list" class="view-toggle-radio" type="radio" name="view" value="list" <?php checked($view_param, 'list'); ?>>
      <label for="view-list" class="view-toggle-label">List</label>

      <input id="view-grid" class="view-toggle-radio" type="radio" name="view" value="grid" <?php checked($view_param, 'grid'); ?>>
      <label for="view-grid" class="view-toggle-label">Gallery</label>
    </span>
  </div>

  <!-- 上部広告（検索中はOFF） -->
  <?php if ($show_ads) : ?>
    <div class="wrapper-lb1">
      <div id="nn_lb1">
        <ins class="adsbygoogle"
          style="display:inline-block;width:1105px;height:90px"
          data-ad-client="ca-pub-9458790149381361"
          data-ad-slot="8136475858"></ins>
        <script>
          (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
      </div>
    </div>
  <?php endif; ?>

  <?php
  $post_counter = 0;

  if (have_posts()) :
    while (have_posts()) :
      the_post();
      $post_counter++;
  ?>

      <div id="post-<?php the_ID(); ?>" <?php post_class('custom-post-wrapper'); ?>>
        <div class="content-box">

          <a href="<?php the_permalink(); ?>">
            <h2><?php the_title(); ?></h2>
          </a>

          <p class="post-meta">
            <svg class="icon icon-clock">
              <use xlink:href="#icon-clock"></use>
            </svg>
            <span class="post-date"><?php the_time(get_option('date_format')); ?></span>

            <svg class="icon icon-price-tags">
              <use xlink:href="#icon-price-tags"></use>
            </svg>
            <span class="category"><?php echo do_shortcode('[category_taxonomy_links]'); ?></span>

            <span class="sidebar-comment-num">
              <?php comments_popup_link(
                '<i class="far fa-comments"></i> : 0',
                '<i class="far fa-comments"></i> : 1',
                '<i class="far fa-comments"></i> : %'
              ); ?>
            </span>
          </p>

          <div class="thumb-excerpt-wrapper">
            <div class="blog-thumbnail-box">
              <a href="<?php the_permalink(); ?>">
                <?php
                // NEW（14日以内）
                $days  = 14;
                $now   = (int) date_i18n('U');
                $entry = (int) get_the_time('U');

                if ((($now - $entry) / 86400) < $days) {
                  echo '<div class="box"><div class="ribbon ribbon-top-left"><span>New</span></div></div>';
                }

                // サムネ
                if (has_post_thumbnail()) {
                  $img = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), [600, 600]);
                  $url = $img ? $img[0] : (get_template_directory_uri() . '/images/noimage.gif');
                } else {
                  $url = get_template_directory_uri() . '/images/noimage.gif';
                }

                echo '<div class="blog-post-image" style="background-image:url(' . esc_url($url) . ')"></div>';
                ?>
                <div class="image-title-overlay">
                  <h3 class="title-text"><?php the_title(); ?></h3>
                </div>
              </a>
            </div>

            <div class="excerpt-box">
              <p><?php echo function_exists('dess_get_excerpt') ? dess_get_excerpt(260) : wp_trim_words(get_the_excerpt(), 50); ?></p>
              <div class="more-link-wrapper">
                <a href="<?php the_permalink(); ?>" class="more-link" title="Explore More">Explore More &raquo;</a>
              </div>
            </div>
          </div>

        </div>
      </div>

      <?php
      // ✅ 共通広告テンプレ（4件ごと）
      if ($show_ads && (($post_counter % 4) === 0)) {
        get_template_part('templates/adcense/infeed-main-dual', null, [
          'after' => (int) $post_counter,
        ]);
      }
      ?>

  <?php
    endwhile;
  else :
    echo '<p>No posts found</p>';
  endif;

  // ✅ページャー（メインクエリ）
  if (function_exists('gw_render_pager')) {
    gw_render_pager(null, $view_param);
  } else {
    echo '<div class="blog-pagination">';
    echo paginate_links([
      'current'   => max(1, (int) get_query_var('paged', 1)),
      'total'     => max(1, (int) $GLOBALS['wp_query']->max_num_pages),
      'prev_text' => '&#8592;',
      'next_text' => '&#8594;',
    ]);
    echo '</div>';
  }
  ?>

</div><!-- /#main -->

<div id="single"><?php get_sidebar(); ?></div>

<?php get_footer('home1'); ?>