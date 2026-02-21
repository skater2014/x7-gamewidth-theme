<?php
/**
 * 全記事一覧（トップ/フォールバック用）
 * カスタマイズ版 index.php（AJAX + 共通ページャ対応）
 */

get_header();

/**
 * index.php は view パラメータを使わないなら list 固定でOK
 * （もし ?view=grid を index でも使いたいなら gw_get_view_param() を使う）
 */
$view_param = function_exists('gw_get_view_param') ? gw_get_view_param() : 'list';
$view_class = ($view_param === 'grid') ? 'gallery-view' : 'list-view';

/** 検索中は広告OFFにしたいなら（カテゴリと同じルール） */
$kw = get_search_query();
$show_ads = (trim((string)$kw) === '');
?>

<div id="main" class="<?php echo esc_attr($view_class); ?>" data-gw-module="live-search">

  <!-- 広告ブロック（上部） -->
  <?php if ($show_ads) : ?>
    <div class="wrapper-lb1">
      <div id="nn_lb1" data-google-query-id="pub-9458790149381361">
        <!-- ✅ adsbygoogle.js は header.php で1回だけ読み込み推奨（ここで毎回読み込まない） -->
        <ins class="adsbygoogle"
             style="display:inline-block;width:1105px;height:90px"
             data-ad-client="ca-pub-9458790149381361"
             data-ad-slot="8136475858"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        <br>
      </div>
    </div>
  <?php endif; ?>

  <?php if (have_posts()) : $post_counter = 0; ?>
    <?php while (have_posts()) : the_post(); ?>

      <div id="post-<?php the_ID(); ?>" <?php post_class('custom-post-wrapper'); ?>>
        <div class="content-box">

          <!-- タイトル -->
          <a href="<?php the_permalink(); ?>">
            <h1><?php the_title(); ?></h1>
          </a>

          <!-- 投稿メタ -->
          <p class="post-meta">
            <svg class="icon icon-clock"><use xlink:href="#icon-clock"></use></svg>
            <span class="post-date"><?php the_time(get_option('date_format')); ?></span>

            <svg class="icon icon-price-tags"><use xlink:href="#icon-price-tags"></use></svg>
            <span class="category"><?php echo do_shortcode('[category_taxonomy_links]'); ?></span>

            <span class="sidebar-comment-num">
              <?php comments_popup_link(
                '<i class="far fa-comments"></i> : 0',
                '<i class="far fa-comments"></i> : 1',
                '<i class="far fa-comments"></i> : %'
              ); ?>
            </span>
          </p>

          <!-- サムネイル＋抜粋 -->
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
                    $blog_thumbnail = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), [600,600]);
                    $url = $blog_thumbnail ? $blog_thumbnail[0] : '';
                    echo '<div class="blog-post-image" style="background-image:url(' . esc_url($url) . ')"></div>';
                  else :
                    $noimage = get_template_directory_uri() . '/images/noimage.gif';
                    echo '<div class="blog-post-image" style="background-image:url(' . esc_url($noimage) . ')"></div>';
                  endif;
                ?>
                <div class="image-title-overlay">
                  <h3 class="title-text"><?php the_title(); ?></h3>
                </div>
              </a>
            </div>

            <!-- 抜粋 -->
            <div class="excerpt-box">
              <p><?php echo function_exists('dess_get_excerpt') ? dess_get_excerpt(260) : wp_trim_words(get_the_excerpt(), 50); ?></p>
              <div class="more-link-wrapper">
                <a href="<?php the_permalink(); ?>" class="more-link">続きを読む &raquo;</a>
              </div>
            </div>

          </div><!-- /.thumb-excerpt-wrapper -->

        </div><!-- /.content-box -->
      </div>

      <?php
        $post_counter++;

        // 3件ごと広告（検索中はOFF）
        if ($show_ads && ($post_counter % 3 === 0)) :
      ?>
        <div class="ads-container" style="margin:40px 0;">
          <ins class="adsbygoogle"
               style="display:block"
               data-ad-format="fluid"
               data-ad-layout-key="-fd+4p+bc-bu-gm"
               data-ad-client="ca-pub-9458790149381361"
               data-ad-slot="3704037139"></ins>
          <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>
      <?php endif; ?>

    <?php endwhile; ?>
  <?php else : ?>
    <p>No posts found.</p>
  <?php endif; ?>

  <!-- ✅ページャー：共通関数に統一 -->
<?php
if (function_exists('gw_render_pager')) {
  gw_render_pager(null, $view_param);
}
?>


</div><!-- /#main -->

<!-- サイドバー -->
<div id="single">
  <?php get_sidebar(); ?>
</div>

<?php get_footer('home1'); ?>
