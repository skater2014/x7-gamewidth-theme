<?php
/*
Template Name: Genshin Impact Tierlist (Final)
*/
get_header();

// ------------------------------
// 1) データ取得
// ------------------------------
$characters = get_genshin_characters();
$tiers = ['S','A','B','C','D'];

// ティア有りは byTier、無しは pool へ
$byTier = ['S'=>[], 'A'=>[], 'B'=>[], 'C'=>[], 'D'=>[]];
$pool   = [];

foreach ($characters as $key => $info) {
  $t = strtoupper(trim($info['tier'] ?? ''));
  if (isset($byTier[$t]) && $t !== '') {
    $byTier[$t][$key] = $info;
  } else {
    $pool[$key] = $info;
  }
}

// ------------------------------
// 2) カード出力ヘルパ
// ------------------------------
if (!function_exists('gwc_tier_card')) {
  function gwc_tier_card($key, $info){
    $elementFilter = strtolower($info['element'] ?? '');
    $rarityFilter  = strtolower(substr($info['rarity'] ?? '', -1)); // rarity-5 -> 5
    $weaponFilter  = strtolower($info['weapon'] ?? '');
    $tokens        = trim($elementFilter.' '.$rarityFilter.' '.$weaponFilter);

    $link        = esc_url($info['link'] ?? '#');
    $icon        = esc_url($info['icon'] ?? '');
    $elemIcon    = esc_url($info['element_icon'] ?? '');
    $rarityClass = esc_attr($info['rarity'] ?? '');
    $name        = esc_html($info['name'] ?? $key);
    $alt         = esc_attr($info['alt'] ?? ($info['name'] ?? $key));
    $initialTier = strtoupper(trim($info['tier'] ?? ''));

    // post id
    $cid    = isset($info['id']) ? intval($info['id']) : url_to_postid($info['link'] ?? '');
    $postId = ($cid && get_post_status($cid)) ? $cid : '';

    // DOM用ユニークID（安全化）
    $cardId = 'char-'.preg_replace('/[^a-z0-9_-]/i','-', strtolower($key));

    ?>
    <div id="<?php echo $cardId; ?>"
         class="bennchi-character-portrait tierlist-portrait"
         data-filter="<?php echo esc_attr($tokens); ?>"
         data-name="<?php echo esc_attr($name); ?>"
         data-post-id="<?php echo esc_attr($postId); ?>"
         data-tier="<?php echo esc_attr($initialTier); ?>"
         draggable="true">
      <a href="<?php echo $link; ?>">
        <img class="character-icon <?php echo $rarityClass; ?>"
             src="<?php echo $icon; ?>" width="70" height="70"
             alt="<?php echo $alt; ?>" loading="lazy" decoding="async">
        <img class="character-type"
             src="<?php echo $elemIcon; ?>" width="24" height="24"
             alt="<?php echo esc_attr(ucfirst($elementFilter)); ?>">
        <div class="character-name"><?php echo $name; ?></div>
        <?php
        // NEWバッジ（実ページのみチェック）
        if ($postId && function_exists('gwc_get_meta')) {
          $badge_text = gwc_get_meta($postId, '_gwc_badge_text', '');
          if ($badge_text && strcasecmp(trim($badge_text), 'new') === 0) {
            echo '<div class="new">NEW</div>';
          }
        }
        ?>
      </a>
    </div>
    <?php
  }
}
?>

<div class="tierlist-controls" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
  <div class="content-filters" style="flex:1 1 320px;">
    <div class="search ml-auto">
      <div class="search-icon"></div>
      <input class="search-input" type="text" placeholder="Search for a character..." value="" inputmode="latin" autocapitalize="off" autocomplete="off" spellcheck="false">
      <div class="search-close" title="Clear"></div>
    </div>
  </div>
  <div class="button btn full d-lg-none" style="margin-bottom:0">Create Your Own on PC!</div>
  <div class="button btn d-none d-lg-flex" id="clearButton">
    <img src="https://rerollcdn.com/WOW/UI/reset_icon.svg" alt="clear">Clear
  </div>
  <div class="clipboard-container">
    <button class="btn" data-clipboard-text="Your Clipboard Text Here" title="Click to Copy Text" id="shareButton">
      <img src="https://rerollcdn.com/WOW/UI/share_icon.svg" alt="share">Share
    </button>
  </div>
</div>

<?php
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

function gwc_output_filter_items($items){
  foreach($items as $item){
    $img = trailingslashit(get_template_directory_uri()).'images/genshin/'.$item['src'];
    // data-filter を付与（JSは data-* 優先）
    echo '<img class="filters-item" alt="'.esc_attr($item['alt']).'" src="'.esc_url($img).'" data-filter="'.esc_attr($item['filter']).'">';
  }
}
?>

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

<!-- 盤面：S/A/B/C/D -->
<div class="tierlist-dropzone">
  <?php foreach ($tiers as $t): ?>
    <div class="dropzone-row" style="display:flex;align-items:flex-start;gap:12px;margin-bottom:14px;">
      <div class="dropzone-title <?php echo esc_attr($t); ?>" style="min-width:40px;font-weight:700;"><?php echo esc_html($t); ?></div>
      <div class="dropzone-characters d-flex"
           id="tier-<?php echo esc_attr($t); ?>"
           data-tier="<?php echo esc_attr($t); ?>"
           style="display:flex;flex-wrap:wrap;gap:8px;min-height:76px;">
        <?php
        if (!empty($byTier[$t])) {
          foreach ($byTier[$t] as $key => $info) {
            gwc_tier_card($key, $info);
          }
        }
        ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Bench（予備箱） -->
<div class="tierlist-bench-wrap" style="margin-top:20px;">
  <div class="dropzone-title bench" style="font-weight:700;margin-bottom:8px;">Bench</div>
  <div id="tier-bench" class="tierlist-list d-none d-md-flex" data-tier="BENCH"></div>
</div>


<!-- Pool（ティア未設定の全キャラ） -->
<div class="character-pool-wrap" style="margin-top:28px;">
  <h2 class="pool-title" style="margin:0 0 8px;">All Characters</h2>
  <div class="character-list" id="character-pool" style="display:flex;flex-wrap:wrap;gap:8px;">
    <?php
    if (!empty($pool)) {
      foreach ($pool as $key => $info) {
        gwc_tier_card($key, $info);
      }
    }
    ?>
  </div>
</div>

<!-- ============ ドラッグ＆ドロップ（ネイティブ） ============ -->
<script>
(function(){
  // 1) すべてのカードをドラッグ可能化 & クリック誤発火防止
  document.querySelectorAll('.tierlist-portrait').forEach(card => {
    if (!card.id) card.id = 'char-' + Math.random().toString(36).slice(2,9);
    card.setAttribute('draggable', 'true');

    let dragged = false;

    card.addEventListener('dragstart', e => {
      dragged = true;
      e.dataTransfer.setData('text/plain', card.id);
      e.dataTransfer.effectAllowed = 'move';
      document.body.classList.add('is-dragging');
    });

    card.addEventListener('dragend', () => {
      document.body.classList.remove('is-dragging');
      setTimeout(()=> dragged = false, 0);
    });

    // ドラッグ直後の誤クリックを防止
    const a = card.querySelector('a');
    if (a) a.addEventListener('click', e => { if (dragged) e.preventDefault(); });
  });

  // 2) 受け皿（S/A/B/C/D、Bench、Pool）
  const boxes = document.querySelectorAll(
    '.dropzone-characters, #tier-bench, #character-pool'
  );

  boxes.forEach(box => {
    box.addEventListener('dragover', e => {
      e.preventDefault();
      e.dataTransfer.dropEffect = 'move';
      box.classList.add('dropping'); // 見た目強調したい場合用（CSS任意）
    });

    box.addEventListener('dragleave', () => {
      box.classList.remove('dropping');
    });

    box.addEventListener('drop', e => {
      e.preventDefault();
      box.classList.remove('dropping');

      const id = e.dataTransfer.getData('text/plain');
      const el = document.getElementById(id);
      if (!el) return;

      // 既存の親から外して新しい箱へ
      box.appendChild(el);

      // data-tier を更新（保存やシェア用に使いたい場合）
      const tier = box.getAttribute('data-tier') || (
        box.id === 'character-pool' ? '' : ''
      );
      el.setAttribute('data-tier', tier);
    });
  });

  // 3) （任意）検索/フィルターを Pool のみ対象にしたい場合は、
  // 既存の GWCFilters.getCards() を差し替えるなどの対処をしてください。
})();
</script>

<?php get_footer('home1'); ?>
