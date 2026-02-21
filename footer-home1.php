<?php
echo "\n<!-- GW_FOOTER_ACTIVE / ". date('c') ." -->\n";
?>

<?php
/**
 * footer.php（page-wrapper / page-wrapper-block 両対応版）
 * - 通常ページ： </div> を1回閉じる（.page-wrapper）
 * - blockページ： </div> を2回閉じる（.page-wrapper-block → .page-wrapper）
 *
 * 前提：
 * - blockページ側テンプレでは footer を直書きしない（get_footer() のみ）
 * - blockページ側で get_footer('home1') など “別フッター” を呼ばない
 */

// ✅ page-wrapper-block を使う固定ページ（slug）
$GW_BLOCK_PAGES = [
  'genshin-impact-characters',
  'genshin-impact-weapons',
  'genshin-impact-farming',
  'test99',
  'new-test-tier',
  'genshin-impact-tier-list',
  'genshin-impact-tierlist-page',
  'genshin-impact-tier-list-characters-page',
  'genshin-impact-customize-characters',
];

// ✅ blockページ判定
$is_block_page = is_page($GW_BLOCK_PAGES);

// ----------------------------
// page-wrapper を閉じる制御
// ----------------------------
if ( is_home() ) {

  echo '</div><!-- End: .page-wrapper (Home) -->';

} elseif ( is_archive() || is_tax() || is_post_type_archive() ) {

  if ( is_category('tekken7') ) {
    echo '</div><!-- End: .page-wrapper (tekken7-category) -->';

  } elseif ( is_post_type_archive('genshin_updated_jp') ) {
    echo '</div><!-- End: .page-wrapper (Archive genshin_updated_jp) -->';

  } else {
    echo '</div><!-- End: .page-wrapper (Archive/Taxonomy) -->';
  }

} elseif ( is_single() ) {

  if ( in_category('tekken7') || in_category('genshin-impact')
    || is_singular('genshin_updated') || is_singular('genshin_updated_jp') ) {

    echo '</div><!-- End: .page-wrapper (Single tekken7/genshin/genshin_updated/jp) -->';

  } else {
    echo '</div><!-- End: .page-wrapper (Single other) -->';
  }

} elseif ( is_page() ) {

  // ✅ blockページ： .page-wrapper-block → .page-wrapper の順で閉じる
  if ( $is_block_page ) {
    echo '</div><!-- End: .page-wrapper-block (Block Page) -->';
    echo '</div><!-- End: .page-wrapper (Block Page) -->';
  } else {
    echo '</div><!-- End: .page-wrapper (Page) -->';
  }

} else {

  // ✅ 想定外のテンプレでも、とりあえず1回は閉じる（保険）
  echo '</div><!-- End: .page-wrapper (Fallback) -->';
}
?>

<!-- Start Footer Wrapper -->
<footer id="foot" class="footer-wrapper">
  <div class="section">
    <div class="top-foot">
      <div class="foot-col"><?php dynamic_sidebar('footer-1'); ?></div>
      <div class="foot-col"><?php dynamic_sidebar('footer-2'); ?></div>
      <div class="foot-col"><?php dynamic_sidebar('footer-3'); ?></div>
      <div class="clear"></div>
    </div><!-- /top-foot -->

    <div class="bottom-foot">
      <div class="copyright">
        <p id="copyright">
          &copy; <?php bloginfo('name'); ?> © 2020 All Rights Reserved.
          | <a href="https://gamewidth.net/privacy-policy">privacy policy</a>
        </p>
      </div>

      <div class="foot-socials">
        <ul>
          <?php
          $socials = ['twitter','facebook','google-plus','instagram','pinterest','vimeo','youtube','linkedin'];
          foreach ($socials as $s) {
            $url = dess_setting('dess_' . $s);
            if ($url) {
              $symbolId = 'icon-' . $s;
              echo '<li><a target="_blank" href="' . esc_url($url) . '"><svg class="icon icon-' . esc_attr($s) . '"><use xlink:href="#' . esc_attr($symbolId) . '"></use></svg></a></li>';
            }
          }
          ?>
        </ul>
      </div><!-- /foot-socials -->
    </div><!-- /bottom-foot -->
  </div><!-- /section -->
</footer><!-- /footer-wrapper -->

<?php wp_footer(); ?>

<?php
// ✅ SVG sprite の二重出力防止（別テンプレで include してても壊れない）
if (!defined('GW_SVG_SPRITE_INCLUDED')) {
  define('GW_SVG_SPRITE_INCLUDED', true);
  $sprite = get_template_directory() . '/images/symbol-defs.svg';
  if (file_exists($sprite)) {
    include $sprite;
  }
}
?>

</body>
</html>
