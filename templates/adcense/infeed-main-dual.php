<?php
/**
 * In-feed ad block for #main (list + grid DOM)
 * JSが #main の list-view / gallery-view を切替し、CSSが見せ分ける
 */

if (!defined('ABSPATH')) exit;

$args = wp_parse_args($args ?? [], [
  'after'      => 0,
  'list_slot'  => '8249786808', // 既存で使っている slot を必要なら変更
  'grid_slot'  => '8249786808', // 同上（共通運用なら同じでOK）
]);

// テーマ側のAdSense共通scriptが読み込まれていないなら、広告DOM自体を出さない
if (
  !wp_script_is('gw-adsbygoogle', 'enqueued') &&
  !wp_script_is('gw-adsbygoogle', 'done')
) {
  return;
}

$after = (int) $args['after'];
$list_slot = preg_replace('/[^0-9]/', '', (string)$args['list_slot']);
$grid_slot = preg_replace('/[^0-9]/', '', (string)$args['grid_slot']);
?>

<!-- list-view用（1カラム） -->
<div class="gw-infeed gw-only-list"
     data-gw-ad="list"
     data-gw-ad-after="<?php echo esc_attr($after); ?>">
  <ins class="adsbygoogle"
       style="display:block;text-align:center;"
       data-ad-layout="in-article"
       data-ad-format="fluid"
       data-ad-client="ca-pub-9458790149381361"
       data-ad-slot="<?php echo esc_attr($list_slot); ?>"></ins>
</div>

<!-- gallery-view用（2カラムの1枠） -->
<div class="custom-post-wrapper gw-ad-card gw-only-grid"
     data-gw-ad="grid"
     data-gw-ad-after="<?php echo esc_attr($after); ?>">
  <div class="thumb-excerpt-wrapper">
    <div class="content-box">
      <div class="gw-ad-square">
        <ins class="adsbygoogle"
             style="display:block"
             data-ad-format="auto"
             data-full-width-responsive="true"
             data-ad-client="ca-pub-9458790149381361"
             data-ad-slot="<?php echo esc_attr($grid_slot); ?>"></ins>
      </div>
    </div>
  </div>
</div>
