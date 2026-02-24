<?php

/****************************************
  taxonomy-new-character.php
  new-character タクソノミー専用（AJAX / view-toggle 対応）
 *****************************************/
get_header();

/** 現在のターム */
$term = get_queried_object();
if (
  !$term ||
  is_wp_error($term) ||
  empty($term->taxonomy) ||
  empty($term->term_id)
) {
  echo '<p>Invalid taxonomy term.</p>';
  get_footer('home1');
  return;
}

/** view（list/grid） */
$view_param = function_exists('gw_get_view_param')
  ? gw_get_view_param()
  : ((isset($_GET['view']) && $_GET['view'] === 'grid') ? 'grid' : 'list');

$view_class = ($view_param === 'grid') ? 'gallery-view' : 'list-view';

/** 検索キーワード（必要なら） */
$kw = get_search_query();

/** 検索中は広告OFF */
$show_ads = (trim((string) $kw) === '');

/** ページング */
$paged = max(1, (int) get_query_var('paged', 1));

/**
 * new-character は genshin_updated 用タクソノミー
 * （将来増やすならここに追加）
 */
$post_types = ['genshin_updated'];

/** ターム一覧クエリ */
$args = [
  'post_type'           => $post_types,
  'tax_query'           => [
    [
      'taxonomy' => $term->taxonomy,
      'field'    => 'term_id',
      'terms'    => [(int) $term->term_id],
    ],
  ],
  'posts_per_page'      => 10,
  'paged'               => $paged,
  'ignore_sticky_posts' => true,
];

$custom_query = new WP_Query($args);
?>

<br>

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
        <!-- adsbygoogle.js は header.php 側で1回だけ読み込む前提 -->
        <ins class="adsbygoogle"
          style="display:block;text-align:center;"
          data-ad-layout="in-article"
          data-ad-format="fluid"
          data-ad-client="ca-pub-9458790149381361"
          data-ad-slot="8249786808"></ins>
        <script>
          (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
      </div>
    </div>
  <?php endif; ?>

  <?php $post_counter = 0; ?>

  <?php if ($custom_query->have_posts()) : ?>
    <?php while ($custom_query->have_posts()) : $custom_query->the_post();
      $post_counter++; ?>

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
              <?php
              // NEWマーク（14日以内）
              $days  = 14;
              $now   = (int) date_i18n('U');
              $entry = (int) get_the_time('U');
              if ((($now - $entry) / 86400) < $days) {
                echo '<div class="box"><div class="ribbon ribbon-top-left"><span>New</span></div></div>';
              }

              // 動画 or サムネ
              $type     = get_post_meta(get_the_ID(), 'page_featured_type', true);
              $video_id = trim((string) get_post_meta(get_the_ID(), 'page_video_id', true));
              $is_video = in_array($type, ['youtube', 'vimeo'], true) && ($video_id !== '');

              if ($is_video) {
                if ($type === 'youtube') {
                  echo '<lite-youtube videoid="' . esc_attr($video_id) . '" style="max-width:100%;height:auto;" aria-label="Play YouTube video" tabindex="0"></lite-youtube>';
                } else {
                  echo '<lite-vimeo videoid="' . esc_attr($video_id) . '" aria-label="Play Vimeo video" tabindex="0"><div class="ltv-playbtn"></div></lite-vimeo>';
                }
              } else {
                $thumb_url = get_the_post_thumbnail_url(get_the_ID(), [600, 600]);
                if (!$thumb_url) {
                  $thumb_url = get_template_directory_uri() . '/images/noimage.gif';
                }

                echo '<a href="' . esc_url(get_the_permalink()) . '" aria-label="' . esc_attr(get_the_title()) . '">';
                echo '<div class="blog-post-image" style="background-image:url(' . esc_url($thumb_url) . ');"></div>';
                echo '<div class="image-title-overlay"><h3 class="title-text">' . esc_html(get_the_title()) . '</h3></div>';
                echo '</a>';
              }
              ?>
            </div>

            <div class="excerpt-box">
              <p>
                <?php
                echo function_exists('dess_get_excerpt')
                  ? dess_get_excerpt(260)
                  : wp_trim_words(get_the_excerpt(), 50);
                ?>
              </p>
              <div class="more-link-wrapper">
                <a href="<?php the_permalink(); ?>" title="Explore More" class="more-link">Explore More &raquo;</a>
              </div>
            </div>
          </div><!-- /.thumb-excerpt-wrapper -->

        </div><!-- /.content-box -->
      </div><!-- /.custom-post-wrapper -->

      <?php
      /**
       * ✅広告挿入（3件ごと）
       * - 並び順を変えないため %3 のまま
       * - 共通テンプレ infeed-main-dual を使う（list/grid 両方DOM）
       */
      if ($show_ads && (($post_counter % 3) === 0)) {
        get_template_part('templates/adcense/infeed-main-dual', null, [
          'after' => (int) $post_counter,
        ]);
      }
      ?>

    <?php endwhile; ?>

    <?php
    if (function_exists('gw_render_pager')) {
      gw_render_pager($custom_query, $view_param);
    } else {
      echo '<div class="blog-pagination">';
      echo paginate_links([
        'current'   => max(1, (int) get_query_var('paged', 1)),
        'total'     => max(1, (int) $custom_query->max_num_pages),
        'prev_text' => '&#8592;',
        'next_text' => '&#8594;',
      ]);
      echo '</div>';
    }
    ?>

  <?php else : ?>
    <p>No posts found</p>
  <?php endif; ?>

  <?php wp_reset_postdata(); ?>

</div><!-- /#main -->

<div id="single">
  <?php get_sidebar(); ?>
</div>

<?php get_footer('home1'); ?>