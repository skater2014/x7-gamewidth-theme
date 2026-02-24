<?php
get_header();

/**
 * search.php
 * - #main を必ず出す（AJAX差し替え前提）
 * - view=list/grid 切替
 * - 検索結果ループ内に共通広告テンプレを挿入（4件ごと）
 * - list/grid の広告DOMは infeed-main-dual 側で両方出す前提
 */

// ============================================================
// View mode (class + param)
// ============================================================
$view_param = function_exists('gw_get_view_param')
  ? gw_get_view_param()
  : ((isset($_GET['view']) && $_GET['view'] === 'grid') ? 'grid' : 'list');

$view_class = ($view_param === 'grid') ? 'gallery-view' : 'list-view';

// ============================================================
// Pagination
// ============================================================
$paged = max(1, (int) get_query_var('paged', 1));

// ============================================================
// Selector
//  - form: post_type = any | post | genshin_updated
//  - internal: post-genshin / post-tekken は「post + category絞り」用
// ============================================================
$raw_sel = isset($_GET['post_type']) ? sanitize_text_field(wp_unslash($_GET['post_type'])) : 'any';

$whitelist = ['any', 'post', 'genshin_updated', 'post-genshin', 'post-tekken'];
$selected  = in_array($raw_sel, $whitelist, true) ? $raw_sel : 'any';

// ============================================================
// Build query
// ============================================================
$post_type = 'post';
$tax_query = [];

switch ($selected) {
  case 'post':
    $post_type = 'post';
    break;

  case 'post-tekken':
    $post_type = 'post';
    $tax_query[] = [
      'taxonomy' => 'category',
      'field'    => 'slug',
      'terms'    => ['tekken7'],
      'operator' => 'IN',
    ];
    break;

  case 'post-genshin':
    $post_type = 'post';
    $tax_query[] = [
      'taxonomy' => 'category',
      'field'    => 'slug',
      'terms'    => ['genshin-impact'],
      'operator' => 'IN',
    ];
    break;

  case 'genshin_updated':
    $post_type = 'genshin_updated';
    break;

  case 'any':
  default:
    $post_type = ['post', 'genshin_updated'];
    break;
}

$args = [
  'post_type'           => $post_type,
  'posts_per_page'      => 10,
  'paged'               => $paged,
  's'                   => get_search_query(),
  'ignore_sticky_posts' => true,
];

if (!empty($tax_query)) {
  $args['tax_query'] = $tax_query;
}

$search_query = new WP_Query($args);
?>

<div id="main" class="<?php echo esc_attr($view_class); ?>" data-gw-module="live-search">

  <div class="view-toggle-bar">
    <span class="view-toggle-control">
      <input id="view-list" class="view-toggle-radio" type="radio" name="view" value="list" <?php checked($view_param, 'list'); ?>>
      <label for="view-list" class="view-toggle-label">List</label>

      <input id="view-grid" class="view-toggle-radio" type="radio" name="view" value="grid" <?php checked($view_param, 'grid'); ?>>
      <label for="view-grid" class="view-toggle-label">Gallery</label>
    </span>
  </div>

  <?php if ($search_query->have_posts()) : ?>

    <?php $post_counter = 0; ?>

    <?php while ($search_query->have_posts()) : $search_query->the_post();
      $post_counter++; ?>

      <div
        id="post-<?php the_ID(); ?>"
        <?php post_class('custom-post-wrapper gw-live-card'); ?>
        data-title="<?php echo esc_attr(get_the_title()); ?>"
        data-orig-index="<?php echo esc_attr((int) $search_query->current_post); ?>">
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

            <?php if (get_post_type() === 'post') : ?>
              <svg class="icon icon-price-tags">
                <use xlink:href="#icon-price-tags"></use>
              </svg>
              <span class="category"><?php echo do_shortcode('[category_taxonomy_links]'); ?></span>
            <?php else : ?>
              <?php
              $pto = get_post_type_object(get_post_type());
              $ptype_label = ($pto && isset($pto->labels->singular_name)) ? $pto->labels->singular_name : '';
              ?>
              <span class="category"><?php echo esc_html($ptype_label); ?></span>
            <?php endif; ?>

            <span class="sidebar-comment-num">
              <?php comments_popup_link(
                '<i class="far fa-comments"></i> : 0',
                '<i class="far fa-comments"></i> : 1',
                '<i class="far fa-comments"></i> : %'
              ); ?>
            </span>
          </p>

          <!-- サムネ & 抜粋 -->
          <div class="thumb-excerpt-wrapper">
            <div class="blog-thumbnail-box">
              <?php
              // NEW（14日以内）
              $days  = 14;
              $now   = (int) date_i18n('U');
              $entry = (int) get_the_time('U');
              if ((($now - $entry) / 86400) < $days) {
                echo '<div class="box"><div class="ribbon ribbon-top-left"><span>New</span></div></div>';
              }

              // 動画 or サムネ
              $type     = get_post_meta(get_the_ID(), 'page_featured_type', true);
              $video_id = trim((string) get_post_meta(get_the_ID(), 'page_video_id', true));
              $is_video = in_array($type, ['youtube', 'vimeo'], true) && $video_id !== '';

              if ($is_video) {
                echo '<div class="thumb-media is-video">';
                if ($type === 'youtube') {
                  echo '<lite-youtube videoid="' . esc_attr($video_id) . '" playlabel="' . esc_attr(get_the_title()) . '" style="aspect-ratio:16/9;display:block;width:100%;height:auto;"></lite-youtube>';
                } else {
                  echo '<lite-vimeo videoid="' . esc_attr($video_id) . '" style="aspect-ratio:16/9;display:block;width:100%;height:auto;"></lite-vimeo>';
                }
                echo '</div>';
              } else {
                $perma = get_permalink();
                echo '<a href="' . esc_url($perma) . '" class="thumb-media is-thumb">';

                if (has_post_thumbnail()) {
                  $img = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), [600, 600]);
                  $url = $img ? $img[0] : (get_template_directory_uri() . '/images/noimage.gif');
                } else {
                  $url = get_template_directory_uri() . '/images/noimage.gif';
                }

                echo '<div class="blog-post-image" style="background-image:url(' . esc_url($url) . ')"></div>';
                echo '<div class="image-title-overlay"><h3 class="title-text">' . esc_html(get_the_title()) . '</h3></div>';
                echo '</a>';
              }
              ?>
            </div>

            <div class="excerpt-box">
              <p>
                <?php
                if (function_exists('dess_get_excerpt')) {
                  echo dess_get_excerpt(260);
                } else {
                  echo wp_trim_words(get_the_excerpt(), 50);
                }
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
      // 共通 infeed 広告（4件ごと）
      // infeed-main-dual 側で list/grid の両DOMを出す前提
      if (($post_counter % 4) === 0) {
        get_template_part('templates/adcense/infeed-main-dual', null, [
          'after' => (int) $post_counter,
        ]);
      }
      ?>

    <?php endwhile; ?>

    <!-- Pagination -->
    <?php
    if (function_exists('gw_render_pager')) {
      gw_render_pager($search_query, $view_param);
    } else {
      echo '<div class="blog-pagination">';
      echo paginate_links([
        'current'   => max(1, (int) get_query_var('paged', 1)),
        'total'     => max(1, (int) $search_query->max_num_pages),
        'prev_text' => '&#8592;',
        'next_text' => '&#8594;',
      ]);
      echo '</div>';
    }
    ?>

  <?php else : ?>

    <div class="no-results">
      <h2>No results</h2>
      <p>検索結果が見つかりませんでした。</p>
    </div>

  <?php endif; ?>

  <?php wp_reset_postdata(); ?>

</div><!-- /#main -->

<div id="single">
  <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>