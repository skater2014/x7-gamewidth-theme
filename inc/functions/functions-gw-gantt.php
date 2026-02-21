<?php
/**
 * Plugin Name: GW Gantt v7.2.3 (Link URL field + Modal Media Metabox)
 * Description: 管理=プロジェクト一覧→カード編集。固定カード/並べ替え/複製/削除/検索/ページング/差分保存。Project=自由入力、Item=候補＋自由入力。フロント=均等スケール、モバイルモーダル＋スライダー。画像にLink URL対応＆投稿用メタボックス追加。
 * Version: 7.2.3
 * Author: you
 */
if (!defined('ABSPATH')) exit;

/* =========================================================
 * 定数: ハンドル名やオプションキー、スラッグ
 *  - SLUG: 管理メニューのページスラッグ
 *  - OPT:  全カード保存用のオプションキー（配列）
 *  - PROJ_OPT: プロジェクト候補リスト保存用
 *  - ハンドル類: wp_enqueue_* で使うハンドル名
 * ========================================================= */
define('GW_GANTT_SLUG',        'genshin-event-schedule');
define('GW_GANTT_OPT',         'gw_event_schedule');   // 全カード配列
define('GW_GANTT_PROJ_OPT',    'gw_event_projects');   // プロジェクト候補配列
define('GW_GANTT_HANDLE_CSS',  'gw-gantt-style');      // フロントCSS
define('GW_GANTT_HANDLE_JS',   'gw-gantt-script');     // フロントJS
define('GW_GANTT_ADMIN_JS',    'gw-event-admin');      // 管理JSハンドル

/* =========================================================
 * Helper: YouTube ID抽出
 *  - ユーザーがID/URL/shorts/embed/watch など色々貼ってもIDだけを返す
 * ========================================================= */
function gw_extract_yt_id($val){
  $val = trim((string)$val);
  if ($val === '') return '';
  if (preg_match('~^[A-Za-z0-9_-]{6,}$~', $val)) return $val; // 既にID
  if (preg_match('~youtu\.be/([A-Za-z0-9_-]{6,})~', $val, $m)) return $m[1];
  if (preg_match('~youtube\.com/(?:watch\?v=|embed/|shorts/)([A-Za-z0-9_-]{6,})~', $val, $m)) return $m[1];
  return $val;
}

/* =========================================================
 * サジェスト（候補）一括取得
 *  - 保存済みカードと保存済みプロジェクト候補をマージ
 *  - Itemの初期静的候補も足す
 * ========================================================= */
function gw_event_get_all(){
  $cards = get_option(GW_GANTT_OPT, []);      if (!is_array($cards)) $cards = [];
  $proj_saved = get_option(GW_GANTT_PROJ_OPT, []); if (!is_array($proj_saved)) $proj_saved = [];

  $proj_from_cards = []; $items_from_cards = [];
  foreach ($cards as $c){
    $p = isset($c['proj']) ? trim((string)$c['proj']) : '';
    $i = isset($c['item']) ? trim((string)$c['item']) : '';
    if ($p !== '') $proj_from_cards[] = $p;
    if ($i !== '') $items_from_cards[] = $i;
  }

  // Itemの静的候補（必要に応じて増やしてOK）
  $item_static = ['quest','story','banner','character','weapon','game','event','other'];

  // プロジェクト候補（保存済み + カード内から抽出）
  $proj_all = array_values(array_unique(array_filter(array_merge($proj_saved, $proj_from_cards))));
  natcasesort($proj_all); $proj_all = array_values($proj_all);

  // Item候補（静的 + カードから抽出）
  $items_all = array_values(array_unique(array_merge($item_static, $items_from_cards)));
  natcasesort($items_all); $items_all = array_values($items_all);

  return [$cards, $proj_all, $items_all];
}

/* =========================================================
 * 管理メニューに「Genshin Event」を追加（トップレベル）
 *  - ルーター関数 gw_event_router が出力を担当
 * ========================================================= */
add_action('admin_menu', function(){
  add_menu_page(
    'Genshin Event',                   // ページタイトル
    'Genshin Event',                   // メニュータイトル
    'manage_options',                  // 権限
    GW_GANTT_SLUG,                     // スラッグ
    'gw_event_router',                 // コールバック
    'dashicons-calendar-alt',          // アイコン
    25                                 // 順序
  );
});

/* =========================================================
 * 管理アセット（管理ページ専用）
 *  - ここはカード編集UIのためのJS/CSS（CSSは軽く見た目揃えるため最小）
 *  - js/gw-event-admin.js はテーマ子→親→プラグイン直下の順で探索
 * ========================================================= */
add_action('admin_enqueue_scripts', function($hook){
  // 対象ページ以外は読み込まない
  if ($hook !== 'toplevel_page_'.GW_GANTT_SLUG) return;

  // WPメディア/並べ替えで必要な依存を読む（CSSは状況により最小）
  wp_enqueue_media();
  wp_enqueue_script('jquery');
  wp_enqueue_script('jquery-ui-sortable');

  // 最小の管理用スタイル（UIの崩れ防止）
  $css = '
  .gw-admin-wrap{max-width:1600px}
  .gw-flx{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
  .gw-card-grid{display:grid;grid-template-columns:repeat(auto-fill,420px);gap:12px}
  .gw-card{border:1px solid #ccd3e0;border-radius:12px;background:#fff;box-shadow:0 2px 10px rgba(0,0,0,.05);width:420px;height:560px;display:flex;flex-direction:column;overflow:hidden}
  .gw-card__head{display:flex;justify-content:space-between;align-items:center;padding:6px 10px;background:#f8faff;border-bottom:1px dashed #dde}
  .gw-card__title{font-weight:700;font-size:14px;margin:0;overflow:hidden;white-space:nowrap;text-overflow:ellipsis}
  .gw-card__handle{cursor:move;opacity:.6}
  .gw-card__body{flex:1 1 auto;overflow:auto;padding:10px;display:grid;gap:8px}
  .gw-row2{display:grid;grid-template-columns:1fr 1fr;gap:8px}
  .gw-input,.gw-textarea{width:100%;box-sizing:border-box;padding:7px 9px;border:1px solid #ccd3e0;border-radius:8px;font-size:13px}
  .gw-textarea{min-height:100px;resize:vertical}
  .gw-thumb{display:flex;gap:8px;align-items:center}
  .gw-thumb-preview img{max-width:100%;margin-top:6px;border:1px solid #dde}
  .gw-card__foot{padding:6px 10px;border-top:1px dashed #dde;display:flex;gap:8px;justify-content:flex-end}
  .gw-btn{border:1px solid #cdd5e0;border-radius:6px;background:#fff;padding:5px 9px;cursor:pointer}
  .gw-btn.is-danger{border-color:#e26b6b;background:#ffecec}
  .gw-placeholder{border:2px dashed #8fa2c9;border-radius:12px;background:#f6f8ff;width:420px;height:560px}
  .gw-chip{border:1px solid #cdd5e0;border-radius:999px;padding:4px 10px;background:#fff}
  .gw-proj-chip{display:flex;align-items:center;gap:8px;border:1px solid #cdd5e0;border-radius:999px;padding:6px 10px;background:#fff}
  ';
  wp_register_style('gw-gantt-admin-inline', false);
  wp_enqueue_style('gw-gantt-admin-inline');
  wp_add_inline_style('gw-gantt-admin-inline', $css);

  // ★ js/gw-event-admin.js を 子→親→プラグイン直下の順で解決
  $rel = 'js/gw-event-admin.js';
  $abs = trailingslashit(get_stylesheet_directory()) . $rel;
  $uri = trailingslashit(get_stylesheet_directory_uri()) . $rel;
  if (!file_exists($abs)) { $abs = trailingslashit(get_template_directory()) . $rel; $uri = trailingslashit(get_template_directory_uri()) . $rel; }
  if (!file_exists($abs)) { $abs = plugin_dir_path(__FILE__) . 'gw-event-admin.js'; $uri = plugins_url('gw-event-admin.js', __FILE__); }

  if (file_exists($abs)) {
    wp_enqueue_script(
      GW_GANTT_ADMIN_JS, $uri,
      ['jquery','jquery-ui-sortable','media-editor','media-views'], // wp.media 依存
      @filemtime($abs) ?: '7.2.3', true
    );
  } else {
    // 見つからない場合は管理画面に警告
    add_action('admin_notices', function(){
      echo '<div class="notice notice-error"><p><strong>gw-event-admin.js が見つかりません。</strong></p></div>';
    });
  }
});



/* =========================================================
 * ルーター: 管理画面の出し分け
 *  - ?project=xxx&cards=1 → カード編集画面
 *  - それ以外 → プロジェクト一覧
 * ========================================================= */
function gw_event_router(){
  $project = isset($_GET['project']) ? sanitize_text_field(wp_unslash($_GET['project'])) : '';
  if ($project !== '' || isset($_GET['cards'])) gw_event_admin_cards($project);
  else gw_event_admin_index();
}

/* =========================================================
 * 保存ハンドラ（非破壊マージ・Link対応）
 *  - 既存UIDは上書き、新規はUID生成
 *  - 削除指定は除外
 *  - Project候補はテキストエリア+カード内から再生成
 * ========================================================= */
add_action('admin_post_gw_gantt_save', 'gw_event_handle_save');
add_action('admin_post_nopriv_gw_gantt_save', 'gw_event_handle_save');
function gw_event_handle_save(){
  if (!current_user_can('manage_options')) wp_die('権限がありません。');
  check_admin_referer('gw_event_save','gw_event_nonce');

  // テキストエリアの候補プロジェクト
  $proj_raw = (string) wp_unslash($_POST['gw_projects'] ?? '');
  $projects_from_text = array_values(array_filter(
    array_map(function($s){ return sanitize_text_field(trim($s)); }, preg_split('~\R+~u', $proj_raw)),
    fn($v)=>$v!==''
  ));

  // 画面遷移の戻り先情報
  $scope        = sanitize_text_field((string)($_POST['gw_scope'] ?? 'all'));
  $scopeProject = sanitize_text_field((string)($_POST['gw_scope_project'] ?? ''));

  // カード入力列（配列）
  $uids   = (array) wp_unslash($_POST['gw_uid']     ?? []);
  $groups = (array) wp_unslash($_POST['gw_group']   ?? []);
  $projs  = (array) wp_unslash($_POST['gw_project'] ?? []);
  $items  = (array) wp_unslash($_POST['gw_item']    ?? []);
  $titles = (array) wp_unslash($_POST['gw_title']   ?? []);
  $starts = (array) wp_unslash($_POST['gw_start']   ?? []);
  $ends   = (array) wp_unslash($_POST['gw_end']     ?? []);
  $descs  = (array) wp_unslash($_POST['gw_desc']    ?? []);
  $thumbs = (array) wp_unslash($_POST['gw_thumb']   ?? []);
  $videos = (array) wp_unslash($_POST['gw_video']   ?? []);
  $links  = (array) wp_unslash($_POST['gw_link']    ?? []); // ★ 追加: 画像クリック先

  // 削除指定（UID配列）
  $deleted = array_map('sanitize_text_field', (array) wp_unslash($_POST['gw_deleted'] ?? []));
  $deleted_set = array_fill_keys($deleted, 1);

  // 行数の最大を採用
  $n = max(count($uids),count($groups),count($projs),count($items),count($titles),count($starts),count($ends),count($descs),count($thumbs),count($videos),count($links)); // ★ Link列も含める
  $posted_by_uid = [];              // 投稿時に来た行をUIDで集約（更新/新規判定用）
  $projects_seen_in_cards = [];     // カード内で使われたプロジェクト名の集合

  // 行ループ
  for ($i=0; $i<$n; $i++){
    $uid   = sanitize_text_field(trim($uids[$i]   ?? ''));
    $group = sanitize_text_field(preg_replace('/\s+/', ' ', trim((string)($groups[$i] ?? ''))));
    $proj  = sanitize_text_field(trim($projs[$i]  ?? ''));
    $item  = sanitize_text_field(trim($items[$i]  ?? ''));
    $title = sanitize_text_field(trim($titles[$i] ?? ''));
    $start = sanitize_text_field(trim($starts[$i] ?? ''));
    $end   = sanitize_text_field(trim($ends[$i]   ?? ''));
    $desc  = sanitize_textarea_field($descs[$i] ?? '');
    $thumb = esc_url_raw($thumbs[$i] ?? '');
    $video = gw_extract_yt_id($videos[$i] ?? '');
    $link  = esc_url_raw($links[$i]  ?? ''); // ★ 追加

    // 完全空行はスキップ
    if ($uid==='' && $group==='' && $proj==='' && $item==='' && $title==='' && $start==='' && $end==='' && $desc==='' && $thumb==='' && $video==='' && $link==='') continue;

    // 期間逆転は入れ替え
    if ($start !== '' && $end !== '' && $end < $start){ $tmp=$start; $start=$end; $end=$tmp; }

    // 新規UID生成
    if ($uid==='') $uid = 'gw'.wp_generate_password(10,false,false);

    // 保存する1行
    $row = compact('uid','group','proj','item','title','start','end','desc','thumb','video');
    $row['link'] = $link; // ★ 追加

    $posted_by_uid[$uid] = $row;
    if ($proj !== '') $projects_seen_in_cards[$proj] = 1;
  }

  // 既存配列とマージ（非破壊）
  $existing = get_option(GW_GANTT_OPT, []); if (!is_array($existing)) $existing = [];
  $out = [];
  foreach ($existing as $ev){
    $uid = (string)($ev['uid'] ?? '');
    if ($uid !== '' && isset($deleted_set[$uid])) continue;                                        // 明示削除
    if ($uid !== '' && isset($posted_by_uid[$uid])) { $out[] = $posted_by_uid[$uid]; unset($posted_by_uid[$uid]); } // 更新
    else { $out[] = $ev; }                                                                         // 未編集は維持
  }
  // 新規の追記
  foreach ($posted_by_uid as $uid => $row){ if (!isset($deleted_set[$uid])) $out[] = $row; }

  // 保存（全カード）
  update_option(GW_GANTT_OPT, array_values($out));

  // プロジェクト候補の再構築（テキストエリア + カード実績）
  $projects = array_values(array_unique(array_merge($projects_from_text, array_keys($projects_seen_in_cards))));
  sort($projects, SORT_NATURAL | SORT_FLAG_CASE);
  update_option(GW_GANTT_PROJ_OPT, $projects);

  // 戻り先（プロジェクト別/全体）に保存件数をクエリ追加してリダイレクト
  $redirect = ($scope === 'project' && $scopeProject!=='')
    ? add_query_arg(['page'=>GW_GANTT_SLUG,'project'=>$scopeProject,'cards'=>1], admin_url('admin.php'))
    : add_query_arg(['page'=>GW_GANTT_SLUG,'cards'=>1], admin_url('admin.php'));
  $redirect = add_query_arg(['saved'=>count($out)], $redirect);
  wp_safe_redirect($redirect); exit;
}

/* =========================================================
 * 管理：プロジェクト一覧画面
 *  - 候補編集テキストエリア
 *  - プロジェクトチップ（件数バッジ）
 * ========================================================= */
function gw_event_admin_index(){
  if (!current_user_can('manage_options')) { echo '<div class="notice notice-error"><p>権限がありません。</p></div>'; return; }

  $events = get_option(GW_GANTT_OPT,[]); if (!is_array($events)) $events=[];
  $proj_all = get_option(GW_GANTT_PROJ_OPT,[]); if (!is_array($proj_all)) $proj_all=[];

  // プロジェクトごとの件数集計
  $count=[]; foreach ($events as $ev){ $p=(string)($ev['proj'] ?? ''); $count[$p] = ($count[$p] ?? 0) + 1; }

  // 検索
  $s = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
  $list = array_values(array_unique(array_merge([''], $proj_all)));
  if ($s!==''){ $list = array_values(array_filter($list, fn($p)=> mb_stripos($p,$s)!==false)); }
  usort($list, function($a,$b) use($count){ $ca=$count[$a]??0; $cb=$count[$b]??0; return $cb<=>$ca ?: strnatcasecmp($a,$b); });

  echo '<div class="wrap gw-admin-wrap">';
  echo '<h1>Genshin Event – Projects</h1>';

  // 検索フォームと「All Cards」への導線
  echo '<form method="get" class="gw-flx" action="'.esc_url(admin_url('admin.php')).'">';
  echo '<input type="hidden" name="page" value="'.esc_attr(GW_GANTT_SLUG).'">';
  echo '<input type="search" name="s" class="regular-text" placeholder="Search project…" value="'.esc_attr($s).'">';
  echo '<button class="button">Search</button> ';
  echo '<a class="gw-btn" href="'.esc_url(admin_url('admin.php?page='.GW_GANTT_SLUG.'&cards=1')).'">All Cards</a>';
  echo '</form>';

  // 候補テキストエリア（ここを更新してもカードは消えない）
  echo '<div class="gw-box" style="margin:10px 0 14px">';
  echo '<h2 style="margin:0 0 8px;font-size:14px">Project List (suggestions)</h2>';
  echo '<form method="post" action="'.esc_url( admin_url('admin-post.php') ).'">';
  echo '<input type="hidden" name="action" value="gw_gantt_save">';
  wp_nonce_field('gw_event_save','gw_event_nonce');
  echo '<input type="hidden" name="gw_scope" value="all">';
  echo '<textarea class="large-text code" name="gw_projects" rows="4" placeholder="1行1プロジェクト名">'.esc_textarea(implode("\n",(array)$proj_all)).'</textarea>';
  echo '<p class="gw-hint">ここは候補リスト。カード内の Project を自由入力→保存で自動追加（ここを書き換えてもカードは消えない）。</p>';
  echo '<p><button class="button button-primary">Save Projects</button></p>';
  echo '</form></div>';

  // プロジェクト一覧（チップ）
  echo '<div id="gw-proj-list" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:8px;">';
  foreach($list as $p){
    $label = ($p===''? '(No project)' : $p);
    $url   = add_query_arg(['page'=>GW_GANTT_SLUG,'project'=>$p,'cards'=>1], admin_url('admin.php'));
    $cnt   = intval($count[$p] ?? 0);
    echo '<a class="gw-proj-chip" href="'.esc_url($url).'"><strong style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:70%;">'.esc_html($label).'</strong><span style="margin-left:auto;">'.$cnt.'</span></a>';
  }
  if (empty($list)) echo '<p>（候補がありません）</p>';
  echo '</div></div>';
}

/* =========================================================
 * 管理：カード編集画面（プロジェクト別/全体）
 *  - 固定カード 420×560
 *  - 並べ替え、複製、削除
 *  - Link URL 追加（画像クリック先）
 * ========================================================= */
function gw_event_admin_cards($project=''){
  if (!current_user_can('manage_options')) { echo '<div class="notice notice-error"><p>権限がありません。</p></div>'; return; }

  // 保存直後のメッセージ
  $saved = isset($_GET['saved']) ? intval($_GET['saved']) : -1;
  if ($saved >= 0) echo '<div class="notice notice-success is-dismissible"><p>保存しました（全体 '.count(get_option(GW_GANTT_OPT,[])).' 件）。</p></div>';

  // 全データ + 候補リスト
  list($events, $proj_all, $items_all) = gw_event_get_all();

  // 絞り込み/ページング
  $s = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
  $paged = max(1, intval($_GET['paged'] ?? 1));
  $per   = 30;

  // UID/プロジェクト空欠損の補正
  foreach ($events as &$ev){
    if (empty($ev['uid'])) $ev['uid']='gw'.wp_generate_password(10,false,false);
    if (!isset($ev['proj'])) $ev['proj']='';
  } unset($ev);

  $scope = ($project!=='') ? 'project' : 'all';

  // フィルタリング（プロジェクト一致 + キーワード）
  $filtered = array_values(array_filter($events, function($ev) use ($project, $s){
    if ($project!=='' && (string)($ev['proj'] ?? '') !== $project) return false;
    if ($s!==''){
      $hay = implode(' ', [
        (string)($ev['title']??''),(string)($ev['group']??''),(string)($ev['desc']??''),
        (string)($ev['item']??''),(string)($ev['proj']??'')
      ]);
      if (mb_stripos($hay,$s)===false) return false;
    }
    return true;
  }));

  // ページング
  $total=count($filtered); $pages=max(1,(int)ceil($total/$per)); $paged=min($paged,$pages);
  $slice=array_slice($filtered, ($paged-1)*$per, $per);

  // 出力開始
  echo '<div class="wrap gw-admin-wrap">';
  echo '<h1>'.($scope==='project' ? 'Project: '.($project===''?'(No project)':esc_html($project)) : 'All Cards').'</h1>';

  // 戻る/検索/件数
  echo '<p class="gw-flx">';
  echo '<a class="gw-btn" href="'.esc_url(admin_url('admin.php?page='.GW_GANTT_SLUG)).'">← Back to Projects</a>';
  echo '<form method="get" class="gw-flx" action="'.esc_url(admin_url('admin.php')).'">';
  echo '<input type="hidden" name="page" value="'.esc_attr(GW_GANTT_SLUG).'"><input type="hidden" name="cards" value="1">';
  if($scope==='project') echo '<input type="hidden" name="project" value="'.esc_attr($project).'">';
  echo '<input type="text" name="s" class="regular-text" placeholder="Search title/group/desc…" value="'.esc_attr($s).'">';
  echo '<button class="button">Search</button></form>';
  echo '<span class="desc">Showing '.($total?((($paged-1)*$per+1).'–'.min($total,$paged*$per)):'0').' / '.$total.'</span>';
  echo '</p>';

  // 保存フォーム開始
  echo '<form method="post" action="'.esc_url( admin_url('admin-post.php') ).'">';
  echo '<input type="hidden" name="action" value="gw_gantt_save">'; wp_nonce_field('gw_event_save','gw_event_nonce');
  echo '<input type="hidden" name="gw_scope" value="'.esc_attr($scope).'"><input type="hidden" name="gw_scope_project" value="'.esc_attr($project).'">';
  echo '<div id="gw-deleted-container"></div>'; // 削除UID用

  // 候補テキストエリア
  echo '<div class="gw-box" style="margin:8px 0 12px"><h2 style="margin:0 0 8px;font-size:14px">Project List (suggestions)</h2>';
  echo '<textarea class="large-text code" name="gw_projects" rows="3" placeholder="1行に1プロジェクト名">'.esc_textarea(implode("\n",(array)$proj_all)).'</textarea>';
  echo '<p class="gw-hint">Project は自由入力＋datalist候補。ここを更新してもカードは消えません。</p></div>';

  // ツールバー
  echo '<div class="gw-toolbar-admin"><button type="button" class="gw-btn" id="gw-add-card">+ Add Card</button>';
  echo '<span class="desc">Cards are fixed size (420×560). Drag handle to reorder.</span>';
  echo '<button type="submit" class="gw-btn">💾 Save</button></div>';

  // datalist（候補）
  echo '<datalist id="gw-proj-list">'; foreach((array)$proj_all as $p){ echo '<option value="'.esc_attr($p).'">'; } echo '</datalist>';
  echo '<datalist id="gw-item-list">'; foreach((array)$items_all as $it){ echo '<option value="'.esc_attr($it).'">'; } echo '</datalist>';

  // 初期カード1枚（空）を用意（該当なし時）
  echo '<div class="gw-card-grid" id="gw-card-grid" data-current-project="'.esc_attr($project).'">';
  if(empty($slice)) $slice=[['uid'=>'','group'=>'','proj'=>$project,'item'=>'','title'=>'','start'=>'','end'=>'','desc'=>'','thumb'=>'','video'=>'','link'=>'']];

  // カード描画
  foreach($slice as $ev){
    $uid     = esc_attr($ev['uid']);
    $group   = esc_attr($ev['group'] ?? '');
    $projval = esc_attr($ev['proj']  ?? '');
    $item    = esc_attr($ev['item']  ?? '');
    $title   = esc_attr($ev['title'] ?? '');
    $start   = esc_attr($ev['start'] ?? '');
    $end     = esc_attr($ev['end']   ?? '');
    $thumb   = esc_url($ev['thumb']  ?? '');
    $video   = esc_attr($ev['video'] ?? '');
    $link    = esc_url($ev['link']  ?? ''); // ★ 追加: 画像の遷移先URL

    echo '<div class="gw-card" data-uid="'.$uid.'"><div class="gw-card__head">';
    echo '<h3 class="gw-card__title">'.esc_html($ev['title']?:'Event').'</h3><span class="dashicons dashicons-move gw-card__handle" title="Drag to sort"></span></div>';
    echo '<div class="gw-card__body"><input type="hidden" name="gw_uid[]" value="'.$uid.'">';

    echo '<div class="gw-row2"><input class="gw-input" type="text" name="gw_group[]" value="'.$group.'" placeholder="Group (Phase etc.)">';
    echo '<input class="gw-input" type="text" name="gw_project[]" value="'.$projval.'" list="gw-proj-list" placeholder="Project (free)"></div>';

    echo '<div class="gw-row2"><input class="gw-input gw-item-input" type="text" name="gw_item[]" value="'.$item.'" list="gw-item-list" placeholder="Item type (free)">';
    echo '<input class="gw-input gw-title-input" type="text" name="gw_title[]" value="'.$title.'" placeholder="Title"></div>';

    // Itemサジェスト（クリックでitemに挿入）
    echo '<div class="gw-suggests" aria-label="Itemサジェスト" style="display:flex;flex-wrap:wrap;gap:6px;padding:6px;border:1px dashed #dde;border-radius:8px;background:#f9fbff">';
    foreach($items_all as $it){ echo '<button type="button" class="gw-chip gw-btn" data-insert="'.esc_attr($it).'" style="border-radius:999px;">'.esc_html($it).'</button>'; }
    echo '</div>';

    echo '<div class="gw-row2"><input class="gw-input" type="date" name="gw_start[]" value="'.$start.'">';
    echo '<input class="gw-input" type="date" name="gw_end[]" value="'.$end.'"></div>';

    echo '<textarea class="gw-textarea" name="gw_desc[]" placeholder="Notes / Description">'.esc_textarea($ev['desc'] ?? '').'</textarea>';

    // サムネURL／メディアピック
    echo '<div class="gw-thumb"><input class="gw-input gw-thumb-url" type="url" name="gw_thumb[]" value="'.$thumb.'" placeholder="Thumbnail URL (https://...)">';
    echo '<button type="button" class="gw-btn gw-thumb-pick">Select</button><button type="button" class="gw-btn gw-thumb-clear">Clear</button></div>';
    echo '<div class="gw-thumb-preview">'.($thumb?'<img src="'.$thumb.'" alt="">':'').'</div>';

    // ★ Link URL（画像クリックで遷移させたいURL）— 空なら無効
    echo '<input class="gw-input" type="url" name="gw_link[]" value="'.$link.'" placeholder="Link URL (画像クリック先・空なら無効)">';

    // YouTube（ID/URLどちらでも可、保存時にIDへ正規化）
    echo '<input class="gw-input" type="text" name="gw_video[]" value="'.$video.'" placeholder="YouTube ID or URL"></div>';

    echo '<div class="gw-card__foot"><button type="button" class="gw-btn gw-dup">複製 Duplicate</button>';
    echo '<button type="button" class="gw-btn is-danger gw-del">削除 Delete</button></div></div>';
  }
  echo '</div>';

  // 新規カード用テンプレート（JSで複製）
  ?>
  <script type="text/template" id="gw-card-template">
    <div class="gw-card">
      <div class="gw-card__head">
        <h3 class="gw-card__title">New Event</h3>
        <span class="dashicons dashicons-move gw-card__handle" title="Drag to sort"></span>
      </div>
      <div class="gw-card__body">
        <input type="hidden" name="gw_uid[]" value="">
        <div class="gw-row2">
          <input class="gw-input" type="text" name="gw_group[]"   placeholder="Group (Phase etc.)">
          <input class="gw-input" type="text" name="gw_project[]" list="gw-proj-list" placeholder="Project (free)">
        </div>
        <div class="gw-row2">
          <input class="gw-input gw-item-input" type="text" name="gw_item[]" list="gw-item-list" placeholder="Item type (free)">
          <input class="gw-input gw-title-input" type="text" name="gw_title[]"  placeholder="Title">
        </div>
        <div class="gw-row2">
          <input class="gw-input" type="date" name="gw_start[]">
          <input class="gw-input" type="date" name="gw_end[]">
        </div>
        <textarea class="gw-textarea" name="gw_desc[]" placeholder="Notes / Description"></textarea>
        <div class="gw-thumb">
          <input class="gw-input gw-thumb-url" type="url" name="gw_thumb[]" placeholder="Thumbnail URL (https://...)">
          <button type="button" class="gw-btn gw-thumb-pick">Select</button>
          <button type="button" class="gw-btn gw-thumb-clear">Clear</button>
        </div>
        <div class="gw-thumb-preview"></div>

        <!-- ★ Link URL 追加（画像クリック遷移先） -->
        <input class="gw-input" type="url" name="gw_link[]" placeholder="Link URL (画像クリック先・空なら無効)">

        <input class="gw-input" type="text" name="gw_video[]" placeholder="YouTube ID or URL">
      </div>
      <div class="gw-card__foot">
        <button type="button" class="gw-btn gw-dup">複製 Duplicate</button>
        <button type="button" class="gw-btn is-danger gw-del">削除 Delete</button>
      </div>
    </div>
  </script>

  <!-- 削除ボタンはここで hidden を積む。管理JSでも処理するが重複は避けるようガード -->
  <script>
  (function(){
    document.addEventListener("click", (e)=>{
      const b = e.target.closest(".gw-chip[data-insert]");
      if(b){
        const card = b.closest(".gw-card");
        const input = card && card.querySelector(".gw-item-input");
        if(input){ input.value = b.getAttribute("data-insert"); input.dispatchEvent(new Event("change")); }
        return;
      }
      const del = e.target.closest(".gw-del");
      if(del){
        const card = del.closest(".gw-card");
        const uidEl = card && card.querySelector("input[name='gw_uid[]']");
        const uid = uidEl ? uidEl.value.trim() : "";
        if(uid){
          const wrap = document.getElementById("gw-deleted-container");
          // ★ 同じUIDを重複追加しない
          if(!wrap.querySelector('input[name="gw_deleted[]"][value="'+uid+'"]')){
            const hid = document.createElement("input");
            hid.type="hidden"; hid.name="gw_deleted[]"; hid.value=uid;
            wrap.appendChild(hid);
          }
        }
        card.remove(); e.preventDefault();
      }
    });
  })();
  </script>
  <?php

  // ページャ
  echo '<div class="gw-pager">';
  for($i=1;$i<=$pages;$i++){
    $args = ['page'=>GW_GANTT_SLUG,'cards'=>1,'paged'=>$i] + ($project!==''?['project'=>$project]:[]) + ($s!==''?['s'=>$s]:[]);
    $url = add_query_arg($args, admin_url('admin.php'));
    echo $i==$paged ? '<span class="is-current">'.$i.'</span>' : '<a href="'.esc_url($url).'">'.$i.'</a>';
  }
  echo '</div><p style="margin:12px 0 0"><button type="submit" class="button button-primary">Save</button></p></form></div>';
}

/* =========================================================
 * AJAX(JSON) フロント用
 *  - 期間/必須が欠ける行は除外
 *  - タイムスタンプも一緒に返す（ミリ秒）
 * ========================================================= */
add_action('wp_ajax_gw_events','gw_events_json');
add_action('wp_ajax_nopriv_gw_events','gw_events_json');
function gw_events_json(){
  $events = get_option(GW_GANTT_OPT,[]); $tz = wp_timezone();
  $out = []; $seen = [];

  foreach ($events as $ev){
    $title = trim($ev['title'] ?? ''); $start = trim($ev['start'] ?? ''); $end = trim($ev['end'] ?? '');
    if ($title==='' || $start==='' || $end==='') continue; // 必須

    try {
      $sdt = new DateTimeImmutable($start.' 00:00:00', $tz);
      $edt = new DateTimeImmutable($end.' 23:59:59', $tz);
    } catch (Exception $e) {
      continue;
    }

    $row = [
      'uid'      => (string)($ev['uid'] ?? ''),
      'project'  => (string)($ev['proj'] ?? ''),
      'group'    => (string)($ev['group'] ?? 'Unspecified'),
      'item'     => (string)($ev['item']  ?? ''),
      'title'    => $title,
      'content'  => (string)($ev['desc']  ?? ''),
      'thumb'    => (string)($ev['thumb'] ?? ''),
      'video'    => (string)($ev['video'] ?? ''),
      'link'     => (string)($ev['link']  ?? ''), // ★ Linkも返す
      'start'    => $sdt->format('Y-m-d'),
      'end'      => $edt->format('Y-m-d'),
      'start_ts' => $sdt->getTimestamp() * 1000,
      'end_ts'   => $edt->getTimestamp() * 1000 + 999,
    ];

    // タイトル+グループ+期間で重複排除
    $key = strtolower($row['title'])."|".strtolower($row['group'])."|".$row['start_ts']."|".$row['end_ts'];
    if(isset($seen[$key])) continue; $seen[$key]=1; $out[]=$row;
  }

  header('X-GW-GANTT-Count: '.count($out));
  wp_send_json($out);
}

/* =========================================================
 * ショートコード [gw_gantt]
 *  - ガントエリア+モーダルHTMLのみ出力
 *  - レンダリングは gw-gantt.js が担当
 * ========================================================= */
add_shortcode('gw_gantt', function(){
  ob_start(); ?>
  <div class="gantt-wrapper">
    <div class="gw-toolbar">
      <button type="button" class="gw-nav" data-nav="prev">◀ Prev</button>
      <button type="button" class="gw-nav" data-nav="today">Today</button>
      <button type="button" class="gw-nav" data-nav="next">Next ▶</button>
      <select class="gw-month-select" aria-label="Month"></select>
    </div>
    <div id="gw-gantt">
      <div class="gw-scale" id="gw-scale"></div>
      <div class="gw-rows"  id="gw-rows"></div>
    </div>

    <!-- モーダル -->
    <div id="eventModal" class="gw-modal" aria-hidden="true">
      <div class="gw-modal__overlay" data-close-modal></div>
      <div class="gw-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="eventModalLabel">
        <button class="gw-modal__close" type="button" aria-label="Close" data-close-modal>&times;</button>
        <h3 id="eventModalLabel" class="gw-modal__title"></h3>
        <!-- 画像/動画置き場（単体 or スライダー） -->
        <div id="gw-media" class="gw-media"></div>
        <div class="gw-media-slider" id="gw-media-slider" hidden>
          <div class="gw-media-track" id="gw-media-track"></div>
          <button class="gw-media-prev gw-media-nav" type="button" aria-label="Prev">‹</button>
          <button class="gw-media-next gw-media-nav" type="button" aria-label="Next">›</button>
          <div class="gw-media-dots" id="gw-media-dots"></div>
        </div>
        <div class="gw-meta">
          <div class="gw-meta__row"><strong>Duration</strong> <span id="eventDateRange"></span></div>
          <div class="gw-meta__row"><strong>Status</strong> <span id="eventStatus"></span> <span id="eventRemain" class="gw-remain"></span></div>
          <div class="gw-meta__row"><strong>Description</strong></div>
          <div id="eventDetails" class="gw-modal__content"></div>
          <div class="gw-meta__row gw-clock"><strong>Now</strong> <span id="gw-clock-local"></span> <span id="gw-clock-utc"></span></div>
        </div>
      </div>
    </div>
  </div>
  <?php return ob_get_clean();
});

/* =========================================================
 * ▼▼ 投稿側：モーダル用 メディア（画像+リンク）メタボックス ▼▼
 *  対象: post / page / genshin_updated
 *  - 画像: メディア選択 or 直接URL
 *  - リンク: 内部リンクピッカー（wplink）対応
 *  - _blank で開く指定
 *  - フロントでは gw_get_modal_media / gw_print_modal_media を利用可能
 * ========================================================= */

// メタキー定数
if (!defined('GW_MODAL_META_IMG_ID'))     define('GW_MODAL_META_IMG_ID',     '_gw_modal_img_id');
if (!defined('GW_MODAL_META_IMG_URL'))    define('GW_MODAL_META_IMG_URL',    '_gw_modal_img_url');
if (!defined('GW_MODAL_META_LINK_URL'))   define('GW_MODAL_META_LINK_URL',   '_gw_modal_link_url');
if (!defined('GW_MODAL_META_LINK_BLANK')) define('GW_MODAL_META_LINK_BLANK', '_gw_modal_link_blank');

// メタボックス追加
add_action('add_meta_boxes', function(){
  $types = ['post','page','genshin_updated'];
  foreach($types as $pt){
    add_meta_box('gw_modal_media','GW: モーダル用メディア（画像＋リンク）','gw_modal_media_box_cb',$pt,'side','default');
  }
});

// メタボックスHTML
function gw_modal_media_box_cb($post){
  wp_nonce_field('gw_modal_media_save','gw_modal_media_nonce');

  $img_id   = intval(get_post_meta($post->ID, GW_MODAL_META_IMG_ID, true));
  $img_url  = (string)get_post_meta($post->ID, GW_MODAL_META_IMG_URL, true);
  if(!$img_url && $img_id){ $img_url = wp_get_attachment_image_url($img_id, 'full') ?: ''; }

  $link_url = (string)get_post_meta($post->ID, GW_MODAL_META_LINK_URL, true);
  $blank    = (string)get_post_meta($post->ID, GW_MODAL_META_LINK_BLANK, true) === '1';

  echo '<div class="gwmm-wrap">';
  echo '<p><label><strong>画像</strong></label><br>';
  echo '<input type="hidden" id="gwmm_img_id" name="gwmm_img_id" value="'.esc_attr($img_id).'">';
  echo '<input type="url" id="gwmm_img_url" name="gwmm_img_url" class="widefat" placeholder="https://..." value="'.esc_attr($img_url).'">';
  echo '<button type="button" class="button" id="gwmm_pick_img" style="margin-top:6px">メディアから選択</button> ';
  echo '<button type="button" class="button" id="gwmm_clear_img" style="margin-top:6px">クリア</button></p>';
  echo '<div id="gwmm_preview" style="margin-top:8px">'.($img_url?('<img src="'.esc_url($img_url).'" style="max-width:100%;height:auto;border:1px solid #ddd">'):'<em>プレビューなし</em>').'</div>';

  echo '<hr>';
  echo '<p><label><strong>リンクURL</strong></label><br>';
  echo '<input type="url" id="gwmm_link_url" name="gwmm_link_url" class="widefat" placeholder="https://... または内部リンク" value="'.esc_attr($link_url).'">';
  echo '<button type="button" class="button" id="gwmm_pick_link" style="margin-top:6px">内部リンクを選択</button> ';
  echo '<button type="button" class="button" id="gwmm_clear_link" style="margin-top:6px">クリア</button></p>';

  echo '<p><label><input type="checkbox" name="gwmm_link_blank" value="1" '.checked($blank,true,false).'> 新しいタブで開く (_blank)</label></p>';
  echo '</div>';
}

// 保存処理
add_action('save_post', function($post_id){
  if (!isset($_POST['gw_modal_media_nonce']) || !wp_verify_nonce($_POST['gw_modal_media_nonce'], 'gw_modal_media_save')) return;
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
  if (wp_is_post_revision($post_id)) return;
  if (!current_user_can('edit_post', $post_id)) return;

  $img_id   = isset($_POST['gwmm_img_id'])   ? intval($_POST['gwmm_img_id']) : 0;
  $img_url  = isset($_POST['gwmm_img_url'])  ? esc_url_raw((string)$_POST['gwmm_img_url']) : '';
  $link_url = isset($_POST['gwmm_link_url']) ? esc_url_raw((string)$_POST['gwmm_link_url']) : '';
  $blank    = !empty($_POST['gwmm_link_blank']) ? '1' : '';

  if ($img_id)  update_post_meta($post_id, GW_MODAL_META_IMG_ID, $img_id);  else delete_post_meta($post_id, GW_MODAL_META_IMG_ID);
  if ($img_url) update_post_meta($post_id, GW_MODAL_META_IMG_URL, $img_url); else delete_post_meta($post_id, GW_MODAL_META_IMG_URL);
  if ($link_url)update_post_meta($post_id, GW_MODAL_META_LINK_URL, $link_url); else delete_post_meta($post_id, GW_MODAL_META_LINK_URL);
  if ($blank)   update_post_meta($post_id, GW_MODAL_META_LINK_BLANK, '1');   else delete_post_meta($post_id, GW_MODAL_META_LINK_BLANK);
});

// 管理画面JS（メディアピッカー + wplink）
add_action('admin_enqueue_scripts', function($hook){
  if (!in_array($hook, ['post.php','post-new.php'], true)) return;
  $screen = function_exists('get_current_screen') ? get_current_screen() : null;
  if (!$screen || !in_array($screen->post_type, ['post','page','genshin_updated'], true)) return;

  wp_enqueue_media();
  wp_enqueue_script('wplink');
  wp_enqueue_style('wp-link');

  // インラインで最小ロジックを注入（依存は core の wplink / wp.media）
  wp_add_inline_script('jquery', <<<'JS'
jQuery(function($){
  // 画像選択（wp.media）
  var frame;
  $('#gwmm_pick_img').on('click', function(e){
    e.preventDefault();
    if(frame){ frame.open(); return; }
    frame = wp.media({
      title: 'モーダル用画像を選択',
      library: { type: 'image' },
      button: { text: 'この画像を使用' },
      multiple: false
    });
    frame.on('select', function(){
      var sel = frame.state().get('selection').first().toJSON();
      $('#gwmm_img_id').val(sel.id||'');
      $('#gwmm_img_url').val(sel.url||'').trigger('change');
      $('#gwmm_preview').html(sel.url ? '<img src="'+sel.url+'" style="max-width:100%;height:auto;border:1px solid #ddd">' : '<em>プレビューなし</em>');
    });
    frame.open();
  });
  $('#gwmm_clear_img').on('click', function(){
    $('#gwmm_img_id').val(''); $('#gwmm_img_url').val('');
    $('#gwmm_preview').html('<em>プレビューなし</em>');
  });

  // 内部リンクピッカー（wplink）
  function openLinkPicker(input){
    if(!window.wp || !window.wpLink || !window.wpLink.open){ alert('内部リンクピッカーが利用できません。手入力してください。'); return; }
    var $temp = $('<a href="'+(input.value||'')+'"></a>').appendTo(document.body);
    wpLink.open($temp[0]);
    $(document).off('click.gwmm','#wp-link-submit').on('click.gwmm','#wp-link-submit',function(ev){
      ev.preventDefault();
      var attrs = wpLink.getAttrs();
      input.value = attrs.href || '';
      wpLink.close();
      $temp.remove();
    });
    $(document).off('click.gwmm','#wp-link-cancel').on('click.gwmm','#wp-link-cancel',function(){
      $temp.remove();
    });
  }
  $('#gwmm_pick_link').on('click', function(e){
    e.preventDefault();
    var input = document.getElementById('gwmm_link_url');
    openLinkPicker(input);
  });
  $('#gwmm_clear_link').on('click', function(){
    $('#gwmm_link_url').val('');
  });
});
JS
);
});

// （オプション）テーマで使えるヘルパ：配列取得
function gw_get_modal_media($post_id){
  $img_id   = intval(get_post_meta($post_id, GW_MODAL_META_IMG_ID, true));
  $img_url  = (string)get_post_meta($post_id, GW_MODAL_META_IMG_URL, true);
  if(!$img_url && $img_id){ $img_url = wp_get_attachment_image_url($img_id,'full') ?: ''; }
  $link_url = (string)get_post_meta($post_id, GW_MODAL_META_LINK_URL, true);
  $blank    = (string)get_post_meta($post_id, GW_MODAL_META_LINK_BLANK, true)==='1';
  return ['img_id'=>$img_id,'img_url'=>$img_url,'link_url'=>$link_url,'blank'=>$blank];
}

// （オプション）テーマで使えるヘルパ：即時出力
function gw_print_modal_media($post_id){
  $m = gw_get_modal_media($post_id);
  if(!$m['img_url']) return;
  $img = '<img src="'.esc_url($m['img_url']).'" alt="" loading="lazy">';
  if($m['link_url']){
    $target = $m['blank'] ? ' target="_blank" rel="noopener"' : '';
    echo '<a href="'.esc_url($m['link_url']).'"'.$target.'>'.$img.'</a>';
  }else{
    echo $img;
  }
}