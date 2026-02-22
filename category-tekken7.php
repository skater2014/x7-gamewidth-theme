<?php

/**
 * category-tekken7.php（または該当テンプレ）修正版：全部入り（共通ページャ対応）
 *
 * ✅この版でやっていること
 * 1) #main は必ず出す（AJAXで #main を抜く前提）
 * 2) 親カテゴリ 'tekken7' + 子カテゴリをまとめて WP_Query
 * 3) 3件ごとに fluid広告（slot=3704037139）
 * 4) ページャーは共通関数 gw_render_pager($query, 'list') を使用（壊れない）
 *
 * ✅重要（AdSense）
 * - adsbygoogle.js（外部JS）はテンプレ内で何回も読み込まない
 *   → header.php or wp_head で “1回だけ” 読み込むのが正解
 * - このテンプレ内では <ins> と push だけにしてある
 *
 * ✅前提
 * - functions.php に gw_render_pager() が存在すること
 * - 可能なら functions.php に gw_get_cat_tree_ids_by_slug() も置く（無ければ下でフォールバック）
 */

get_header();

/** view（list/grid） */
$view_param = (isset($_GET['view']) && $_GET['view'] === 'grid') ? 'grid' : 'list';
$view_class = ($view_param === 'grid') ? 'gallery-view' : 'list-view';

/** 検索キーワード（s） */
$kw = get_search_query();
/** 検索中は広告OFF（必要なら） */
$show_ads = (trim((string)$kw) === '');

/** ページング */
$paged = max(1, (int) get_query_var('paged', 1));

/** 親カテゴリslug */
$parent_slug = 'tekken7';

/**
 * 親 + 子カテゴリIDを取得
 * - functions.php に gw_get_cat_tree_ids_by_slug() があればそれを使う
 * - なければこのテンプレ内で最低限の取得をする（フォールバック）
 */
if (function_exists('gw_get_cat_tree_ids_by_slug')) {
  $cat_ids = (array) gw_get_cat_tree_ids_by_slug($parent_slug);
} else {
  $parent_cat = get_category_by_slug($parent_slug);
  $cat_ids = [];
  if ($parent_cat && !is_wp_error($parent_cat)) {
    $cat_ids = [(int) $parent_cat->term_id];
    $child_cats = get_term_children($parent_cat->term_id, 'category');
    if (!is_wp_error($child_cats) && is_array($child_cats)) {
      $cat_ids = array_merge($cat_ids, array_map('intval', $child_cats));
    }
    $cat_ids = array_values(array_unique($cat_ids));
  }
}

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

  <?php
  // ✅カテゴリが見つからない場合
  if (empty($cat_ids)) :
    echo '<p>Category "tekken7" not found.</p>';
  else :

    // ✅WP_Query 実行
    $tekken7_query = new WP_Query([
      'category__in'         => $cat_ids,
      'paged'                => $paged,
      'posts_per_page'       => 10,
      'ignore_sticky_posts'  => true,
      // 'orderby'            => 'date',
      // 'order'              => 'DESC',
    ]);

    $post_counter = 0;

    if ($tekken7_query->have_posts()) :
      while ($tekken7_query->have_posts()) :
        $tekken7_query->the_post();
        $post_counter++;
  ?>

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
                <?php comments_popup_link(
                  '<i class="far fa-comments"></i> : 0',
                  '<i class="far fa-comments"></i> : 1',
                  '<i class="far fa-comments"></i> : %'
                ); ?>
              </span>
            </p>

            <!-- サムネイルと抜粋 -->
            <div class="thumb-excerpt-wrapper">

              <!-- サムネイル -->
              <div class="blog-thumbnail-box">
                <a href="<?php the_permalink(); ?>">
                  <?php
                  $days  = 14;
                  $now   = (int) date_i18n('U');
                  $entry = (int) get_the_time('U');
                  $term  = ($now - $entry) / 86400;

                  if ($days > $term) {
                    echo '<div class="box"><div class="ribbon ribbon-top-left"><span>New</span></div></div>';
                  }

                  if (has_post_thumbnail()) :
                    $blog_thumbnail = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), [600, 600]);
                    $url = $blog_thumbnail ? $blog_thumbnail[0] : '';
                    echo '<div class="blog-post-image" style="background-image:url(' . esc_url($url) . ')"></div>';
                  else :
                    $noimage = get_template_directory_uri() . '/images/noimage.gif';
                    echo '<div class="blog-post-image" style="background-image:url(' . esc_url($noimage) . ')"></div>';
                  endif;
                  ?>
                  <!-- オーバーレイタイトル -->
                  <div class="image-title-overlay">
                    <h3 class="title-text"><?php the_title(); ?></h3>
                  </div>
                </a>
              </div>

              <!-- 抜粋 -->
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
                  <a href="<?php the_permalink(); ?>" title="Explore More" class="more-link">
                    Explore More &raquo;
                  </a>
                </div>
              </div>

            </div><!-- /.thumb-excerpt-wrapper -->

          </div><!-- /.content-box -->
        </div><!-- /.custom-post-wrapper -->

        <?php
        /**
         * ✅広告挿入（listのみ）
         * - 3件ごとに fluid広告
         * - 外部JS（adsbygoogle.js）はここで読み込まない（headerで1回だけ）
         */
        ?>
        <?php if ($post_counter % 3 === 0) : ?>
          <div class="ads-container gw-only-list" style="margin: 30px 0;" data-gw-ad="list" data-gw-ad-after="<?php echo (int)$post_counter; ?>">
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
        <?php endif; ?>

  <?php
      endwhile;
    else :
      echo '<p>No posts found</p>';
    endif;

    wp_reset_postdata();

    /**
     * ✅ページャー（共通関数）
     * - これで余計なページ番号やURL崩れを防ぐ
     */
    if (function_exists('gw_render_pager')) {
      gw_render_pager($tekken7_query, $view_param);
    } else {
      // 念のためのフォールバック（本当は gw_render_pager を入れるべき）
      echo '<!-- gw_render_pager() not found -->';
    }

  endif;
  ?>

</div><!-- /#main -->

<!-- サイドバー -->
<div id="single">
  <?php get_sidebar(); ?>
</div>

<?php get_footer('home1'); ?>