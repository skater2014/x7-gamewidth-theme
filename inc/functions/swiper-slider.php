<?php
// ================================
// Home cards swiper（カード風）
// - タイトル二重を防ぐ（excerpt側からタイトルを除去）
// - 画像は large を使用（軽量化）
// ================================
?>

<div class="home-view">
  <div class="swiper gw-swiper-cards">
    <div class="swiper-wrapper">
      <?php
      global $slider_posts;
      $slider_posts = [];

      // カテゴリーをページによって変更
      $category_name = '';
      if (is_page('tekken-gallery') || is_page('tekken7-character')) {
        $category_name = 'tekken7';
      } elseif (is_page('genshin-impact-characters')) {
        $category_name = 'genshin-impact';
      }

      $slider = [
        'post_type'      => 'post',
        'category_name'  => $category_name,
        'posts_per_page' => 6,
        'orderby'        => 'rand',
      ];

      $the_query = new WP_Query($slider);

      if ($the_query->have_posts()) :
        while ($the_query->have_posts()) : $the_query->the_post();

          $post_id   = get_the_ID();
          $title_raw = get_the_title($post_id);
          $title_txt = trim(wp_strip_all_tags($title_raw));

          $permalink = get_permalink($post_id);

          // ✅ 画像は large（無ければ空）
          $img_url = get_the_post_thumbnail_url($post_id, 'large');

          // ============================
          // ✅ 抜粋を「安全に」作る
          // - 手動抜粋があればそれを優先
          // - なければ本文から生成
          // - HTML/ショートコード除去
          // - 先頭にタイトルが混ざっていたら削る
          // ============================
          $ex = get_the_excerpt($post_id);
          if (!$ex) {
            $ex = get_the_content(null, false, $post_id);
          }

          $ex = strip_shortcodes($ex);
          $ex = wp_strip_all_tags($ex);
          $ex = trim(preg_replace('/\s+/', ' ', $ex));

          // ✅ タイトルが先頭に来てしまうケースを除去
          if ($title_txt !== '' && stripos($ex, $title_txt) === 0) {
            $ex = trim(mb_substr($ex, mb_strlen($title_txt), null, 'UTF-8'));
          }

          // ✅ 文字数調整（好みで変更OK）
          $ex = mb_strimwidth($ex, 0, 160, '…', 'UTF-8');
      ?>
          <div class="swiper-slide">
            <a class="gw-card" href="<?php echo esc_url($permalink); ?>">

              <div class="gw-card-media">
                <?php if (!empty($img_url)) : ?>
                  <img
                    src="<?php echo esc_url($img_url); ?>"
                    alt="<?php echo esc_attr($title_txt); ?>"
                    loading="lazy"
                    decoding="async"
                  >
                <?php else: ?>
                  <!-- 画像が無い時のプレースホルダ（不要なら削除OK） -->
                  <div class="gw-card-noimg" aria-hidden="true"></div>
                <?php endif; ?>

                <div class="slider_overlay" aria-hidden="true"></div>

                <!-- ✅ テキストを「画像の上」に重ねる（今の要望） -->
                <div class="gw-card-caption">
                  <h3 class="gw-card-title"><?php echo esc_html($title_raw); ?></h3>

                  <?php if ($ex !== ''): ?>
                    <p class="gw-card-excerpt"><?php echo esc_html($ex); ?></p>
                  <?php endif; ?>

                  <span class="gw-card-cta">READ MORE</span>
                </div>
              </div>

            </a>
          </div>
      <?php
          $slider_posts[] = $post_id;
        endwhile;
        wp_reset_postdata();
      endif;
      ?>
    </div>

    <div class="swiper-pagination"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
  </div>
</div>
