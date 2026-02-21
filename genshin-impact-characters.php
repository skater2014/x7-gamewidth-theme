<?php
/*
Template Name: Genshin Impact Characters Page (Final)
*/
get_header(); // ヘッダーを読み込み
?>

<!-- 上部操作パネル -->
<div class="tierlist-controls" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
  <!-- 検索ボックス -->
  <div class="content-filters" style="flex:1 1 320px;">
    <div class="search ml-auto">
      <div class="search-icon"></div>
      <input class="search-input" type="text" placeholder="Search for a character..." value="" inputmode="latin" autocapitalize="off" autocomplete="off" spellcheck="false">
      <div class="search-close" title="Clear"></div>
    </div>
  </div>

  <!-- スマホ表示時の案内ボタン -->
  <div class="button btn full d-lg-none" style="margin-bottom:0">Create Your Own on PC!</div>

  <!-- クリアボタン -->
  <div class="button btn d-none d-lg-flex" id="clearButton">
    <img src="https://rerollcdn.com/WOW/UI/reset_icon.svg" alt="clear">Clear
  </div>

  <!-- クリップボード共有ボタン -->
  <div class="clipboard-container">
    <button class="btn" data-clipboard-text="Your Clipboard Text Here" title="Click to Copy Text" id="shareButton">
      <img src="https://rerollcdn.com/WOW/UI/share_icon.svg" alt="share">Share
    </button>
  </div>
</div>

<?php
/* ==============================
 * フィルターカテゴリ定義
 * - レア度 / 元素 / 武器
 * - アイコン画像はテーマ内の /images/genshin/ 配下
 * ============================== */
$filterCategories = [
  'Rarity' => [
    ['alt' => '4', 'src' => 'rarity_4.png', 'filter' => '4'],
    ['alt' => '5', 'src' => 'rarity_5.png', 'filter' => '5'],
  ],
  'Element' => [
    ['alt' => 'Anemo',   'src' => 'element_anemo.png',   'filter' => 'Anemo'],
    ['alt' => 'Cryo',    'src' => 'element_cryo.png',    'filter' => 'Cryo'],
    ['alt' => 'Electro', 'src' => 'element_electro.png', 'filter' => 'Electro'],
    ['alt' => 'Dendro',  'src' => 'element_dendro.png',  'filter' => 'Dendro'],
    ['alt' => 'Geo',     'src' => 'element_geo.png',     'filter' => 'Geo'],
    ['alt' => 'Hydro',   'src' => 'element_hydro.png',   'filter' => 'Hydro'],
    ['alt' => 'Pyro',    'src' => 'element_pyro.png',    'filter' => 'Pyro'],
  ],
  'Weapon' => [
    ['alt' => 'Bow',      'src' => 'weapon_bow.png',      'filter' => 'Bow'],
    ['alt' => 'Catalyst', 'src' => 'weapon_catalyst.png', 'filter' => 'Catalyst'],
    ['alt' => 'Claymore', 'src' => 'weapon_claymore.png', 'filter' => 'Claymore'],
    ['alt' => 'Polearm',  'src' => 'weapon_polearm.png',  'filter' => 'Polearm'],
    ['alt' => 'Sword',    'src' => 'weapon_sword.png',    'filter' => 'Sword'],
  ],
];

/**
 * フィルターアイコンを出力する関数
 * - 各画像に data-filter 属性を付与（JSで利用するため）
 */
function gwc_output_filter_items($items){
  foreach($items as $item){
    $img = trailingslashit(get_template_directory_uri()).'images/genshin/'.$item['src'];
    echo '<img class="filters-item" alt="'.esc_attr($item['alt']).'" src="'.esc_url($img).'" data-filter="'.esc_attr($item['filter']).'">';
  }
}
?>

<!-- フィルター表示エリア -->
<div class="filters">
  <div class="filters-list">
    <?php foreach($filterCategories as $category => $items): ?>
      <div class="category-<?php echo esc_attr(strtolower($category)); ?>">
        <h2><?php echo esc_html($category); ?></h2>
        <?php gwc_output_filter_items($items); ?>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- キャラクター一覧表示エリア -->
<div class="character-list">
<?php
$characters = get_genshin_characters(); // キャラクター配列を取得
if (!empty($characters) && is_array($characters)):
  foreach ($characters as $key => $info):

    // フィルター用トークン生成
    $elementFilter = strtolower($info['element'] ?? '');
    $rarityFilter  = strtolower(substr($info['rarity'] ?? '', -1)); // "rarity-5" → "5"
    $weaponFilter  = strtolower($info['weapon'] ?? '');
    $tokens        = trim($elementFilter.' '.$rarityFilter.' '.$weaponFilter);

    // 表示用データ
    $link        = esc_url($info['link'] ?? '#'); // ← ページ遷移先URLはここ
    $icon        = esc_url($info['icon'] ?? '');  // キャラアイコン画像
    $elemIcon    = esc_url($info['element_icon'] ?? ''); // 元素アイコン画像
    $rarityClass = esc_attr($info['rarity'] ?? '');

    // 名前やalt用テキスト
    $displayName = esc_html($info['name'] ?? $key);
    $dataName    = esc_attr($info['name'] ?? $key);
    $alt         = esc_attr($info['alt'] ?? ($info['name'] ?? $key));

    // 投稿IDを推定（linkから取得 or 直接id）
    $cid = isset($info['id']) ? intval($info['id']) : url_to_postid($info['link'] ?? '');
?>
  <!-- キャラクターの個別カード -->
  <div class="character-portrait"
       data-filter="<?php echo esc_attr($tokens); ?>"
       data-name="<?php echo $dataName; ?>"
       data-post-id="<?php echo $cid ?: ''; ?>">

    <!-- 遷移先リンク（$info['link']） -->
    <a href="<?php echo $link; ?>">
      <!-- キャラアイコン -->
      <img class="character-icon <?php echo $rarityClass; ?>" src="<?php echo $icon; ?>" width="70" height="70" alt="<?php echo $alt; ?>">

      <!-- 元素アイコン -->
      <img class="character-type" src="<?php echo $elemIcon; ?>" width="24" height="24" alt="<?php echo esc_attr(ucfirst($elementFilter)); ?>">

      <!-- 名前表示 -->
      <div class="character-name"><?php echo $displayName; ?></div>

      <?php
      // 投稿メタ _gwc_badge_text が "NEW" の場合、NEWラベルを表示
      $badge_text = ($cid && get_post_status($cid)) ? gwc_get_meta($cid, '_gwc_badge_text', '') : '';
      if ($badge_text && strcasecmp(trim($badge_text), 'new') === 0): ?>
        <div class="new">NEW</div>
      <?php endif; ?>
    </a>
  </div>

<?php endforeach; endif; ?>
</div>

<?php get_footer('home1'); // フッター読み込み ?>
