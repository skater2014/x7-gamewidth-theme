<?php
get_header('');
?>

<?php
// ページング
$paged = max(1, (int) get_query_var('paged', 1));

// 親カテゴリ 'artifacts' とその子カテゴリ
$parent_cat = get_category_by_slug('artifacts');

$cat_ids = [];
if ($parent_cat && !is_wp_error($parent_cat)) {
  $cat_ids[] = (int) $parent_cat->term_id;
  $child_cats = get_term_children($parent_cat->term_id, 'category');
  if (!is_wp_error($child_cats) && is_array($child_cats)) {
    $cat_ids = array_merge($cat_ids, array_map('intval', $child_cats));
  }
}

// WP_Query
$artifacts_query = new WP_Query([
  'category__in'         => $cat_ids,
  'paged'                => $paged,
  'posts_per_page'       => 10,
  'ignore_sticky_posts'  => true,
]);

$post_counter = 0;
?>

<div id="main">

  <div class="wrapper-lb1">
    <div id="nn_lb1" data-google-query-id="pub-9458790149381361"><ins class="adsbygoogle"
           style="display:inline-block;width:1105px;height:90px"
           data-ad-client="ca-pub-9458790149381361"
           data-ad-slot="8136475858"></ins>
      <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
      <br>
    </div>
  </div>

  <?php if ($artifacts_query->have_posts()) : ?>
    <?php while ($artifacts_query->have_posts()) : $artifacts_query->the_post(); ?>

      <div id="post-<?php the_ID(); ?>" <?php post_class('custom-post-wrapper'); ?>>
        <div class="content-box">

          <a href="<?php the_permalink(); ?>">
            <h1><?php the_title(); ?></h1>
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
              <a href="<?php the_permalink(); ?>">
                <?php
                  // NEW
                  $days  = 14;
                  $now   = (int) date_i18n('U');
                  $entry = (int) get_the_time('U');
                  if ( ($now - $entry) / 86400 < $days ) {
                    echo '<div class="box"><div class="ribbon ribbon-top-left"><span>New</span></div></div>';
                  }

                  if (has_post_thumbnail()) {
                    $img = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), [600, 600]);
                    $url = $img ? $img[0] : '';
                    echo '<div class="blog-post-image" style="background-image:url('.esc_url($url).')"></div>';
                  } else {
                    $noimage = get_template_directory_uri() . '/images/noimage.gif';
                    echo '<div class="blog-post-image" style="background-image:url('.esc_url($noimage).')"></div>';
                  }
                ?>
                <div class="image-title-overlay">
                  <h3 class="title-text"><?php the_title(); ?></h3>
                </div>
              </a>
            </div>

            <div class="excerpt-box">
              <p><?php echo dess_get_excerpt(260); ?></p>
              <div class="more-link-wrapper">
                <a href="<?php the_permalink(); ?>" title="Explore More" class="more-link">Explore More &raquo;</a>
              </div>
            </div>
          </div><!-- /.thumb-excerpt-wrapper -->

        </div><!-- /.content-box -->
      </div>

      <?php
        $post_counter++;
        if ($post_counter % 3 === 0) :
      ?>
        <div class="ads-container" style="height:auto;margin-top:0;margin-bottom:50px;"><ins class="adsbygoogle"
               style="display:block"
               data-ad-format="fluid"
               data-ad-layout-key="-fd+4p+bc-bu-gm"
               data-ad-client="ca-pub-9458790149381361"
               data-ad-slot="3704037139"></ins>
          <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>
      <?php endif; ?>

    <?php endwhile; ?>

    <!-- ✅ページャー：共通関数に統一（WP_Query を渡す） -->
    <?php
      if (function_exists('gw_render_pager')) {
        gw_render_pager($artifacts_query, 'list');
      } else {
        echo '<div class="blog-pagination">';
        echo paginate_links([
          'current'   => max(1, (int) get_query_var('paged', 1)),
          'total'     => max(1, (int) $artifacts_query->max_num_pages),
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
