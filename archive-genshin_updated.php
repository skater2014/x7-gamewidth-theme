<?php

/****************************************
  archive-genshin_updated.php（AJAX対応 完成版）
 *****************************************/
get_header();

/** view（list/grid） */
$view_param = (isset($_GET['view']) && $_GET['view'] === 'grid') ? 'grid' : 'list';
$view_class = ($view_param === 'grid') ? 'gallery-view' : 'list-view';

/** 検索キーワード（s） */
$kw = get_search_query();

/** 検索中は広告OFF（必要なら） */
$show_ads = (trim((string)$kw) === '');
?>

<!-- 必要ならパンくず -->
<div id="breadcrumbs">
  <?php // breadcrumb2(); 
  ?>
</div>


<!-- ✅重要：data-gw-module を付ける（これが無いとJSのAJAXページャが動かない） -->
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

  <!-- ===== 上部：レスポンシブ ディスプレイ広告（自動サイズ） ===== -->
  <?php if ($show_ads) : ?>
    <div class="gw-adbar" aria-hidden="true">
      <div class="gw-adbar__inner">
        <!-- ✅ adsbygoogle.js は header.php で1回だけ読み込む（ここでは読み込まない） -->
        <ins class="adsbygoogle"
          style="display:block"
          data-ad-client="ca-pub-9458790149381361"
          data-ad-slot="8136475858"
          data-ad-format="auto"
          data-full-width-responsive="true"></ins>
        <script>
          (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
      </div>
    </div>
  <?php endif; ?>
  <!-- /上部広告 -->

  <?php
  global $wp_query; // メインクエリ
  $post_counter = 0;

  if ($wp_query->have_posts()) :
    while ($wp_query->have_posts()) : $wp_query->the_post();
  ?>
      <!-- 記事カード -->
      <div id="post-<?php the_ID(); ?>" <?php post_class('custom-post-wrapper'); ?>>
        <div class="content-box">

          <!-- タイトル -->
          <a href="<?php the_permalink(); ?>">
            <h2><?php the_title(); ?></h2>
          </a>

          <!-- 投稿メタ -->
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
              <?php comments_popup_link('<i class="far fa-comments"></i> : 0', '<i class="far fa-comments"></i> : 1', '<i class="far fa-comments"></i> : %'); ?>
            </span>
          </p>

          <!-- サムネ/動画 + 抜粋 -->
          <div class="thumb-excerpt-wrapper">

            <!-- サムネイル or 動画 -->
            <div class="blog-thumbnail-box">
              <?php
              // NEW リボン（14日以内）
              $days  = 14;
              $now = (int) date_i18n('U');
              $entry = (int) get_the_time('U');
              if (($now - $entry) / 86400 < $days) {
                echo '<div class="box"><div class="ribbon ribbon-top-left"><span>New</span></div></div>';
              }

              // 動画 or 画像
              $type     = get_post_meta(get_the_ID(), 'page_featured_type', true);
              $video_id = get_post_meta(get_the_ID(), 'page_video_id', true);

              if ($type === 'youtube' && $video_id) {
                echo '<lite-youtube videoid="' . esc_attr($video_id) . '" style="width:100%;height:auto;" aria-label="Play YouTube video" tabindex="0"></lite-youtube>';
              } elseif ($type === 'vimeo' && $video_id) {
                echo '<lite-vimeo videoid="' . esc_attr($video_id) . '" aria-label="Play Vimeo video" tabindex="0"><div class="ltv-playbtn"></div></lite-vimeo>';
              } else {
                $thumb_url = get_the_post_thumbnail_url(get_the_ID(), [600, 600]);
                if (!$thumb_url) $thumb_url = get_template_directory_uri() . '/images/noimage.gif';

                echo '<a href="' . esc_url(get_the_permalink()) . '" aria-label="' . esc_attr(get_the_title()) . '">';
                echo '<div class="blog-post-image" style="background-image:url(' . esc_url($thumb_url) . ');"></div>';
                echo '<div class="image-title-overlay"><h3 class="title-text">' . esc_html(get_the_title()) . '</h3></div>';
                echo '</a>';
              }
              ?>
            </div>

            <!-- 抜粋 -->
            <div class="excerpt-box">
              <p><?php echo dess_get_excerpt(260); ?></p>
              <div class="more-link-wrapper">
                <a href="<?php the_permalink(); ?>" title="Explore More" class="more-link">Explore More &raquo;</a>
              </div>
            </div>

          </div><!-- /.thumb-excerpt-wrapper -->
        </div><!-- /.content-box -->
      </div><!-- /.custom-post-wrapper -->

      <?php
      $post_counter++;

      /* ===== 3件ごとに In-feed ネイティブ広告 ===== */
      if ($show_ads && ($post_counter % 3 === 0)) :
      ?>
        <div class="gw-infeed gw-only-list" aria-hidden="true" data-gw-ad="list" data-gw-ad-after="<?php echo (int)$post_counter; ?>">
          <ins class="adsbygoogle"
            style="display:block"
            data-ad-format="fluid"
            data-ad-layout-key="-fd+4p+bc-bu-gm"
            data-ad-client="ca-pub-9458790149381361"
            data-ad-slot="3704037139"></ins>
          <?php if ($view_param === 'list') : ?>
            <script>
              (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
          <?php endif; ?>
        </div>
  <?php
      endif;

    endwhile;
  else :
    echo '<p>No posts found</p>';
  endif;

  wp_reset_postdata();
  ?>

  <!-- ✅ページネーション（共通関数） -->
  <?php gw_render_pager($wp_query, $view_param); ?>

</div><!-- /#main -->

<div id="single">
  <?php get_sidebar(); ?>
</div>

<?php get_footer('home1'); ?>