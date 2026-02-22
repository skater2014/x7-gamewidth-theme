<?php

/**
 * category-genshin-impact.php（メインクエリ統一 / grid=4&8 / list=3ごと）
 *
 * ✅目的
 * - view=list/grid 切替（?view=list / ?view=grid）
 * - 検索中は広告OFF（?s=...）
 * - #main は必ず出す（AJAX差し替え用）
 * - 広告挿入
 *    - list : 3件ごと（3,6,9...件の直後）
 *    - grid : 4番目/8番目（= 3件表示後 / 7件表示後に広告カードを挿入）
 * - ページャー：gw_render_pager()（メインクエリ）
 *
 * ✅重要（今回の本質）
 * - 初回 view=list のとき、grid用広告をPHPが出力していないと
 *   JSでviewを切替えても grid側の広告は“存在しない”ので表示できない。
 * - なので list用 / grid用の広告ブロックは「両方DOMに出す」＋「CSSで出し分け」する。
 */

get_header();

/** view パラメータ（grid/list のみ） */
$view_param = (isset($_GET['view']) && $_GET['view'] === 'grid') ? 'grid' : 'list';
$view_class = ($view_param === 'grid') ? 'gallery-view' : 'list-view';

/** 検索中は広告OFF */
$kw = get_search_query();
$show_ads = (trim((string)$kw) === '');

/**
 * ✅grid広告を入れる位置（「投稿を何件出した直後に広告を入れるか」）
 * - 3件出した直後に広告 → 4番目が広告カード（post_counter=3）
 * - 7件出した直後に広告 → 8番目が広告カード（post_counter=7）
 */
$grid_ad_after = [3, 7];

/** （任意）grid広告を2枠別ユニットにしたい場合 */
$grid_ad_slots = [
  3 => '7170905742', // 4番目
  7 => '7170905742', // 8番目（確実に埋めたいなら別slot推奨）
];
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

        <!-- ✅初回表示のためのpush（上部はview関係なく見えるのでOK） -->
        <script>
          (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
      </div>
    </div>
  <?php endif; ?>

  <?php
  /**
   * ✅投稿カウンタ（広告カードは数えない）
   */
  $post_counter = 0;

  if (have_posts()) :
    while (have_posts()) :
      the_post();
      $post_counter++;
  ?>

      <!-- 投稿カード -->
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
                  $url = $img ? $img[0] : '';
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
      /**
       * ✅grid広告（4番目/8番目）
       * ✅重要：初回がlistでも “grid広告ブロックはDOMに出す”
       * → CSSで非表示にしておき、view切替で表示された瞬間にJSがpushすれば表示できる
       */
      if ($show_ads && in_array($post_counter, $grid_ad_after, true)) :
        $slot = $grid_ad_slots[$post_counter] ?? '7170905742';
      ?>
        <!-- GW GRID AD: inserted after post_counter=<?php echo (int)$post_counter; ?> -->
        <div class="custom-post-wrapper gw-ad-card gw-only-grid"
          data-gw-ad="grid"
          data-gw-ad-after="<?php echo (int)$post_counter; ?>">
          <div class="content-box">
            <div class="thumb-excerpt-wrapper">

              <div class="gw-ad-square">
                <ins class="adsbygoogle"
                  style="display:block;min-height:300px"
                  data-ad-client="ca-pub-9458790149381361"
                  data-ad-slot="<?php echo esc_attr($slot); ?>"
                  data-ad-format="auto"
                  data-full-width-responsive="true"></ins>

                <?php if ($view_param === 'grid') : ?>
                  <!-- ✅初回がgridのときだけpush（hidden中にpushしない） -->
                  <script>
                    (adsbygoogle = window.adsbygoogle || []).push({});
                  </script>
                <?php endif; ?>
              </div>

              <div class="excerpt-box">
                <p style="margin:0;opacity:.85;">Sponsored</p>
                <div class="more-link-wrapper" style="margin-top:10px;">
                  <span class="more-link" style="cursor:default;opacity:.7;">Advertisement</span>
                </div>
              </div>

            </div>
          </div>
        </div>
      <?php endif; ?>

      <?php
      /**
       * ✅list広告（3件ごと）
       * ✅重要：初回がgridでも “list広告ブロックはDOMに出す”
       */
      if ($show_ads && ($post_counter % 3 === 0)) :
      ?>
        <div class="ads-container gw-only-list"
          style="height:auto;margin:0 0 50px;"
          data-gw-ad="list"
          data-gw-ad-after="<?php echo (int)$post_counter; ?>">
          <ins class="adsbygoogle"
            style="display:block"
            data-ad-format="fluid"
            data-ad-layout-key="-fd+4p+bc-bu-gm"
            data-ad-client="ca-pub-9458790149381361"
            data-ad-slot="3704037139"></ins>

          <?php if ($view_param === 'list') : ?>
            <!-- ✅初回がlistのときだけpush（hidden中にpushしない） -->
            <script>
              (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
          <?php endif; ?>
        </div>
      <?php endif; ?>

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