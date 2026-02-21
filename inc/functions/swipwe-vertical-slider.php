<?php
$cfg = get_query_var('gw_breaking');
$post_type = $cfg['post_type'] ?? 'post';
$cat_slug  = $cfg['cat_slug']  ?? '';

echo '<!-- GW BREAKING PART LOADED post_type=' . esc_html($post_type)
  . ' cat=' . esc_html($cat_slug) . ' -->';


$args = [
  'post_type'           => $post_type,
  'posts_per_page'      => 10,
  'orderby'             => 'date',
  'order'               => 'DESC',
  'ignore_sticky_posts' => true,
];

if ($post_type === 'post' && $cat_slug) {
  $args['category_name'] = $cat_slug;
}

$customPosts = get_posts($args);


if ($customPosts) : ?>
  <div class="breaking-news-wrap">
    <div class="breaking-news-title">
      Breaking News
      <svg class="icon icon-newspaper" aria-hidden="true">
        <use xlink:href="#icon-newspaper"></use>
      </svg>
    </div>

    <ul class="gallery-slider" data-gw-breaking-news="1">
      <?php foreach ($customPosts as $post) : setup_postdata($post); ?>
        <li>
          <a href="<?php echo esc_url(get_permalink($post)); ?>">
            <?php echo esc_html(get_the_title($post)); ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif;

wp_reset_postdata();
