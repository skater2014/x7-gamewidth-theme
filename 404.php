<?php get_header(); ?>

<div id="main">
  <!-- 広告（任意） -->
  <div class="wrapper-lb1">
    <div id="nn_lb1"><ins class="adsbygoogle"
           style="display:inline-block;width:1105px;height:90px"
           data-ad-client="ca-pub-9458790149381361"
           data-ad-slot="8136475858"></ins>
      <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
      <br>
    </div>
  </div>

  <!-- 404 メッセージ -->
  <div class="error-404 not-found">
    <h1 class="page-title">404 - Page Not Found</h1>
    <p>The page you are looking for does not exist or may have been moved.</p>
  </div>

  <!-- ゲームカテゴリ一覧 -->
  <div class="game-categories">
    <h2>ゲームカテゴリー一覧</h2>
    <?php
      // ゲームカテゴリーをリスト表示
      $args = [
        'taxonomy' => 'category',
        'orderby' => 'name',
        'order' => 'ASC',
      ];
      $categories = get_terms($args);
      if (!empty($categories) && !is_wp_error($categories)) {
        echo '<ul>';
        foreach ($categories as $category) {
          echo '<li><a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a></li>';
        }
        echo '</ul>';
      }
    ?>
  </div>
</div><!-- /#main -->

<!-- サイドバーは表示しない -->
<?php get_footer(); ?>
