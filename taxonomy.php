<?php
/****************************************
  taxonomy.php
  カスタム投稿にカテゴリーを追加したタクソノミーの一覧ページ
*****************************************/
get_header();

// ① 現在表示しているターム情報を取得
$term = get_queried_object();

// ② ページング
$paged = max(1, (int) get_query_var('paged', 1));

// ③ クエリ設定（カスタム投稿タイプを追加）
$args = [
  'post_type' => ['post', 'genshin_updated', 'genshin_updated_jp', 'artifacts', 'genshin_build'],
  'tax_query' => [
    [
      'taxonomy' => $term->taxonomy,
      'field'    => 'slug',
      'terms'    => $term->slug,
    ],
  ],
  'posts_per_page'      => 10,
  'paged'               => $paged,
  'ignore_sticky_posts' => true,
];

// ④ クエリ実行
$custom_query = new WP_Query($args);
?>
<br>

<div class="wrapper-lb1">
  <div id="nn_lb1">
    <!--google ads--><ins class="adsbygoogle" style="display:block; text-align:center;"
         data-ad-layout="in-article" data-ad-format="fluid"
         data-ad-client="ca-pub-9458790149381361" data-ad-slot="8249786808"></ins>
    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
    <!--google ads end-->
  </div>
</div>

<div id="main">

  <?php if ($custom_query->have_posts()) : ?>
    <?php while ($custom_query->have_posts()) : $custom_query->the_post(); ?>

      <div id="post-<?php the_ID(); ?>" <?php post_class('custom-post-wrapper'); ?>>
        <div class="content-box">

          <a href="<?php the_permalink(); ?>">
            <h2><?php the_title(); ?></h2>
          </a>

          <p class="post-meta">
            <svg class="icon icon-clock"><use xlink:href="#icon-clock"></use></svg>
            <span class="post-date"><?php the_time(get_option('date_format')); ?></span>

            <svg class="icon icon-price-tags"><use xlink:href="#icon-price-tags"></use></svg>
            <span class="category"><?php echo do_shortcode('[category_taxonomy_links]'); ?></span>

            <span class="sidebar-comment-num">
              <?php comments_popup_link('<i class="far fa-comments"></i> : 0', '<i class="far fa-comments"></i> : 1', '<i class="far fa-comments"></i> : %'); ?>
            </span>
          </p>

          <div class="thumb-excerpt-wrapper">
            <div class="blog-thumbnail-box">
              <?php
              // NEWマーク
              $days  = 14;
              $now   = (int) date_i18n('U');
              $entry = (int) get_the_time('U');
              if ( ($now - $entry) / 86400 < $days ) {
                echo '<div class="box"><div class="ribbon ribbon-top-left"><span>New</span></div></div>';
              }

              // 動画 or サムネ
              $type     = get_post_meta(get_the_ID(), 'page_featured_type', true);
              $video_id = get_post_meta(get_the_ID(), 'page_video_id', true);

              if ($type === 'youtube' && $video_id) {
                echo '<lite-youtube videoid="' . esc_attr($video_id) . '" style="max-width:100%;height:auto;" aria-label="Play YouTube video" tabindex="0"></lite-youtube>';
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

            <div class="excerpt-box">
              <p><?php echo dess_get_excerpt(260); ?></p>
              <div class="more-link-wrapper">
                <a href="<?php the_permalink(); ?>" title="Explore More" class="more-link">Explore More &raquo;</a>
              </div>
            </div>
          </div><!-- /.thumb-excerpt-wrapper -->

        </div><!-- /.content-box -->
      </div><!-- /.custom-post-wrapper -->

    <?php endwhile; ?>

    <!-- ✅ページャー：共通関数に統一（WP_Query を渡す） -->
    <?php
      if (function_exists('gw_render_pager')) {
        // taxonomyは view を使ってないなら list 固定でOK
        gw_render_pager($custom_query, 'list');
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
