<?php

/**
 * =========================================================
 * ✅ GWC: genshin_build 統合版（functions.php 用 / 完全版）
 * =========================================================
 * importer プラグインからのメタボックス登録する
 * 描画する。
 * 1) CPT: genshin_build 登録（/my-genshin-builds/）
 * 2) REST API：
 *    - 一覧 GET /wp-json/gwc/v1/characters
 *    - 単体 GET /wp-json/gwc/v1/characters/<id>
 * 3) 管理画面メタボックス：_gwc_* に統一
 * 4) 保存：sanitize + 外部画像ローカル化 + Ascension HTML→配列抽出
 * 5) フロント描画：gwc_render_build()
 * 6) ショートコード：[gwc_character_build id="123"]
 *
 * ✅ この版で直したこと（致命傷の修正）
 * - $post の外に出てた metabox 用の変数計算を「metabox関数内」に移動（スコープ破壊を排除）
 * - Weapons / Artifacts / Teams / Skills 等の metabox & save を “完全実装”
 * - REST API を “実装”
 * - 二重出力の原因になりやすい template 内ボタンを排除
 * =========================================================
 */

if (!defined('ABSPATH')) exit;

if (!defined('GWC_VERSION')) define('GWC_VERSION', '2026-02-04');

/* =========================================================
 * 0) 基本ヘルパ（先に定義して全体で使う）
 * ========================================================= */

/** get_post_meta の薄いラッパ */
if (!function_exists('gwc_get_meta')) {
  function gwc_get_meta($post_id, $key, $default = null)
  {
    $v = get_post_meta($post_id, $key, true);
    return ($v === '' || $v === null) ? $default : $v;
  }
}

/** <img> 出力（lazy/async） */
if (!function_exists('gwc_img')) {
  function gwc_img($url, $class = '', $alt = '')
  {
    if (!$url) return '';
    return '<img src="' . esc_url($url) . '" class="' . esc_attr($class) . '" alt="' . esc_attr($alt) . '" loading="lazy" decoding="async">';
  }
}

/**
 * テーマ内画像URL（子→親の順に存在チェック）
 */
if (!function_exists('gwc_theme_asset_url')) {
  function gwc_theme_asset_url($relative_path)
  {
    $relative_path = ltrim((string)$relative_path, '/');

    // 子テーマ優先
    $child_fs = trailingslashit(get_stylesheet_directory()) . $relative_path;
    if (file_exists($child_fs)) {
      return trailingslashit(get_stylesheet_directory_uri()) . $relative_path;
    }

    // 親テーマへフォールバック
    $parent_fs = trailingslashit(get_template_directory()) . $relative_path;
    if (file_exists($parent_fs)) {
      return trailingslashit(get_template_directory_uri()) . $relative_path;
    }

    // 無ければ子テーマURL（404でも原因追える）
    return trailingslashit(get_stylesheet_directory_uri()) . $relative_path;
  }
}

/** 元素アイコンURL（element_pyro.png など） */
if (!function_exists('gwc_element_icon_url')) {
  function gwc_element_icon_url($element_slug)
  {
    $el = strtolower(trim((string)$element_slug));
    if ($el === '') $el = 'pyro';
    return gwc_theme_asset_url('images/genshin/element_' . $el . '.png');
  }
}

/* =========================================================
 * 1) CPT登録：genshin_build
 * ========================================================= */
if (!function_exists('gwc_register_genshin_build_cpt')) {
  function gwc_register_genshin_build_cpt()
  {
    if (post_type_exists('genshin_build')) return;

    $labels = [
      'name'               => _x('My-Genshin-Builds', 'Post Type General Name', 'text_domain'),
      'singular_name'      => _x('My-Genshin-Build',  'Post Type Singular Name', 'text_domain'),
      'menu_name'          => __('My-Genshin-Builds', 'text_domain'),
      'add_new'            => __('新規追加', 'text_domain'),
      'add_new_item'       => __('新規 Build を追加', 'text_domain'),
      'edit_item'          => __('Build を編集', 'text_domain'),
      'new_item'           => __('新規 Build', 'text_domain'),
      'view_item'          => __('Build を表示', 'text_domain'),
      'search_items'       => __('Build を検索', 'text_domain'),
      'not_found'          => __('見つかりません', 'text_domain'),
      'not_found_in_trash' => __('ゴミ箱にありません', 'text_domain'),
    ];

    $args = [
      'labels'             => $labels,
      'public'             => true,
      'show_ui'            => true,
      'show_in_menu'       => true,
      'show_in_rest'       => true,
      'rest_base'          => 'my-genshin-builds',
      'menu_position'      => 5,
      'menu_icon'          => 'dashicons-admin-customizer',
      'has_archive'        => true,
      'rewrite'            => ['slug' => 'my-genshin-builds', 'with_front' => false],
      'hierarchical'       => false,
      'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields'],
      'capability_type'    => 'post',
      'map_meta_cap'       => true,
      'publicly_queryable' => true,
      'show_in_nav_menus'  => true,
    ];

    register_post_type('genshin_build', $args);
  }
}
add_action('init', 'gwc_register_genshin_build_cpt', 0);

/** リライトルール更新 */
add_action('after_switch_theme', function () {
  gwc_register_genshin_build_cpt();
  flush_rewrite_rules();
});

/** 投稿本文が空ならショートコードだけ差し込む（1回だけ） */
add_action('save_post_genshin_build', function ($post_id, $post) {
  if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) return;
  if (!empty($post->post_content)) return;
  wp_update_post(['ID' => $post_id, 'post_content' => '[gwc_character_build id="' . $post_id . '"]']);
}, 10, 2);

/* =========================================================
 * 2) REST API（一覧 / 単体）
 * ========================================================= */

if (!function_exists('gwc_rest_register')) {
  function gwc_rest_register()
  {

    register_rest_route('gwc/v1', '/characters', [
      'methods'  => 'GET',
      'callback' => 'gwc_rest_characters_list',
      'permission_callback' => '__return_true',
      'args' => [
        'page' => ['default' => 1],
        'per_page' => ['default' => 20],
        'search' => ['default' => ''],
      ],
    ]);

    register_rest_route('gwc/v1', '/characters/(?P<id>\d+)', [
      'methods'  => 'GET',
      'callback' => 'gwc_rest_characters_single',
      'permission_callback' => '__return_true',
    ]);
  }
}
add_action('rest_api_init', 'gwc_rest_register');

if (!function_exists('gwc_rest_build_payload')) {
  function gwc_rest_build_payload($post_id)
  {
    $post = get_post($post_id);
    if (!$post || $post->post_type !== 'genshin_build') return null;

    $payload = [
      'id' => (int)$post_id,
      'slug' => $post->post_name,
      'title' => get_the_title($post_id),
      'link' => get_permalink($post_id),
      'modified' => get_post_modified_time('c', true, $post_id),
      'meta' => [
        '_gwc_char_name'     => (string) gwc_get_meta($post_id, '_gwc_char_name', ''),
        '_gwc_portrait'      => (string) gwc_get_meta($post_id, '_gwc_portrait', ''),
        '_gwc_element_icon'  => (string) gwc_get_meta($post_id, '_gwc_element_icon', ''),
        '_gwc_weapon_icon'   => (string) gwc_get_meta($post_id, '_gwc_weapon_icon', ''),
        '_gwc_weapon_type'   => (string) gwc_get_meta($post_id, '_gwc_weapon_type', ''),
        '_gwc_role'          => (string) gwc_get_meta($post_id, '_gwc_role', ''),
        '_gwc_youtube_id'    => (string) gwc_get_meta($post_id, '_gwc_youtube_id', ''),
        '_gwc_badge_text'    => (string) gwc_get_meta($post_id, '_gwc_badge_text', ''),
        '_gwc_char_rarity'   => (string) gwc_get_meta($post_id, '_gwc_char_rarity', '5'),
        '_gwc_talent_set'    => (string) gwc_get_meta($post_id, '_gwc_talent_set', ''),
        '_gwc_stat_sands'    => (string) gwc_get_meta($post_id, '_gwc_stat_sands', ''),
        '_gwc_stat_goblet'   => (string) gwc_get_meta($post_id, '_gwc_stat_goblet', ''),
        '_gwc_stat_circlet'  => (string) gwc_get_meta($post_id, '_gwc_stat_circlet', ''),
        '_gwc_stat_subs'     => (string) gwc_get_meta($post_id, '_gwc_stat_subs', ''),
        '_gwc_materials'     => gwc_get_meta($post_id, '_gwc_materials', []),
        '_gwc_weapons'       => gwc_get_meta($post_id, '_gwc_weapons', []),
        '_gwc_artifacts'     => gwc_get_meta($post_id, '_gwc_artifacts', []),
        '_gwc_teams'         => gwc_get_meta($post_id, '_gwc_teams', []),
        '_gwc_talents'       => gwc_get_meta($post_id, '_gwc_talents', []),
        '_gwc_passives'      => gwc_get_meta($post_id, '_gwc_passives', []),
        '_gwc_consts'        => gwc_get_meta($post_id, '_gwc_consts', []),
        '_gwc_ascension_items' => gwc_get_meta($post_id, '_gwc_ascension_items', []),
        '_gwc_tier'          => (string) gwc_get_meta($post_id, '_gwc_tier', ''),
        '_gwc_tier_order'    => (string) gwc_get_meta($post_id, '_gwc_tier_order', '0'),
        '_gwc_constellation' => (string) gwc_get_meta($post_id, '_gwc_constellation', 'C0'),
      ],
    ];

    return $payload;
  }
}

if (!function_exists('gwc_rest_characters_list')) {
  function gwc_rest_characters_list(WP_REST_Request $req)
  {
    $page = max(1, (int)$req->get_param('page'));
    $per  = min(100, max(1, (int)$req->get_param('per_page')));
    $search = sanitize_text_field((string)$req->get_param('search'));

    $q = new WP_Query([
      'post_type' => 'genshin_build',
      'post_status' => 'publish',
      'paged' => $page,
      'posts_per_page' => $per,
      's' => $search,
      'orderby' => 'modified',
      'order' => 'DESC',
    ]);

    $items = [];
    foreach ($q->posts as $p) {
      $items[] = gwc_rest_build_payload($p->ID);
    }

    $res = new WP_REST_Response($items, 200);
    $res->header('X-WP-Total', (int)$q->found_posts);
    $res->header('X-WP-TotalPages', (int)$q->max_num_pages);
    return $res;
  }
}

if (!function_exists('gwc_rest_characters_single')) {
  function gwc_rest_characters_single(WP_REST_Request $req)
  {
    $id = (int)$req['id'];
    $payload = gwc_rest_build_payload($id);
    if (!$payload) return new WP_Error('not_found', 'Character not found', ['status' => 404]);
    return $payload;
  }
}

/* =========================================================
 * 3) メタボックスを出す投稿タイプ
 * ========================================================= */
if (!function_exists('gwc_builder_post_types')) {
  function gwc_builder_post_types()
  {
    $default = ['genshin_build', 'page']; // 必要なら page を外せ
    return apply_filters('gwc_builder_post_types', $default);
  }
}

/* =========================================================
 * 4) 管理画面：JS/CSS（リピータ・メディアボタン）
 * ========================================================= */
add_action('admin_enqueue_scripts', function () {

  $screen = function_exists('get_current_screen') ? get_current_screen() : null;
  $ptypes = gwc_builder_post_types();
  if (!$screen || $screen->base !== 'post' || !in_array($screen->post_type, $ptypes, true)) return;

  wp_enqueue_media();
  wp_enqueue_script('jquery');

  // Media + repeater
  wp_add_inline_script(
    'jquery',
    <<<'JS'
jQuery(function($){
  function bindMedia($btn){
    $btn.off('click.gwc').on('click.gwc', function(e){
      e.preventDefault();
      var sel = $(this).data('target');
      if(!sel) return;
      var $target = $(sel);
      var frame = wp.media({ title:'画像を選択', multiple:false });
      frame.on('select', function(){
        var att = frame.state().get('selection').first().toJSON();
        $target.val(att.url).trigger('change');
      });
      frame.open();
    });
  }

  bindMedia($('.gwc-media-btn'));

  $('.gwc-repeater').each(function(){
    var $wrap = $(this);
    var $list = $wrap.find('.gwc-rows');

    function getTemplate(){
      var $sc = $wrap.find('.gwc-template script');
      return $sc.length ? $sc.text() : '';
    }

    $wrap.on('click', '.gwc-add-row', function(e){
      e.preventDefault();
      var idx  = $list.children('.gwc-row').length;
      var html = getTemplate().replace(/__INDEX__/g, idx);
      var $row = $(html);
      $list.append($row);
      bindMedia($row.find('.gwc-media-btn'));
    });

    $wrap.on('click', '.gwc-del-row', function(e){
      e.preventDefault();
      $(this).closest('.gwc-row').remove();
    });
  });
});
JS,
    'after'
  );

  // Ascension b64 sync
  wp_add_inline_script(
    'jquery',
    <<<'JS'
jQuery(function($){
  function ensureHidden(){
    var $f = $('#post');
    var $h = $f.find('input[name="_gwc_asc_b64"]');
    if(!$h.length){
      $h = $('<input type="hidden" name="_gwc_asc_b64">').appendTo($f);
    }
    return $h;
  }
  function syncB64(){
    var v = $('#gwc_asc_raw').val() || '';
    var b = '';
    try { b = window.btoa(unescape(encodeURIComponent(v))); }
    catch(e){ b = window.btoa(v); }
    ensureHidden().val(b);
  }
  $('#gwc_asc_raw').on('blur change', syncB64);
  $('#post').on('submit', syncB64);
});
JS,
    'after'
  );

  // admin CSS
  wp_register_style('gwc-metabox-admin', '', [], GWC_VERSION);
  wp_enqueue_style('gwc-metabox-admin');
  wp_add_inline_style('gwc-metabox-admin', '
.gwc-group{border:1px solid #ccd0d4;padding:12px;margin:12px 0;background:#fff}
.gwc-row{border:1px dashed #e2e4e7;padding:10px;margin:10px 0;background:#fafafa}
.gwc-row .two{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.gwc-row .three{display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px}
.gwc-row .four{display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:8px}
.gwc-repeater .gwc-template{display:none}
.gwc-btn{margin-top:6px}
.gwc-help{color:#555;font-size:12px;margin:6px 0}
  ');
});

/* =========================================================
 * 5) 管理画面：入力UIヘルパ
 * ========================================================= */
if (!function_exists('gwc_input_text')) {
  function gwc_input_text($name, $value, $ph = '', $id = null)
  {
    if (!$id) $id = 'gwc_' . md5($name);
    printf(
      '<input type="text" id="%s" name="%s" value="%s" class="regular-text" placeholder="%s" style="width:100%%;">',
      esc_attr($id),
      esc_attr($name),
      esc_attr($value),
      esc_attr($ph)
    );
  }
}
if (!function_exists('gwc_textarea')) {
  function gwc_textarea($name, $value, $rows = 4, $ph = '', $id = null)
  {
    if (!$id) $id = 'gwc_' . md5($name);
    printf(
      '<textarea id="%s" name="%s" rows="%d" style="width:100%%" placeholder="%s">%s</textarea>',
      esc_attr($id),
      esc_attr($name),
      (int)$rows,
      esc_attr($ph),
      esc_textarea($value)
    );
  }
}
if (!function_exists('gwc_media_row')) {
  function gwc_media_row($label, $name, $value)
  {
    $id = 'gwc_' . md5($name);
    echo '<label><strong>' . esc_html($label) . '</strong></label><div class="gwc-inline">';
    gwc_input_text($name, $value, '画像URL', $id);
    echo ' <button type="button" class="button gwc-media-btn" data-target="#' . esc_attr($id) . '">画像を選ぶ</button></div>';
  }
}
if (!function_exists('gwc_select')) {
  function gwc_select($name, $value, $options, $placeholder = '')
  {
    echo '<select name="' . esc_attr($name) . '" style="width:100%">';
    if ($placeholder !== '') {
      echo '<option value="">' . esc_html($placeholder) . '</option>';
    }
    foreach ($options as $opt) {
      $opt = (string)$opt;
      echo '<option value="' . esc_attr($opt) . '"' . selected((string)$value, $opt, false) . '>' . esc_html($opt) . '</option>';
    }
    echo '</select>';
  }
}

/* =========================================================
 * 6) メタボックス本体
 * ========================================================= */
add_action('add_meta_boxes', function () {
  foreach (gwc_builder_post_types() as $pt) {
    add_meta_box('gwc_builder', 'Genshin Character Build（Metabox）', 'gwc_builder_metabox', $pt, 'normal', 'high');
  }
});

function gwc_builder_metabox($post)
{
  wp_nonce_field('gwc_builder_save', 'gwc_builder_nonce');

  // --- 単体 ---
  $char_name   = gwc_get_meta($post->ID, '_gwc_char_name', '');
  $portrait    = gwc_get_meta($post->ID, '_gwc_portrait', '');
  $element     = gwc_get_meta($post->ID, '_gwc_element_icon', '');
  $weapon_icon = gwc_get_meta($post->ID, '_gwc_weapon_icon', '');
  $weapon_type = gwc_get_meta($post->ID, '_gwc_weapon_type', '');
  $role        = gwc_get_meta($post->ID, '_gwc_role', '');
  $youtube_id  = gwc_get_meta($post->ID, '_gwc_youtube_id', '');

  $badge_text  = gwc_get_meta($post->ID, '_gwc_badge_text', '');
  $char_rarity = gwc_get_meta($post->ID, '_gwc_char_rarity', '5');

  $sands   = gwc_get_meta($post->ID, '_gwc_stat_sands', '');
  $goblet  = gwc_get_meta($post->ID, '_gwc_stat_goblet', '');
  $circlet = gwc_get_meta($post->ID, '_gwc_stat_circlet', '');
  $subs    = gwc_get_meta($post->ID, '_gwc_stat_subs', '');

  $talent_set = gwc_get_meta($post->ID, '_gwc_talent_set', '');

  // --- 配列 ---
  $materials = gwc_get_meta($post->ID, '_gwc_materials', []);
  $weapons   = gwc_get_meta($post->ID, '_gwc_weapons', []);
  $artifacts = gwc_get_meta($post->ID, '_gwc_artifacts', []);
  $teams     = gwc_get_meta($post->ID, '_gwc_teams', []);
  $talents   = gwc_get_meta($post->ID, '_gwc_talents', []);
  $passives  = gwc_get_meta($post->ID, '_gwc_passives', []);
  $consts    = gwc_get_meta($post->ID, '_gwc_consts', []);
  $asc_html  = gwc_get_meta($post->ID, '_gwc_ascension_html', '');

  $talent_set_suggest = function_exists('gwc_guess_talent_set_from_materials')
    ? gwc_guess_talent_set_from_materials($materials)
    : '';

  /* ------------------------------
   * 1) ヘッダー
   * ------------------------------ */
  echo '<div class="gwc-group"><h2>1) ヘッダー</h2>';

  echo '<p><label><strong>Character Name</strong>';
  gwc_input_text('_gwc_char_name', $char_name, 'Genshin Impact Ayaka Build');
  echo '</label></p>';

  echo '<p>';
  gwc_media_row('Portrait Image', '_gwc_portrait', $portrait);
  echo '</p>';

  echo '<div class="two"><div>';
  gwc_media_row('Element Icon', '_gwc_element_icon', $element);
  echo '</div><div>';
  gwc_media_row('Weapon Icon', '_gwc_weapon_icon', $weapon_icon);
  echo '</div></div>';

  echo '<div class="two"><p><label><strong>Weapon Type</strong>';
  gwc_input_text('_gwc_weapon_type', $weapon_type, 'Sword');
  echo '</label></p><p><label><strong>Role</strong>';
  gwc_input_text('_gwc_role', $role, 'Main DPS');
  echo '</label></p></div>';

  echo '<div class="two">';
  echo '<p><label><strong>Character Rarity</strong>';
  echo '<select name="_gwc_char_rarity" style="width:100%">';
  echo '<option value="4"' . selected($char_rarity, '4', false) . '>4</option>';
  echo '<option value="5"' . selected($char_rarity, '5', false) . '>5</option>';
  echo '</select></label></p>';

  echo '<p><label><strong>Talent Book Set（Weekly）</strong>';
  if (function_exists('gwc_weekly_talent_sets')) {
    $sets = gwc_weekly_talent_sets();
    gwc_select('_gwc_talent_set', $talent_set, $sets, '（空でもOK）');
    if ($talent_set_suggest) {
      echo '<div class="gwc-help">候補: <b>' . esc_html($talent_set_suggest) . '</b>（Materials から推定）</div>';
    }
  } else {
    gwc_input_text('_gwc_talent_set', $talent_set, 'Freedom / Gold / ...');
  }
  echo '</label></p>';
  echo '</div>';

  echo '<p><label><strong>Badge Text (optional)</strong>';
  gwc_input_text('_gwc_badge_text', $badge_text, '例: NEW / UPDATE / PICK');
  echo '</label></p>';

  echo '<p><label><strong>YouTube Video ID</strong>';
  gwc_input_text('_gwc_youtube_id', $youtube_id, '例: 7A1lmUjOrZc');
  echo '</label></p>';

  echo '</div>';


  // --- Tierlist ---
  $tier       = gwc_get_meta($post->ID, '_gwc_tier', '');
  $tier_order = gwc_get_meta($post->ID, '_gwc_tier_order', '0');
  $const      = gwc_get_meta($post->ID, '_gwc_constellation', 'C0');

  echo '<div class="gwc-group"><h2>0) Tierlist</h2>';

  echo '<div class="three">';

  echo '<p><label><strong>Tier</strong>';
  gwc_select('_gwc_tier', $tier, ['S', 'A', 'B', 'C', 'D'], 'Unranked（未設定）');
  echo '</label></p>';

  echo '<p><label><strong>Tier Order（同Tier内の並び）</strong>';
  printf('<input type="number" name="_gwc_tier_order" value="%s" style="width:100%%" />', esc_attr($tier_order));
  echo '<div class="gwc-help">小さいほど先頭（例: -5 が最上位）</div>';
  echo '</label></p>';

  echo '<p><label><strong>Constellation</strong>';
  gwc_input_text('_gwc_constellation', $const, 'C0 / C2 / C6');
  echo '</label></p>';

  echo '</div>';
  echo '</div>';


  /* ------------------------------
   * 2) Materials
   * ------------------------------ */
  echo '<div class="gwc-group"><h2>2) Materials</h2>';
  echo '<div class="gwc-repeater" data-name="_gwc_materials"><div class="gwc-rows">';

  if (is_array($materials)) foreach ($materials as $i => $m) {
    $name = $m['name'] ?? '';
    $icon = $m['icon'] ?? '';
    echo '<div class="gwc-row"><div class="two">';
    echo '<p><label><strong>Name</strong><input type="text" name="_gwc_materials[' . $i . '][name]" value="' . esc_attr($name) . '" style="width:100%"></label></p>';
    echo '<p><label><strong>Icon URL</strong><input type="text" name="_gwc_materials[' . $i . '][icon]" value="' . esc_attr($icon) . '" style="width:100%"></label>';
    echo '<button type="button" class="button gwc-media-btn gwc-btn" data-target="[name=\'_gwc_materials[' . $i . '][icon]\']">画像を選ぶ</button></p>';
    echo '</div><p><a href="#" class="button button-link-delete gwc-del-row">削除</a></p></div>';
  }

  echo '</div><div class="gwc-template"><script type="text/html">';
  echo '<div class="gwc-row"><div class="two">';
  echo '<p><label><strong>Name</strong><input type="text" name="_gwc_materials[__INDEX__][name]" style="width:100%"></label></p>';
  echo '<p><label><strong>Icon URL</strong><input type="text" name="_gwc_materials[__INDEX__][icon]" style="width:100%"></label>';
  echo '<button type="button" class="button gwc-media-btn gwc-btn" data-target="[name=\'_gwc_materials[__INDEX__][icon]\']">画像を選ぶ</button></p>';
  echo '</div><p><a href="#" class="button button-link-delete gwc-del-row">削除</a></p></div>';
  echo '</script></div>';

  echo '<p><a href="#" class="button gwc-add-row">+ 行を追加</a></p>';
  echo '</div></div></div>';

  /* ------------------------------
   * 3) Weapons
   * ------------------------------ */
  echo '<div class="gwc-group"><h2>3) Weapons</h2>';
  echo '<div class="gwc-repeater" data-name="_gwc_weapons"><div class="gwc-rows">';

  if (is_array($weapons)) foreach ($weapons as $i => $w) {
    $rank = $w['rank'] ?? '';
    $name = $w['name'] ?? '';
    $rar = $w['rarity'] ?? '5';
    $icon = $w['icon'] ?? '';
    $desc = $w['desc'] ?? '';
    echo '<div class="gwc-row">';
    echo '<div class="three">';
    echo '<p><label><strong>Rank</strong><input type="number" name="_gwc_weapons[' . $i . '][rank]" value="' . esc_attr($rank) . '" style="width:100%"></label></p>';
    echo '<p><label><strong>Rarity</strong><select name="_gwc_weapons[' . $i . '][rarity]" style="width:100%">';
    echo '<option value="3"' . selected((string)$rar, '3', false) . '>3</option>';
    echo '<option value="4"' . selected((string)$rar, '4', false) . '>4</option>';
    echo '<option value="5"' . selected((string)$rar, '5', false) . '>5</option>';
    echo '</select></label></p>';
    echo '<p><label><strong>Name</strong><input type="text" name="_gwc_weapons[' . $i . '][name]" value="' . esc_attr($name) . '" style="width:100%"></label></p>';
    echo '</div>';
    echo '<p><label><strong>Icon URL</strong><input type="text" name="_gwc_weapons[' . $i . '][icon]" value="' . esc_attr($icon) . '" style="width:100%"></label> ';
    echo '<button type="button" class="button gwc-media-btn gwc-btn" data-target="[name=\'_gwc_weapons[' . $i . '][icon]\']">画像を選ぶ</button></p>';
    echo '<p><label><strong>Description（HTML OK）</strong><textarea name="_gwc_weapons[' . $i . '][desc]" rows="3" style="width:100%">' . esc_textarea($desc) . '</textarea></label></p>';
    echo '<p><a href="#" class="button button-link-delete gwc-del-row">削除</a></p>';
    echo '</div>';
  }

  echo '</div><div class="gwc-template"><script type="text/html">';
  echo '<div class="gwc-row">';
  echo '<div class="three">';
  echo '<p><label><strong>Rank</strong><input type="number" name="_gwc_weapons[__INDEX__][rank]" style="width:100%"></label></p>';
  echo '<p><label><strong>Rarity</strong><select name="_gwc_weapons[__INDEX__][rarity]" style="width:100%">';
  echo '<option value="3">3</option><option value="4">4</option><option value="5" selected>5</option>';
  echo '</select></label></p>';
  echo '<p><label><strong>Name</strong><input type="text" name="_gwc_weapons[__INDEX__][name]" style="width:100%"></label></p>';
  echo '</div>';
  echo '<p><label><strong>Icon URL</strong><input type="text" name="_gwc_weapons[__INDEX__][icon]" style="width:100%"></label> ';
  echo '<button type="button" class="button gwc-media-btn gwc-btn" data-target="[name=\'_gwc_weapons[__INDEX__][icon]\']">画像を選ぶ</button></p>';
  echo '<p><label><strong>Description（HTML OK）</strong><textarea name="_gwc_weapons[__INDEX__][desc]" rows="3" style="width:100%"></textarea></label></p>';
  echo '<p><a href="#" class="button button-link-delete gwc-del-row">削除</a></p>';
  echo '</div>';
  echo '</script></div>';

  echo '<p><a href="#" class="button gwc-add-row">+ 行を追加</a></p>';
  echo '</div></div></div>';

  /* ------------------------------
   * 4) Artifacts
   * ------------------------------ */
  echo '<div class="gwc-group"><h2>4) Artifacts</h2>';
  echo '<div class="gwc-repeater" data-name="_gwc_artifacts"><div class="gwc-rows">';

  if (is_array($artifacts)) foreach ($artifacts as $i => $a) {
    $rank = $a['rank'] ?? '';
    $name = $a['name'] ?? '';
    $rar = $a['rarity'] ?? '5';
    $cnt = $a['count'] ?? '4';
    $icon = $a['icon'] ?? '';
    $desc = $a['desc'] ?? '';
    echo '<div class="gwc-row">';
    echo '<div class="four">';
    echo '<p><label><strong>Rank</strong><input type="number" name="_gwc_artifacts[' . $i . '][rank]" value="' . esc_attr($rank) . '" style="width:100%"></label></p>';
    echo '<p><label><strong>Count</strong><input type="number" name="_gwc_artifacts[' . $i . '][count]" value="' . esc_attr($cnt) . '" style="width:100%"></label></p>';
    echo '<p><label><strong>Rarity</strong><select name="_gwc_artifacts[' . $i . '][rarity]" style="width:100%">';
    echo '<option value="4"' . selected((string)$rar, '4', false) . '>4</option>';
    echo '<option value="5"' . selected((string)$rar, '5', false) . '>5</option>';
    echo '</select></label></p>';
    echo '<p><label><strong>Name</strong><input type="text" name="_gwc_artifacts[' . $i . '][name]" value="' . esc_attr($name) . '" style="width:100%"></label></p>';
    echo '</div>';
    echo '<p><label><strong>Icon URL</strong><input type="text" name="_gwc_artifacts[' . $i . '][icon]" value="' . esc_attr($icon) . '" style="width:100%"></label> ';
    echo '<button type="button" class="button gwc-media-btn gwc-btn" data-target="[name=\'_gwc_artifacts[' . $i . '][icon]\']">画像を選ぶ</button></p>';
    echo '<p><label><strong>Description（HTML OK）</strong><textarea name="_gwc_artifacts[' . $i . '][desc]" rows="3" style="width:100%">' . esc_textarea($desc) . '</textarea></label></p>';
    echo '<p><a href="#" class="button button-link-delete gwc-del-row">削除</a></p>';
    echo '</div>';
  }

  echo '</div><div class="gwc-template"><script type="text/html">';
  echo '<div class="gwc-row">';
  echo '<div class="four">';
  echo '<p><label><strong>Rank</strong><input type="number" name="_gwc_artifacts[__INDEX__][rank]" style="width:100%"></label></p>';
  echo '<p><label><strong>Count</strong><input type="number" name="_gwc_artifacts[__INDEX__][count]" value="4" style="width:100%"></label></p>';
  echo '<p><label><strong>Rarity</strong><select name="_gwc_artifacts[__INDEX__][rarity]" style="width:100%"><option value="4">4</option><option value="5" selected>5</option></select></label></p>';
  echo '<p><label><strong>Name</strong><input type="text" name="_gwc_artifacts[__INDEX__][name]" style="width:100%"></label></p>';
  echo '</div>';
  echo '<p><label><strong>Icon URL</strong><input type="text" name="_gwc_artifacts[__INDEX__][icon]" style="width:100%"></label> ';
  echo '<button type="button" class="button gwc-media-btn gwc-btn" data-target="[name=\'_gwc_artifacts[__INDEX__][icon]\']">画像を選ぶ</button></p>';
  echo '<p><label><strong>Description（HTML OK）</strong><textarea name="_gwc_artifacts[__INDEX__][desc]" rows="3" style="width:100%"></textarea></label></p>';
  echo '<p><a href="#" class="button button-link-delete gwc-del-row">削除</a></p>';
  echo '</div>';
  echo '</script></div>';

  echo '<p><a href="#" class="button gwc-add-row">+ 行を追加</a></p>';
  echo '</div></div></div>';

  /* ------------------------------
   * 5) Stats
   * ------------------------------ */
  echo '<div class="gwc-group"><h2>5) Stats</h2>';
  echo '<div class="two">';
  echo '<p><label><strong>Sands</strong>';
  gwc_input_text('_gwc_stat_sands',   $sands,   'ATK% / ER / EM');
  echo '</label></p>';
  echo '<p><label><strong>Goblet</strong>';
  gwc_input_text('_gwc_stat_goblet',  $goblet,  'Element DMG / ATK%');
  echo '</label></p>';
  echo '</div>';
  echo '<div class="two">';
  echo '<p><label><strong>Circlet</strong>';
  gwc_input_text('_gwc_stat_circlet', $circlet, 'CRIT Rate / CRIT DMG');
  echo '</label></p>';
  echo '<p><label><strong>Substats</strong>';
  gwc_input_text('_gwc_stat_subs',    $subs,    'CRIT > ATK > ER ...');
  echo '</label></p>';
  echo '</div>';
  echo '</div>';

  /* ------------------------------
   * 6) Teams（4人×N）
   * ------------------------------ */
  echo '<div class="gwc-group"><h2>6) Teams</h2>';
  echo '<div class="gwc-repeater" data-name="_gwc_teams"><div class="gwc-rows">';

  if (is_array($teams)) foreach ($teams as $i => $t) {
    $title = $t['title'] ?? '';
    echo '<div class="gwc-row">';
    echo '<p><label><strong>Team Title</strong><input type="text" name="_gwc_teams[' . $i . '][title]" value="' . esc_attr($title) . '" style="width:100%"></label></p>';

    for ($m = 1; $m <= 4; $m++) {
      $nm = $t["member{$m}_name"] ?? '';
      $ic = $t["member{$m}_icon"] ?? '';
      $el = $t["member{$m}_element"] ?? '';
      $ra = $t["member{$m}_rarity"] ?? '5';
      $lk = $t["member{$m}_url"] ?? '';
      echo '<div class="gwc-row" style="background:#fff;border:1px solid #e2e4e7">';
      echo '<div class="four">';
      echo '<p><label><strong>Member ' . $m . ' Name</strong><input type="text" name="_gwc_teams[' . $i . '][member' . $m . '_name]" value="' . esc_attr($nm) . '" style="width:100%"></label></p>';
      echo '<p><label><strong>Element</strong><input type="text" name="_gwc_teams[' . $i . '][member' . $m . '_element]" value="' . esc_attr($el) . '" style="width:100%"></label></p>';
      echo '<p><label><strong>Rarity</strong><select name="_gwc_teams[' . $i . '][member' . $m . '_rarity]" style="width:100%">';
      echo '<option value="4"' . selected((string)$ra, '4', false) . '>4</option>';
      echo '<option value="5"' . selected((string)$ra, '5', false) . '>5</option>';
      echo '</select></label></p>';
      echo '<p><label><strong>URL</strong><input type="text" name="_gwc_teams[' . $i . '][member' . $m . '_url]" value="' . esc_attr($lk) . '" style="width:100%"></label></p>';
      echo '</div>';
      echo '<p><label><strong>Icon URL</strong><input type="text" name="_gwc_teams[' . $i . '][member' . $m . '_icon]" value="' . esc_attr($ic) . '" style="width:100%"></label> ';
      echo '<button type="button" class="button gwc-media-btn gwc-btn" data-target="[name=\'_gwc_teams[' . $i . '][member' . $m . '_icon]\']">画像を選ぶ</button></p>';
      echo '</div>';
    }

    echo '<p><a href="#" class="button button-link-delete gwc-del-row">このチームを削除</a></p>';
    echo '</div>';
  }

  echo '</div><div class="gwc-template"><script type="text/html">';
  echo '<div class="gwc-row">';
  echo '<p><label><strong>Team Title</strong><input type="text" name="_gwc_teams[__INDEX__][title]" style="width:100%"></label></p>';

  for ($m = 1; $m <= 4; $m++) {
    echo '<div class="gwc-row" style="background:#fff;border:1px solid #e2e4e7">';
    echo '<div class="four">';
    echo '<p><label><strong>Member ' . $m . ' Name</strong><input type="text" name="_gwc_teams[__INDEX__][member' . $m . '_name]" style="width:100%"></label></p>';
    echo '<p><label><strong>Element</strong><input type="text" name="_gwc_teams[__INDEX__][member' . $m . '_element]" value="pyro" style="width:100%"></label></p>';
    echo '<p><label><strong>Rarity</strong><select name="_gwc_teams[__INDEX__][member' . $m . '_rarity]" style="width:100%"><option value="4">4</option><option value="5" selected>5</option></select></label></p>';
    echo '<p><label><strong>URL</strong><input type="text" name="_gwc_teams[__INDEX__][member' . $m . '_url]" style="width:100%"></label></p>';
    echo '</div>';
    echo '<p><label><strong>Icon URL</strong><input type="text" name="_gwc_teams[__INDEX__][member' . $m . '_icon]" style="width:100%"></label> ';
    echo '<button type="button" class="button gwc-media-btn gwc-btn" data-target="[name=\'_gwc_teams[__INDEX__][member' . $m . '_icon]\']">画像を選ぶ</button></p>';
    echo '</div>';
  }

  echo '<p><a href="#" class="button button-link-delete gwc-del-row">このチームを削除</a></p>';
  echo '</div>';
  echo '</script></div>';

  echo '<p><a href="#" class="button gwc-add-row">+ チームを追加</a></p>';
  echo '</div></div></div>';

  /* ------------------------------
   * 7-9) Skills（Talents / Passives / Constellations）
   * ------------------------------ */
  $skills_block = function ($label, $meta_key, $items) {
    echo '<div class="gwc-group"><h2>' . esc_html($label) . '</h2>';
    echo '<div class="gwc-repeater" data-name="' . esc_attr($meta_key) . '"><div class="gwc-rows">';

    if (is_array($items)) foreach ($items as $i => $it) {
      $title = $it['title'] ?? ($it['subtitle'] ?? '');
      $name  = $it['name'] ?? '';
      $icon  = $it['icon'] ?? '';
      $desc  = $it['desc'] ?? '';
      echo '<div class="gwc-row">';
      echo '<div class="two">';
      echo '<p><label><strong>Title</strong><input type="text" name="' . $meta_key . '[' . $i . '][title]" value="' . esc_attr($title) . '" style="width:100%"></label></p>';
      echo '<p><label><strong>Name</strong><input type="text" name="' . $meta_key . '[' . $i . '][name]" value="' . esc_attr($name) . '" style="width:100%"></label></p>';
      echo '</div>';
      echo '<p><label><strong>Icon URL</strong><input type="text" name="' . $meta_key . '[' . $i . '][icon]" value="' . esc_attr($icon) . '" style="width:100%"></label> ';
      echo '<button type="button" class="button gwc-media-btn gwc-btn" data-target="[name=\'' . $meta_key . '[' . $i . '][icon]\']">画像を選ぶ</button></p>';
      echo '<p><label><strong>Description（HTML OK）</strong><textarea name="' . $meta_key . '[' . $i . '][desc]" rows="4" style="width:100%">' . esc_textarea($desc) . '</textarea></label></p>';
      echo '<p><a href="#" class="button button-link-delete gwc-del-row">削除</a></p>';
      echo '</div>';
    }

    echo '</div><div class="gwc-template"><script type="text/html">';
    echo '<div class="gwc-row">';
    echo '<div class="two">';
    echo '<p><label><strong>Title</strong><input type="text" name="' . $meta_key . '[__INDEX__][title]" style="width:100%"></label></p>';
    echo '<p><label><strong>Name</strong><input type="text" name="' . $meta_key . '[__INDEX__][name]" style="width:100%"></label></p>';
    echo '</div>';
    echo '<p><label><strong>Icon URL</strong><input type="text" name="' . $meta_key . '[__INDEX__][icon]" style="width:100%"></label> ';
    echo '<button type="button" class="button gwc-media-btn gwc-btn" data-target="[name=\'' . $meta_key . '[__INDEX__][icon]\']">画像を選ぶ</button></p>';
    echo '<p><label><strong>Description（HTML OK）</strong><textarea name="' . $meta_key . '[__INDEX__][desc]" rows="4" style="width:100%"></textarea></label></p>';
    echo '<p><a href="#" class="button button-link-delete gwc-del-row">削除</a></p>';
    echo '</div>';
    echo '</script></div>';

    echo '<p><a href="#" class="button gwc-add-row">+ 行を追加</a></p>';
    echo '</div></div></div>';
  };

  $skills_block('7) Talents', '_gwc_talents', $talents);
  $skills_block('8) Passives', '_gwc_passives', $passives);
  $skills_block('9) Constellations', '_gwc_consts', $consts);

  /* ------------------------------
   * 10) Ascension HTML（生貼付け）
   * ------------------------------ */
  echo '<div class="gwc-group"><h2>10) Ascension 表（HTMLペースト）</h2>';
  echo '<textarea id="gwc_asc_raw" name="_gwc_asc_raw" rows="8" style="width:100%" placeholder="他サイトのテーブルHTMLを丸ごと貼付け">' . esc_textarea($asc_html) . '</textarea>';
  echo '<input type="hidden" name="_gwc_asc_b64" value="">';
  echo '<div class="gwc-help">※ 保存時に CSS除去 + 外部画像ローカル化 + items配列抽出 を行う</div>';
  echo '</div>';
}

/* =========================================================
 * 7) HTML 正規化 / CSS剥離
 * ========================================================= */
if (!function_exists('gwc_normalize_pasted_html')) {
  function gwc_normalize_pasted_html($html)
  {
    if (trim($html) === '') return $html;
    $h = html_entity_decode($html, ENT_QUOTES | ENT_HTML5);
    $h = urldecode($h);
    $h = preg_replace('/\b(class|role)\s*=\s*"&quot;([^"]*?)"/i', '$1="$2"', $h);
    $h = preg_replace('/\b(class|role)\s*=\s*"([^"]*?)&quot;"/i', '$1="$2"', $h);
    $h = preg_replace('/\b(class|role)\s*=\s*"[\\\\\'"]+([^"]*?)[\\\\\'"]+"/i', '$1="$2"', $h);
    $h = preg_replace_callback('/\bsrc\s*=\s*"([^"]*)"/i', function ($m) {
      $v = urldecode($m[1]);
      $v = trim($v, "\\\"' \t\n\r\0\x0B");
      return 'src="' . esc_url_raw($v) . '"';
    }, $h);
    return $h;
  }
}
if (!function_exists('gwc_strip_css_from_html')) {
  function gwc_strip_css_from_html($html, $strip_classes = false)
  {
    if (trim($html) === '') return $html;
    libxml_use_internal_errors(true);
    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->loadHTML('<meta http-equiv="Content-Type" content="text/html; charset=utf-8">' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    $xp = new DOMXPath($dom);
    foreach ($xp->query('//style') as $st) {
      $st->parentNode->removeChild($st);
    }
    foreach ($xp->query('//*') as $el) {
      if ($el->hasAttribute('style')) $el->removeAttribute('style');
      foreach (iterator_to_array($el->attributes) as $attr) {
        $n = strtolower($attr->name ?? '');
        if (strpos($n, 'on') === 0) $el->removeAttribute($attr->name);
      }
      if ($strip_classes) {
        foreach (['class', 'id', 'role', 'tabindex'] as $a) {
          if ($el->hasAttribute($a)) $el->removeAttribute($a);
        }
      }
    }
    $body = $dom->getElementsByTagName('body')->item(0);
    $out = '';
    foreach ($body->childNodes as $c) {
      $out .= $dom->saveHTML($c);
    }
    return $out;
  }
}

/* =========================================================
 * 8) URLエンコード正規化（画像DLの安定化）
 * ========================================================= */
if (!function_exists('gwc_normalize_remote_url')) {
  function gwc_normalize_remote_url($url)
  {
    $p = parse_url($url);
    if (empty($p['scheme']) || empty($p['host'])) return $url;
    $path_raw = ltrim($p['path'] ?? '', '/');
    $parts = array_map('rawurldecode', explode('/', $path_raw));
    $parts = array_map('rawurlencode', $parts);
    $out = $p['scheme'] . '://' . $p['host'] . '/' . implode('/', $parts);
    if (!empty($p['query']))    $out .= '?' . $p['query'];
    if (!empty($p['fragment'])) $out .= '#' . $p['fragment'];
    return $out;
  }
}

/* =========================================================
 * 9) 画像ローカル化（同一画像の増殖を止める）
 * ========================================================= */
if (!function_exists('gwc_localize_single_url')) {
  function gwc_localize_single_url($src, $post_id)
  {
    if (!$src) return $src;
    $src = gwc_normalize_remote_url($src);

    $site_host = parse_url(home_url(), PHP_URL_HOST);
    $host = parse_url($src, PHP_URL_HOST);
    if ($host && $host === $site_host) return $src;

    $pu = parse_url($src);
    $src_key = (!empty($pu['scheme']) && !empty($pu['host']) && !empty($pu['path']))
      ? ($pu['scheme'] . '://' . $pu['host'] . $pu['path'])
      : $src;

    static $dl_lock = [];
    if (isset($dl_lock[$src_key])) return $src;

    if (!function_exists('media_sideload_image')) {
      require_once ABSPATH . 'wp-admin/includes/media.php';
      require_once ABSPATH . 'wp-admin/includes/file.php';
      require_once ABSPATH . 'wp-admin/includes/image.php';
    }

    $ud = wp_upload_dir();
    $bases = [
      [
        'path' => trailingslashit(get_stylesheet_directory()) . 'images/genshin/Farming',
        'url' => trailingslashit(get_stylesheet_directory_uri()) . 'images/genshin/Farming'
      ],
      [
        'path' => trailingslashit($ud['basedir']) . 'genshin/Farming',
        'url' => trailingslashit($ud['baseurl']) . 'genshin/Farming'
      ],
    ];
    foreach ($bases as $b) {
      if (!file_exists($b['path'])) @wp_mkdir_p($b['path']);
    }

    $map = get_option('gwc_local_img_map', []);
    if (!is_array($map)) $map = [];

    $path_part = parse_url($src, PHP_URL_PATH);
    $filename  = sanitize_file_name(wp_basename($path_part ?: ''));
    if (!$filename) $filename = md5($src_key) . '.png';

    $dot  = strrpos($filename, '.');
    $ext  = $dot !== false ? substr($filename, $dot) : '';
    $name = $dot !== false ? substr($filename, 0, $dot) : $filename;

    $name_core = preg_replace('/-\d+$/', '', $name);
    $canon     = $name_core . $ext;

    if (!empty($map[$src_key])) {
      foreach ($bases as $b) {
        $maybe = rawurldecode(str_replace(trailingslashit($b['url']), trailingslashit($b['path']), $map[$src_key]));
        if ($maybe && file_exists($maybe)) return $map[$src_key];
      }
      unset($map[$src_key]);
    }

    foreach ($bases as $b) {
      $dir = trailingslashit($b['path']);
      $url = trailingslashit($b['url']);
      if (file_exists($dir . $canon)) {
        $u = $url . rawurlencode($canon);
        $map[$src_key] = $u;
        update_option('gwc_local_img_map', $map, false);
        return $u;
      }
    }

    $save = null;
    foreach ($bases as $b) {
      if (is_dir($b['path']) && is_writable($b['path'])) {
        $save = $b;
        break;
      }
    }
    if (!$save) return $src;

    $dl_url = gwc_normalize_remote_url($src);

    $filter_upload = function ($dirs) use ($save) {
      $dirs['basedir'] = $save['path'];
      $dirs['baseurl'] = $save['url'];
      $dirs['path'] = $save['path'];
      $dirs['url'] = $save['url'];
      $dirs['subdir'] = '';
      return $dirs;
    };
    $filter_sfn = function ($name_in) use ($canon) {
      $in_dot = strrpos($name_in, '.');
      $in_ext = $in_dot !== false ? substr($name_in, $in_dot) : '';
      $cn_dot = strrpos($canon, '.');
      $cn_ext = $cn_dot !== false ? substr($canon, $cn_dot) : '';
      return (strtolower($in_ext) === strtolower($cn_ext)) ? $canon : $name_in;
    };
    $filter_unique = function ($dir, $name, $ext) use ($canon) {
      return $canon;
    };

    $dl_lock[$src_key] = true;

    try {
      add_filter('upload_dir', $filter_upload);
      add_filter('sanitize_file_name', $filter_sfn, 9999);
      add_filter('wp_unique_filename', $filter_unique, 9999, 3);

      add_filter('intermediate_image_sizes_advanced', '__return_empty_array', 9999);
      add_filter('big_image_size_threshold', '__return_false', 9999);

      $att_id = media_sideload_image($dl_url, $post_id, null, 'id');
    } finally {
      remove_filter('upload_dir', $filter_upload);
      remove_filter('sanitize_file_name', $filter_sfn, 9999);
      remove_filter('wp_unique_filename', $filter_unique, 9999);

      remove_filter('intermediate_image_sizes_advanced', '__return_empty_array', 9999);
      remove_filter('big_image_size_threshold', '__return_false', 9999);
      unset($dl_lock[$src_key]);
    }

    if (is_wp_error($att_id)) return $src;

    $ret = trailingslashit($save['url']) . rawurlencode($canon);
    $map[$src_key] = $ret;
    update_option('gwc_local_img_map', $map, false);
    return $ret;
  }
}

if (!function_exists('gwc_localize_external_images')) {
  function gwc_localize_external_images($html, $post_id)
  {
    if (trim($html) === '') return $html;
    $html = gwc_normalize_pasted_html($html);
    if (!preg_match_all('#<img[^>]+src\s*=\s*"([^"]+)"[^>]*>#i', $html, $m)) return $html;

    $srcs = array_values(array_unique($m[1]));
    $repl = [];
    $site = parse_url(home_url(), PHP_URL_HOST);

    foreach ($srcs as $src) {
      $host = parse_url($src, PHP_URL_HOST);
      if ($host && $site && $host === $site) continue;
      $local = gwc_localize_single_url($src, $post_id);
      if ($local && $local !== $src) $repl[$src] = $local;
    }
    if (!$repl) return $html;

    $search = array_map(function ($u) {
      return preg_quote($u, '#');
    }, array_keys($repl));
    $pattern = '#(?<=\bsrc=")(' . implode('|', $search) . ')(?=")#i';

    return preg_replace_callback($pattern, function ($mm) use ($repl) {
      $u = $mm[1];
      return $repl[$u] ?? $u;
    }, $html);
  }
}

if (!function_exists('gwc_local_url_if_exists')) {
  function gwc_local_url_if_exists($src)
  {
    if (!$src) return $src;

    $ud = wp_upload_dir();
    $bases = [
      [
        'path' => trailingslashit(get_stylesheet_directory()) . 'images/genshin/Farming',
        'url' => trailingslashit(get_stylesheet_directory_uri()) . 'images/genshin/Farming'
      ],
      [
        'path' => trailingslashit($ud['basedir']) . 'genshin/Farming',
        'url' => trailingslashit($ud['baseurl']) . 'genshin/Farming'
      ],
    ];

    $map = get_option('gwc_local_img_map', []);
    if (is_array($map)) {
      foreach ($map as $k => $v) {
        if ($k === $src && $v) {
          foreach ($bases as $b) {
            $maybe = str_replace(trailingslashit($b['url']), trailingslashit($b['path']), $v);
            if ($maybe && file_exists($maybe)) return $v;
          }
        }
      }
    }

    $filename = sanitize_file_name(basename(parse_url($src, PHP_URL_PATH) ?: ''));
    if (!$filename) return $src;

    foreach ($bases as $b) {
      $dir = trailingslashit($b['path']);
      $url = trailingslashit($b['url']);
      if (file_exists($dir . $filename)) return $url . rawurlencode($filename);
    }
    return $src;
  }
}

/* =========================================================
 * 10) Ascension HTML → items 抽出（これ1本に統一）
 * ========================================================= */
if (!function_exists('gwc_extract_ascension_items_from_html')) {
  function gwc_extract_ascension_items_from_html($html)
  {
    $rows = [];
    if (trim($html) === '') return $rows;

    $src = html_entity_decode($html, ENT_QUOTES | ENT_HTML5);
    $src = urldecode($src);

    libxml_use_internal_errors(true);
    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->loadHTML('<?xml encoding="utf-8" ?>' . $src, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    $xp = new DOMXPath($dom);

    $rowNodes = $xp->query('
        //*[@role="row" and (ancestor::*[contains(concat(" ",normalize-space(@class)," ")," ReactTable ")]
                         or ancestor::*[contains(concat(" ",normalize-space(@class)," ")," rt-table ")]
                         or ancestor::*[contains(concat(" ",normalize-space(@class)," ")," rt-tbody ")])]
      | //table//tr[td]
    ');
    if (!$rowNodes || !$rowNodes->length) return $rows;

    $norm = function ($s) {
      $s = (string)$s;
      $s = preg_replace('/\s+/u', ' ', $s);
      return trim($s);
    };

    foreach ($rowNodes as $rowEl) {
      $cells = [];

      if (strtolower($rowEl->tagName) === 'tr') {
        foreach ($rowEl->getElementsByTagName('td') as $td) $cells[] = $td;
      } else {
        foreach ($rowEl->childNodes as $n) {
          if (!($n instanceof DOMElement)) continue;
          $cls  = ' ' . $n->getAttribute('class') . ' ';
          $role = (string)$n->getAttribute('role');
          if ($role === 'gridcell' || stripos($cls, ' rt-td ') !== false) $cells[] = $n;
        }
      }

      if (count($cells) < 7) continue;

      $rank = (int)preg_replace('/\D+/', '', $norm($cells[0]->textContent ?? ''));
      $lvl  = (int)preg_replace('/\D+/', '', $norm($cells[1]->textContent ?? ''));
      $cost = (int)preg_replace('/\D+/', '', $norm($cells[2]->textContent ?? ''));

      $row = ['Rank' => $rank, 'Lvl' => $lvl, 'Cost' => $cost];

      for ($i = 0; $i < 4; $i++) {
        $c = $cells[3 + $i] ?? null;
        $img = '';
        $cnt = 0;
        $name = '';

        if ($c) {
          $imgEl = $c->getElementsByTagName('img')->item(0);
          if ($imgEl) $img = (string)$imgEl->getAttribute('src');

          $cntNode = $xp->query('.//*[contains(concat(" ",normalize-space(@class)," ")," table-image-count ")]', $c)->item(0);
          if ($cntNode) {
            $cnt = (int)preg_replace('/\D+/', '', (string)$cntNode->textContent);
          }

          $txt = $norm($c->textContent ?? '');

          if (!$cnt && preg_match('/^\s*(\d+)/u', $txt, $m)) $cnt = (int)$m[1];
          if (!$cnt && preg_match('/(\d+)\s*$/u', $txt, $m)) $cnt = (int)$m[1];

          if ($cnt === 0) $cnt = 0;

          if ($cnt) {
            $txt = preg_replace('/^\s*' . preg_quote((string)$cnt, '/') . '\s*/u', '', $txt);
            $txt = preg_replace('/\s*' . preg_quote((string)$cnt, '/') . '\s*$/u', '', $txt);
          }
          $txt = preg_replace('/^\s*\d+\s*/u', '', $txt);
          $txt = preg_replace('/\s*\d+\s*$/u', '', $txt);

          $name = trim($txt);
        }

        $row['M' . ($i + 1) . '_name']  = $name;
        $row['M' . ($i + 1) . '_count'] = $cnt;
        $row['M' . ($i + 1) . '_img']   = $img;
      }

      if ($rank || $lvl || $cost) $rows[] = $row;
    }

    return $rows;
  }
}

/* =========================================================
 * Talent Book Set（Weekly）ユーティリティ
 * ========================================================= */
if (!function_exists('gwc_weekly_talent_sets')) {
  function gwc_weekly_talent_sets(): array
  {
    $sets = [
      'Freedom',
      'Resistance',
      'Ballad',
      'Prosperity',
      'Diligence',
      'Gold',
      'Transience',
      'Elegance',
      'Light',
      'Admonition',
      'Ingenuity',
      'Praxis',
      'Equity',
      'Justice',
      'Order',
      'Contention',
      'Kindling',
      'Conflict',
    ];

    return apply_filters('gwc_weekly_talent_sets', $sets);
  }
}

if (!function_exists('gwc_guess_talent_set_from_materials')) {
  function gwc_guess_talent_set_from_materials($materials): string
  {
    if (!is_array($materials) || empty($materials)) return '';

    $sets = gwc_weekly_talent_sets();
    $map = [];
    foreach ($sets as $s) $map[strtolower($s)] = $s;

    $candidates = [];
    foreach ($materials as $m) {
      if (!is_array($m)) continue;

      $name = isset($m['name']) ? trim((string)$m['name']) : '';
      $icon = isset($m['icon']) ? trim((string)$m['icon']) : '';

      if ($name !== '') $candidates[] = $name;

      if ($icon !== '') {
        $path = (string)parse_url($icon, PHP_URL_PATH);
        $base = $path ? basename($path) : '';
        $base = urldecode($base);
        $base = preg_replace('/\.[a-z0-9]+$/i', '', $base);
        $base = str_replace('_', ' ', $base);
        $base = trim($base);
        if ($base !== '') $candidates[] = $base;
      }
    }

    foreach ($candidates as $raw) {
      $n = trim(preg_replace('/\s+/', ' ', (string)$raw));
      if ($n === '') continue;

      $n = preg_replace('/^(Teachings|Guide|Guides|Philosophies)\s+(of|to)\s+/i', '', $n);
      $lc = strtolower($n);
      if (isset($map[$lc])) return $map[$lc];
    }

    return '';
  }
}

/* =========================================================
 * 11) 保存ハンドラ（sanitize + ローカル化 + items生成）
 * ========================================================= */
if (!function_exists('gwc_localize_value_if_url')) {
  function gwc_localize_value_if_url($v, $post_id)
  {
    if (is_string($v) && preg_match('#^https?://#i', $v)) {
      $loc = gwc_localize_single_url($v, $post_id);
      return $loc ?: $v;
    }
    return $v;
  }
}

if (!function_exists('gwc_handle_save_post')) {
  function gwc_handle_save_post($post_id, $post)
  {

    $targets = gwc_builder_post_types();
    if (empty($post) || !in_array($post->post_type, $targets, true)) return;

    if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) return;
    if (!isset($_POST['gwc_builder_nonce']) || !wp_verify_nonce($_POST['gwc_builder_nonce'], 'gwc_builder_save')) return;
    if (!current_user_can('edit_post', $post_id)) return;

    /* Ascension HTML：b64 → raw → legacy */
    $raw_html = '';

    if (!empty($_POST['_gwc_asc_b64']) && preg_match('/^[A-Za-z0-9+\/=]+$/', $_POST['_gwc_asc_b64'])) {
      $dec = base64_decode($_POST['_gwc_asc_b64'], true);
      if ($dec !== false) $raw_html = $dec;
    }
    if ($raw_html === '' && isset($_POST['_gwc_asc_raw']))        $raw_html = wp_unslash((string)$_POST['_gwc_asc_raw']);
    if ($raw_html === '' && isset($_POST['_gwc_ascension_html'])) $raw_html = wp_unslash((string)$_POST['_gwc_ascension_html']);

    if ($raw_html !== '') {
      update_post_meta($post_id, '_gwc_ascension_html_raw', $raw_html);

      $html_in    = gwc_normalize_pasted_html($raw_html);
      $html_local = gwc_localize_external_images($html_in, $post_id);

      $items = gwc_extract_ascension_items_from_html($html_local);
      if (!empty($items)) {
        update_post_meta($post_id, '_gwc_ascension_items', $items);
      }

      $html_no_css = gwc_strip_css_from_html($html_local, false);

      $allowed = wp_kses_allowed_html('post');
      foreach (['div', 'span', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'td', 'th'] as $tag) {
        if (!isset($allowed[$tag])) $allowed[$tag] = [];
        $allowed[$tag]['role'] = true;
        $allowed[$tag]['tabindex'] = true;
      }
      $allowed['img']['loading'] = true;
      $to_save = wp_kses($html_no_css, $allowed);

      update_post_meta($post_id, '_gwc_ascension_html', $to_save);
      update_post_meta($post_id, '_gwc_asc_hash', md5($html_in));
    }

    /* 単体キー（URLはローカル化） */
    $single_keys = [
      '_gwc_char_name',
      '_gwc_weapon_type',
      '_gwc_role',
      '_gwc_youtube_id',
      '_gwc_stat_sands',
      '_gwc_stat_goblet',
      '_gwc_stat_circlet',
      '_gwc_stat_subs',
      '_gwc_badge_text',
      '_gwc_char_rarity',
      '_gwc_talent_set',
      '_gwc_portrait',
      '_gwc_element_icon',
      '_gwc_weapon_icon',
      '_gwc_tier',
      '_gwc_tier_order',
      '_gwc_constellation',

    ];

    foreach ($single_keys as $k) {
      if (!isset($_POST[$k])) continue;

      $val = wp_unslash($_POST[$k]);

      if (in_array($k, ['_gwc_portrait', '_gwc_element_icon', '_gwc_weapon_icon'], true)) {
        $val = gwc_localize_value_if_url($val, $post_id);
        $val = esc_url_raw($val);
      } else {
        $val = sanitize_text_field($val);
      }
      update_post_meta($post_id, $k, $val);
    }

    /* 配列キー（iconはローカル化、descはHTML許可、それ以外はテキスト） */
    $array_keys = ['_gwc_materials', '_gwc_weapons', '_gwc_artifacts', '_gwc_teams', '_gwc_passives', '_gwc_consts', '_gwc_talents'];

    foreach ($array_keys as $k) {
      if (!isset($_POST[$k]) || !is_array($_POST[$k])) continue;

      $clean = [];
      foreach ($_POST[$k] as $row) {
        if (!is_array($row)) continue;
        $r = [];

        foreach ($row as $rk => $rv) {
          if (!is_string($rv)) {
            $r[$rk] = $rv;
            continue;
          }
          $v = wp_unslash($rv);

          if ($rk === 'desc') {
            $v = wp_kses_post($v);
          } elseif (preg_match('/(^|_)icon$/', $rk)) {
            $v = gwc_localize_value_if_url($v, $post_id);
            $v = esc_url_raw($v);
          } elseif (preg_match('/_url$/', $rk)) {
            $v = esc_url_raw($v);
          } else {
            $v = sanitize_text_field($v);
          }
          $r[$rk] = $v;
        }

        if (trim(implode('', array_map('strval', $r))) === '') continue;
        $clean[] = $r;
      }

      if (!empty($clean)) update_post_meta($post_id, $k, array_values($clean));
    }

    set_transient('gwc_saved_' . $post_id, 1, 60);
  }
}
add_action('save_post', 'gwc_handle_save_post', 20, 2);

add_action('admin_notices', function () {
  global $pagenow;
  if ($pagenow !== 'post.php' && $pagenow !== 'post-new.php') return;
  $post_id = isset($_GET['post']) ? intval($_GET['post']) : 0;
  if ($post_id && get_transient('gwc_saved_' . $post_id)) {
    delete_transient('gwc_saved_' . $post_id);
    echo '<div class="notice notice-success is-dismissible"><p>GWC: 保存OK（画像ローカル化＆メタ更新）</p></div>';
  }
});

/* =========================================================
 * 12) フロント描画：Ascension（items優先）
 * ========================================================= */
if (!function_exists('gwc_render_ascension_table')) {
  function gwc_render_ascension_table($post_id, $character_title = 'Character')
  {

    $items = get_post_meta($post_id, '_gwc_ascension_items', true);

    $html = (string)get_post_meta($post_id, '_gwc_ascension_html', true);
    if ($html === '') {
      $raw = (string)get_post_meta($post_id, '_gwc_ascension_html_raw', true);
      if ($raw !== '') $html = current_user_can('unfiltered_html') ? $raw : wp_kses_post($raw);
    }

    if (!is_array($items) || empty($items)) {
      $parsed = gwc_extract_ascension_items_from_html($html);
      if (!empty($parsed)) {
        $items = $parsed;
        if (is_user_logged_in() && current_user_can('edit_post', $post_id)) {
          update_post_meta($post_id, '_gwc_ascension_items', $items);
        }
      }
    }

    if (!is_array($items) || empty($items)) return '';

    $title = trim((string)$character_title);
    if ($title === '') $title = 'Character';

    $col_styles = [
      'display:flex;align-items:center;justify-content:center; flex:60 0 auto; width:60px;',
      'display:flex;align-items:center;justify-content:center; flex:60 0 auto; width:60px;',
      'display:flex;align-items:center;justify-content:center; flex:80 0 auto; width:80px;',
      'display:flex;align-items:center; flex:150 0 auto; width:150px;',
      'display:flex;align-items:center; flex:150 0 auto; width:150px;',
      'display:flex;align-items:center; flex:150 0 auto; width:150px;',
      'display:flex;align-items:center; flex:150 0 auto; width:150px;',
    ];
    $headers = ['Rank', 'Lvl', 'Cost', 'Material', 'Material', 'Material', 'Material'];

    ob_start();

    echo '<div class="character-ascension">';
    echo '<h2 class="character-category">' . esc_html($title) . ' Ascension Costs</h2>';
    echo '<div class="ReactTable"><div class="rt-table" role="grid">';
    echo '<div class="rt-thead -header" style="min-width:800px;"><div class="rt-tr" role="row">';

    foreach ($headers as $i => $label) {
      echo '<div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="' . esc_attr($col_styles[$i]) . '"><div>' . esc_html($label) . '</div></div>';
    }

    echo '</div></div>';
    echo '<div class="rt-tbody" style="min-width:800px;">';

    foreach ($items as $i => $row) {
      $oe = ($i % 2 === 0) ? ' -odd' : ' -even';
      echo '<div class="rt-tr-group" role="rowgroup"><div class="rt-tr' . $oe . '" role="row">';

      $base_cells = [
        (string)($row['Rank'] ?? ''),
        (string)($row['Lvl']  ?? ''),
        (string)($row['Cost'] ?? ''),
      ];
      for ($c = 0; $c < 3; $c++) {
        echo '<div class="rt-td" role="gridcell" style="' . esc_attr($col_styles[$c]) . '">'
          . esc_html($base_cells[$c])
          . '</div>';
      }

      for ($m = 1; $m <= 4; $m++) {
        $name = trim((string)($row["M{$m}_name"] ?? ''));
        $cnt  = (int)($row["M{$m}_count"] ?? 0);
        $img  = gwc_local_url_if_exists((string)($row["M{$m}_img"] ?? ''));

        $cnt_disp = ($cnt > 0) ? (string)$cnt : '';

        echo '<div class="rt-td" role="gridcell" style="' . esc_attr($col_styles[$m + 2]) . '">';

        if ($img !== '' || $name !== '') {
          echo '<div class="table-image-wrapper">';
          if ($img) echo '<img class="table-image" src="' . esc_url($img) . '" alt="' . esc_attr($name) . '">';
          if ($cnt_disp !== '') echo '<span class="table-image-count">' . esc_html($cnt_disp) . '</span>';
          echo '</div>';
          if ($name !== '') echo esc_html($name);
        }

        echo '</div>';
      }

      echo '</div></div>';
    }

    echo '</div></div></div></div>';
    echo '</div>';

    return ob_get_clean();
  }
}

/* =========================================================
 * 元素名 推測（アイコンURLから推測）
 * ========================================================= */
if (!function_exists('gwc_guess_element_label_from_icon_url')) {
  function gwc_guess_element_label_from_icon_url($icon_url, $default = 'Element')
  {
    $u = strtolower((string)$icon_url);

    $map = [
      'pyro'    => 'Pyro',
      'hydro'   => 'Hydro',
      'cryo'    => 'Cryo',
      'electro' => 'Electro',
      'anemo'   => 'Anemo',
      'geo'     => 'Geo',
      'dendro'  => 'Dendro',
    ];

    foreach ($map as $k => $label) {
      if (strpos($u, $k) !== false) return $label;
    }
    return $default;
  }
}

/* =========================================================
 * 13) フロント描画：Build 本体
 * ========================================================= */
if (!function_exists('gwc_render_build')) {
  function gwc_render_build($post_id, $echo = true)
  {

    $char_name_raw  = (string) gwc_get_meta($post_id, '_gwc_char_name', 'Character Build');
    $P  = gwc_local_url_if_exists((string) gwc_get_meta($post_id, '_gwc_portrait', ''));
    $E  = gwc_local_url_if_exists((string) gwc_get_meta($post_id, '_gwc_element_icon', ''));
    $WI = gwc_local_url_if_exists((string) gwc_get_meta($post_id, '_gwc_weapon_icon', ''));

    $WT_raw = (string) gwc_get_meta($post_id, '_gwc_weapon_type', 'Sword');
    $R_raw  = (string) gwc_get_meta($post_id, '_gwc_role', 'Support');
    $YID_raw = (string) gwc_get_meta($post_id, '_gwc_youtube_id', '');
    $CR_raw = (string) gwc_get_meta($post_id, '_gwc_char_rarity', '5');
    $B_raw  = (string) gwc_get_meta($post_id, '_gwc_badge_text', '');
    $TS_raw = (string) gwc_get_meta($post_id, '_gwc_talent_set', '');

    $N  = (string)$char_name_raw;
    $WT = (string)$WT_raw;
    $R  = (string)$R_raw;
    $YID = (string)$YID_raw;
    $CR = (int)$CR_raw;
    $B  = (string)$B_raw;
    $TS = (string)$TS_raw;

    $materials = gwc_get_meta($post_id, '_gwc_materials', []);
    $weapons   = gwc_get_meta($post_id, '_gwc_weapons', []);
    $artifacts = gwc_get_meta($post_id, '_gwc_artifacts', []);
    $teams     = gwc_get_meta($post_id, '_gwc_teams', []);
    $passives  = gwc_get_meta($post_id, '_gwc_passives', []);
    $consts    = gwc_get_meta($post_id, '_gwc_consts', []);
    $talents   = gwc_get_meta($post_id, '_gwc_talents', []);

    $sands   = esc_html((string) gwc_get_meta($post_id, '_gwc_stat_sands', ''));
    $goblet  = esc_html((string) gwc_get_meta($post_id, '_gwc_stat_goblet', ''));
    $circlet = esc_html((string) gwc_get_meta($post_id, '_gwc_stat_circlet', ''));
    $subs    = esc_html((string) gwc_get_meta($post_id, '_gwc_stat_subs', ''));

    $base_title = preg_replace('/\s*Build$/iu', '', $N);
    $safe_base  = esc_html(trim($base_title) ?: 'Character');

    $element_label = function_exists('gwc_guess_element_label_from_icon_url')
      ? gwc_guess_element_label_from_icon_url($E, 'Element')
      : 'Element';

    $element_slug = strtolower($element_label);
    $element_icon = $E ? $E : (function_exists('gwc_element_icon_url') ? gwc_element_icon_url($element_slug) : '');

    ob_start();
?>
    <div class="character">

      <div class="content-header">
        <div class="content-header-wrapper">
          <div class="character-data">

            <?php echo gwc_img($P, 'character-portrait rarity-' . (int)$CR, wp_strip_all_tags($N)); ?>

            <div class="character-title">
              <h1 class="character-name"><?php echo esc_html($N); ?></h1>

              <div class="character-data-wrapper">

                <div class="character-pill character-element">
                  <?php echo gwc_img($element_icon, 'character-path-icon', $element_label); ?>
                  <span><?php echo esc_html($element_label); ?></span>
                </div>

                <div class="character-pill character-weapon">
                  <?php echo gwc_img($WI, 'character-path-icon', $WT); ?>
                  <span><?php echo esc_html($WT); ?></span>
                </div>

                <div class="character-pill character-role">
                  <span><?php echo esc_html($R); ?></span>
                </div>

                <?php if ($TS !== ''): ?>
                  <div class="character-pill character-talentset">
                    <span><?php echo esc_html($TS); ?></span>
                  </div>
                <?php endif; ?>

                <?php if ($B !== ''): ?>
                  <div class="character-pill character-badge">
                    <span><?php echo esc_html($B); ?></span>
                  </div>
                <?php endif; ?>

              </div>
            </div>

          </div>
        </div>
      </div>

      <div class="character-intro">

        <?php if (!empty($materials) && is_array($materials)): ?>
          <div class="character-materials">
            <h2 class="character-materials-title"><?php echo $safe_base; ?> Upgrade Materials</h2>

            <?php foreach ($materials as $m):
              $icon = gwc_local_url_if_exists($m['icon'] ?? '');
              $name = (string)($m['name'] ?? '');
              if (!$icon && !$name) continue; ?>
              <div class="character-materials-item">
                <?php echo gwc_img($icon, 'character-materials-icon', $name); ?>
                <div class="character-materials-name"><?php echo esc_html($name); ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="character-build">

          <?php if (!empty($weapons) && is_array($weapons)): ?>
            <div class="character-build-section">
              <h2 class="character-build-section-title"><?php echo $safe_base; ?> Best Weapons</h2>

              <div class="character-build-weapons">
                <?php foreach ($weapons as $w):
                  $rank = (int)($w['rank'] ?? 0);
                  $name = (string)($w['name'] ?? '');
                  $rar = (int)($w['rarity'] ?? 5);
                  $icon = gwc_local_url_if_exists($w['icon'] ?? '');
                  if (!$name && !$icon) continue; ?>
                  <div class="character-build-weapon">
                    <?php if ($rank): ?><div class="character-build-weapon-rank"><?php echo (int)$rank; ?></div><?php endif; ?>
                    <?php echo gwc_img($icon, 'character-build-weapon-icon rarity-' . (int)$rar, $name); ?>
                    <div class="character-build-weapon-name"><?php echo esc_html($name); ?></div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

          <?php if (!empty($artifacts) && is_array($artifacts)): ?>
            <div class="character-build-section">
              <h2 class="character-build-section-title"><?php echo $safe_base; ?> Best Artifacts</h2>

              <?php
              // 元rankでまず整列（グループ順の安定用）
              usort($artifacts, function ($a, $b) {
                return (int)($a['rank'] ?? 999) <=> (int)($b['rank'] ?? 999);
              });

              // 4セット / 2セット 分離
              $four = array_values(array_filter($artifacts, fn($a) => (string)($a['count'] ?? '4') === '4'));
              $two  = array_values(array_filter($artifacts, fn($a) => (string)($a['count'] ?? '') === '2'));

              // 1件描画（表示rankを外から渡す）
              $render = function ($a, $displayRank, $badge) {
                $name = (string)($a['name'] ?? '');
                $rar  = (int)($a['rarity'] ?? 5);
                $icon = gwc_local_url_if_exists($a['icon'] ?? '');
                if (!$name && !$icon) return;

                echo '<div class="character-build-weapon">';
                if ($displayRank) echo '<div class="character-build-weapon-rank">' . (int)$displayRank . '</div>';
                echo '<div class="character-build-weapon-content full">';
                echo gwc_img($icon, 'character-build-weapon-icon rarity-' . (int)$rar, $name);
                echo '<div class="character-build-weapon-name">' . esc_html($name) . '</div>';
                echo '<div class="character-build-weapon-count">' . (int)$badge . '</div>';
                echo '</div>';
                echo '</div>';
              };

              // ✅ 4セット：必ず先。表示rankは 1..n に振り直す
              $nextRank = 1;
              if (!empty($four)) {
                foreach ($four as $a) {
                  $render($a, $nextRank, 4);
                  $nextRank++;
                }
              }

              // ✅ 2+2：元rankでグループ化 → グループごとに nextRank を使う（引き継ぎ）
              if (!empty($two)) {
                $groups = [];
                foreach ($two as $a) {
                  $k = (int)($a['rank'] ?? 999);
                  if (!isset($groups[$k])) $groups[$k] = [];
                  $groups[$k][] = $a;
                }
                ksort($groups, SORT_NUMERIC);

                echo '<div class="gwc-artifacts-two-grid">';
                foreach ($groups as $items) {
                  // グループ内の順番も安定させたいなら（任意）
                  // usort($items, fn($x,$y)=> strcmp((string)($x['name']??''),(string)($y['name']??'')));

                  foreach ($items as $a) {
                    $render($a, $nextRank, 2); // ← グループ内は同じ表示rank
                  }
                  $nextRank++; // ← 次のグループへ
                }
                echo '</div>';
              }
              ?>
            </div>
          <?php endif; ?>



        </div>

        <?php if ($sands || $goblet || $circlet || $subs): ?>
          <div class="character-stats">
            <h2 class="character-stats-title"><?php echo $safe_base; ?> Best Stats</h2>
            <?php if ($sands):   ?><div class="character-stats-item"><b>Sands:</b> <?php echo $sands; ?></div><?php endif; ?>
            <?php if ($goblet):  ?><div class="character-stats-item"><b>Goblet:</b> <?php echo $goblet; ?></div><?php endif; ?>
            <?php if ($circlet): ?><div class="character-stats-item"><b>Circlet:</b> <?php echo $circlet; ?></div><?php endif; ?>
            <?php if ($subs):    ?><div class="character-stats-item full"><b>Substats:</b> <?php echo $subs; ?></div><?php endif; ?>
          </div>
        <?php endif; ?>

      </div>

      <div class="character-navigation">
        <a class="character-navigation-link" href="#showcase">Showcase</a>
        <a class="character-navigation-link" href="#teams">Teams</a>
        <a class="character-navigation-link" href="#talents">Talents</a>
        <a class="character-navigation-link" href="#passives">Passives</a>
        <a class="character-navigation-link" href="#constellations">Constellations</a>
        <a class="character-navigation-link" href="#ascension">Ascension</a>
      </div>

      <?php if ($YID): ?>
        <h2 class="character-category"><?php echo $safe_base; ?> Showcase</h2>

        <div class="character-showcase" id="showcase">
          <lite-youtube
            class="character-showcase-video"
            videoid="<?php echo esc_attr($YID); ?>"
            playlabel="<?php echo esc_attr($safe_base . ' Showcase'); ?>"
            params="rel=0"></lite-youtube>

          <noscript>
            <iframe
              width="560" height="315"
              src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr($YID); ?>?rel=0"
              title="<?php echo esc_attr($safe_base); ?> Showcase"
              loading="lazy"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen></iframe>
          </noscript>
        </div>
      <?php endif; ?>

      <?php if (!empty($teams) && is_array($teams)): ?>
        <div class="character-teams" id="teams">
          <h2 class="character-category"><?php echo 'Best ' . $safe_base . ' Teams'; ?></h2>

          <?php foreach ($teams as $t):
            $team_title = trim((string)($t['title'] ?? ''));
            if ($team_title === '') continue; ?>
            <div class="character-team">
              <div class="character-team-name"><?php echo esc_html($team_title); ?></div>

              <div class="character-team-characters">
                <?php for ($m = 1; $m <= 4; $m++):
                  $nm = (string)($t["member{$m}_name"] ?? '');
                  $el = (string)($t["member{$m}_element"] ?? 'pyro');
                  $ra = (int)($t["member{$m}_rarity"] ?? 5);
                  $ic = gwc_local_url_if_exists($t["member{$m}_icon"] ?? '');
                  $lk = (string)($t["member{$m}_url"] ?? '');
                  if (!$nm && !$ic) continue; ?>
                  <a class="character-portrait" href="<?php echo esc_url($lk ?: '#'); ?>">
                    <?php echo gwc_img($ic, 'character-icon rarity-' . (int)$ra, $nm); ?>
                    <?php echo gwc_img(function_exists('gwc_element_icon_url') ? gwc_element_icon_url($el) : '', 'character-type', $el); ?>
                  </a>
                <?php endfor; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php
      $card = function ($id, $title, $items) {
        if (empty($items) || !is_array($items)) return;

        echo '<div class="character-skills" id="' . esc_attr($id) . '">';
        echo '<h2 class="character-category">' . esc_html($title) . '</h2>';

        foreach ($items as $it) {
          $icon = gwc_local_url_if_exists($it['icon'] ?? '');
          $skill_title = (string)($it['subtitle'] ?? $it['title'] ?? '');
          $skill_name  = (string)($it['name'] ?? '');
          $skill_desc  = (string)($it['desc'] ?? '');

          if (
            !$icon &&
            trim($skill_title) === '' &&
            trim($skill_name) === '' &&
            trim(wp_strip_all_tags($skill_desc)) === ''
          ) {
            continue;
          }

          echo '<div class="character-skill">';
          echo '<div class="character-skill-header">';
          echo gwc_img($icon, 'character-skill-icon', $skill_name ?: $skill_title);
          if (trim($skill_title) !== '') {
            echo '<h3 class="character-skill-title">' . esc_html($skill_title) . '</h3>';
          }
          echo '</div>';

          echo '<div class="character-skill-body">';
          if (trim($skill_name) !== '') {
            echo '<h3 class="character-skill-name">' . esc_html($skill_name) . '</h3>';
          }
          if (trim($skill_desc) !== '') {
            echo '<div class="character-skill-description">' . wp_kses_post($skill_desc) . '</div>';
          }
          echo '</div>';
          echo '</div>';
        }

        echo '</div>';
      };

      $card('talents',        $safe_base . ' Talents',        $talents);
      $card('passives',       $safe_base . ' Passives',       $passives);
      $card('constellations', $safe_base . ' Constellations', $consts);
      ?>

      <div id="ascension">
        <?php echo gwc_render_ascension_table($post_id, $safe_base); ?>
      </div>

    </div>
<?php

    $html = ob_get_clean();
    if ($echo) echo $html;
    return $html;
  }
}

/* =========================================================
 * 14) ショートコード　single-genshin_build.php 配置
 * ========================================================= */
add_shortcode('gwc_character_build', function ($atts) {
  $atts = shortcode_atts(['id' => 0], $atts, 'gwc_character_build');
  $pid  = (int)$atts['id'] ?: get_the_ID();
  ob_start();
  gwc_render_build($pid);
  return ob_get_clean();
});
