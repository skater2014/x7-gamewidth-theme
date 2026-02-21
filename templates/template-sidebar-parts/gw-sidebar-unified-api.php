<?php
/**
 * GW Sidebar Unified REST API
 *
 * 目的：
 * - sidebar-unified.php がやっている「文脈に応じたサイドバー要素」を
 *   React/Next から再描画できるように JSON で返す。
 *
 * エンドポイント：
 * - /wp-json/gw/v1/sidebar-unified
 *
 * 受け取れる主なクエリ：
 * - cats=genshin-impact,tekken7 (カテゴリslug CSV)
 * - post_types=post,genshin_updated (投稿タイプ CSV)
 * - show_materials=1|0
 * - allow_movies_fallback=1|0
 * - featured_post_id=123
 * - tagcloud_mode=category|post|tax （※JSON側では主に scope の作り方の意図）
 * - scope_post_id=123
 * - scope_taxonomy=post_tag
 * - scope_tax_terms=xxx,yyy
 * - per_popular=3 / per_recent=3 / per_materials=5 / per_movies=5 / per_tagcloud=60
 * - materials_cat=material（Materials 用カテゴリslug）
 *
 * “自動推測（簡易）”：
 * - auto=1&url=/genshin-impact/some-slug
 *   → url_to_postid などで post_id / category / tag / tax を “できる範囲で” 推測して args を作る
 *   （WP側テンプレの完全再現ではなくベストエフォート）
 */

if (!defined('ABSPATH')) exit;

add_action('rest_api_init', function () {
  register_rest_route('gw/v1', '/sidebar-unified', [
    'methods'  => 'GET',
    'permission_callback' => '__return_true',
    'args' => [
      'cats' => ['required' => false, 'sanitize_callback' => 'sanitize_text_field'],
      'post_types' => ['required' => false, 'sanitize_callback' => 'sanitize_text_field'],
      'show_materials' => ['required' => false, 'sanitize_callback' => 'absint'],
      'allow_movies_fallback' => ['required' => false, 'sanitize_callback' => 'absint'],
      'featured_post_id' => ['required' => false, 'sanitize_callback' => 'absint'],
      'tagcloud_mode' => ['required' => false, 'sanitize_callback' => 'sanitize_text_field'],

      // scope（TagCloud の文脈固定）
      'scope_post_id' => ['required' => false, 'sanitize_callback' => 'absint'],
      'scope_taxonomy' => ['required' => false, 'sanitize_callback' => 'sanitize_key'],
      'scope_tax_field' => ['required' => false, 'sanitize_callback' => 'sanitize_key'],
      'scope_tax_terms' => ['required' => false, 'sanitize_callback' => 'sanitize_text_field'],

      // 取得件数
      'per_popular' => ['required' => false, 'sanitize_callback' => 'absint'],
      'per_recent'  => ['required' => false, 'sanitize_callback' => 'absint'],
      'per_materials' => ['required' => false, 'sanitize_callback' => 'absint'],
      'per_movies' => ['required' => false, 'sanitize_callback' => 'absint'],
      'per_tagcloud' => ['required' => false, 'sanitize_callback' => 'absint'],

      'materials_cat' => ['required' => false, 'sanitize_callback' => 'sanitize_title'],

      // 自動推測
      'auto' => ['required' => false, 'sanitize_callback' => 'absint'],
      'url'  => ['required' => false, 'sanitize_callback' => 'esc_url_raw'],

      // debug
      'debug' => ['required' => false, 'sanitize_callback' => 'absint'],
    ],
    'callback' => 'gw_rest_sidebar_unified',
  ]);
});

/** CSV slug を配列に */
function gw_sb_csv_slugs($csv) {
  $csv = (string)$csv;
  if ($csv === '') return [];
  $arr = array_map('trim', explode(',', $csv));
  $arr = array_filter($arr, function($s){ return $s !== ''; });
  $arr = array_map('sanitize_title', $arr);
  return array_values(array_unique($arr));
}

/** CSV post_type を配列に（存在チェック付き） */
function gw_sb_csv_post_types($csv) {
  $csv = (string)$csv;
  if ($csv === '') return ['post'];
  $arr = array_map('trim', explode(',', $csv));
  $arr = array_filter($arr, function($s){ return $s !== ''; });
  $arr = array_map('sanitize_key', $arr);

  $valid = [];
  foreach ($arr as $pt) {
    if (post_type_exists($pt)) $valid[] = $pt;
  }
  $valid = array_values(array_unique($valid));
  return !empty($valid) ? $valid : ['post'];
}

/** post_types を WP_Query 引数に（1件なら文字列） */
function gw_sb_pt_arg($pts) {
  $pts = array_values(array_filter((array)$pts));
  if (empty($pts)) $pts = ['post'];
  return (count($pts) === 1) ? $pts[0] : $pts;
}

/** cats（カテゴリslug）を tax_query にマージ */
function gw_sb_merge_cat_tax_query(array $base, array $cats) {
  $cats = array_values(array_filter((array)$cats));
  if (empty($cats)) return $base;

  $tax_query = $base['tax_query'] ?? [];
  $tax_query[] = [
    'taxonomy' => 'category',
    'field'    => 'slug',
    'terms'    => array_map('sanitize_title', $cats),
    'operator' => 'IN',
  ];
  $base['tax_query'] = $tax_query;
  return $base;
}

/** PostLite 生成（React 側がそのまま描画できる形） */
function gw_sb_post_lite($post_id, $with_video = false) {
  $post_id = (int)$post_id;
  $p = get_post($post_id);
  if (!$p || $p->post_status !== 'publish') return null;

  $thumb = get_the_post_thumbnail_url($post_id, 'medium');

  $lite = [
    'id' => $post_id,
    'title' => get_the_title($post_id),
    'link' => get_permalink($post_id),
    'date' => get_post_time('c', true, $post_id),
    'thumb' => $thumb ? $thumb : '',
    'comment_count' => (int)get_comments_number($post_id),
    'post_type' => $p->post_type,
  ];

  // Moviesだけに付けたいので、必要なときだけ video を付与
  if ($with_video && function_exists('gw_get_video_type_id')) {
    list($type, $video_id) = gw_get_video_type_id($post_id);
    $type = strtolower((string)$type);
    $video_id = trim((string)$video_id);

    if (($type === 'youtube' || $type === 'vimeo') && $video_id) {
      $lite['video'] = ['type' => $type, 'video_id' => $video_id];
    }
  }

  return $lite;
}



/** featured_post_id が文脈に合うか（sidebar-unified.php の sb_featured_matches_scope 相当） */
function gw_sb_featured_matches_scope($post_id, $post_types = ['post'], $cats = []) {
  $p = get_post($post_id);
  if (!$p || $p->post_status !== 'publish') return false;

  $post_types = array_values(array_filter((array)$post_types));
  if (empty($post_types)) $post_types = ['post'];
  if (!in_array($p->post_type, $post_types, true)) return false;

  $cats = array_values(array_filter((array)$cats));
  if (!empty($cats)) {
    foreach ($cats as $slug) {
      if (has_category($slug, $post_id)) return true;
    }
    return false;
  }
  return true;
}

/** “動画っぽい投稿”判定（template の sb_is_video_post 相当） */
function gw_sb_is_video_post($post_id) {
  $post_id = (int)$post_id;

  if (function_exists('gw_has_video') && gw_has_video($post_id)) return true;
  if (function_exists('has_post_format') && has_post_format('video', $post_id)) return true;

  $content = (string)get_post_field('post_content', $post_id);
  if (stripos($content, '[video') !== false) return true;
  if (preg_match('~https?://(?:www\.)?(youtube\.com|youtu\.be|vimeo\.com|twitch\.tv)/~i', $content)) return true;
  if (stripos($content, '<iframe') !== false) return true;

  return false;
}

/**
 * Recent Movies（post_types + cats）から収集
 * - まず新着30件（scope内）を取って動画判定して limit 件集める
 */
/**
 * Recent Movies（post_types + cats）から収集
 * - 新着を多めに見て、動画判定に通ったものから limit 件集める
 */
function gw_sb_collect_recent_movies($post_types, $cats, $limit = 5) {
  $post_types = array_values(array_filter((array)$post_types));
  if (empty($post_types)) $post_types = ['post'];
  $cats = array_values(array_filter((array)$cats));

  // ✅ 探索件数（30固定だと足りないことが多い）
  $scan = max(120, (int)$limit * 30); // limit=5 → 150件

  $qargs = [
    'post_type'           => gw_sb_pt_arg($post_types),
    'post_status'         => 'publish',
    'posts_per_page'      => $scan,
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
    'orderby'             => 'date',
    'order'               => 'DESC',
    'fields'              => 'ids',
  ];
  if (!empty($cats)) $qargs = gw_sb_merge_cat_tax_query($qargs, $cats);

  $q = new WP_Query($qargs);

  $items = [];
  foreach ((array)($q->posts ?? []) as $pid) {
    if (gw_sb_is_video_post($pid)) {
      // ✅ Moviesだけ video を付ける
      $lite = gw_sb_post_lite($pid, true);
      if ($lite) $items[] = $lite;
      if (count($items) >= $limit) break;
    }
  }
  wp_reset_postdata();

  // React で扱いやすいように featured + items に分ける
  $featured = null;
  if (!empty($items)) {
    $featured = array_shift($items);
  }

  return [
    'featured' => $featured,
    'items' => array_values($items),
  ];
}


/**
 * TagCloud：記事別 / cats別 / tax別 / CPT別 で “タグ(term)の配列” を返す
 * ※テンプレの sb_render_tag_cloud_scoped を “HTMLじゃなくJSON” にしたもの
 */
function gw_sb_tagcloud_terms_scoped($post_types, $cats, $scope, $number = 60, $allow_global_fallback = false) {
  $post_types = array_values(array_filter((array)$post_types));
  if (empty($post_types)) $post_types = ['post'];
  $cats = array_values(array_filter((array)$cats));

  $post_id = (int)($scope['post_id'] ?? 0);
  $tax     = $scope['tax'] ?? null;

  // A) 記事別：その記事に付いたタグだけ
  if ($post_id > 0) {
    $tag_ids = wp_get_object_terms($post_id, 'post_tag', ['fields' => 'ids']);
    $tag_ids = array_unique(array_filter((array)$tag_ids));

    if (!empty($tag_ids)) {
      $terms = get_terms([
        'taxonomy' => 'post_tag',
        'include'  => $tag_ids,
        'hide_empty' => true,
        'number' => $number,
        'orderby' => 'count',
        'order' => 'DESC',
      ]);
      return gw_sb_terms_to_lite($terms);
    }
    // タグ無し → Bへ落ちる（cats があれば cats 別になる）
  }

  // B) 投稿群を作って、その投稿群が持つタグを抽出
  $qargs = [
    'post_type'           => gw_sb_pt_arg($post_types),
    'post_status'         => 'publish',
    'posts_per_page'      => 500,
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
    'fields'              => 'ids',
  ];

  // tax スコープ（is_tag / is_tax 等の “そのターム配下”）
  if (is_array($tax) && !empty($tax['taxonomy']) && !empty($tax['terms'])) {
    $qargs['tax_query'] = [[
      'taxonomy' => sanitize_key($tax['taxonomy']),
      'field'    => !empty($tax['field']) ? sanitize_key($tax['field']) : 'slug',
      'terms'    => array_map('sanitize_title', (array)$tax['terms']),
      'operator' => 'IN',
    ]];
  }

  // cats スコープ（カテゴリslug）
  if (!empty($cats)) {
    $qargs = gw_sb_merge_cat_tax_query($qargs, $cats);
  }

  $q = new WP_Query($qargs);
  $post_ids = (array)($q->posts ?? []);
  wp_reset_postdata();

  if (empty($post_ids)) {
    // フォールバック（許可時のみ全体へ）
    if ($allow_global_fallback) {
      $terms = get_terms([
        'taxonomy' => 'post_tag',
        'hide_empty' => true,
        'number' => $number,
        'orderby' => 'count',
        'order' => 'DESC',
      ]);
      return gw_sb_terms_to_lite($terms);
    }
    return [];
  }

  $tag_ids = wp_get_object_terms($post_ids, 'post_tag', [
    'fields'  => 'ids',
    'orderby' => 'count',
    'order'   => 'DESC',
  ]);
  $tag_ids = array_unique(array_filter((array)$tag_ids));

  if (empty($tag_ids)) {
    if ($allow_global_fallback) {
      $terms = get_terms([
        'taxonomy' => 'post_tag',
        'hide_empty' => true,
        'number' => $number,
        'orderby' => 'count',
        'order' => 'DESC',
      ]);
      return gw_sb_terms_to_lite($terms);
    }
    return [];
  }

  $terms = get_terms([
    'taxonomy' => 'post_tag',
    'include'  => $tag_ids,
    'hide_empty' => true,
    'number' => $number,
    'orderby' => 'count',
    'order' => 'DESC',
  ]);

  return gw_sb_terms_to_lite($terms);
}

/** WP_Term[] を JSON 用に軽量化 */
function gw_sb_terms_to_lite($terms) {
  $out = [];
  if (is_wp_error($terms) || empty($terms)) return $out;

  foreach ((array)$terms as $t) {
    if (!($t instanceof WP_Term)) continue;
    $link = get_term_link($t);
    $out[] = [
      'term_id' => (int)$t->term_id,
      'name' => (string)$t->name,
      'slug' => (string)$t->slug,
      'count' => (int)$t->count,
      'taxonomy' => (string)$t->taxonomy,
      'link' => is_wp_error($link) ? '' : (string)$link,
    ];
  }
  return $out;
}

/**
 * auto=1&url=... の “簡易推測”
 * - url_to_postid() で post を引けたら singular 扱い
 * - /category/{slug}/, /tag/{slug}/ などを雑に拾う
 * - タクソノミーは “rewrite.slug” とURLの先頭セグメントを照合（ベストエフォート）
 */
function gw_sb_guess_args_from_url($url) {
  $defaults = [
    'cats' => [],
    'post_types' => ['post'],
    'show_materials' => false,
    'allow_movies_fallback' => false,
    'featured_post_id' => 0,
    'tagcloud_mode' => 'category',
    'scope' => ['post_id'=>0, 'tax'=>null],
  ];

  if (!$url) return $defaults;

  // フルURLでもパスだけでもOKにする
  $path = '';
  $u = wp_parse_url($url);
  if (!empty($u['path'])) $path = $u['path'];
  else $path = (string)$url;

  $path = '/' . ltrim($path, '/');
  $segs = array_values(array_filter(explode('/', trim($path, '/'))));

  // singular 判定（最優先）
  $post_id = (int)url_to_postid($url);
  if ($post_id > 0) {
    $pt = get_post_type($post_id);

    // genshin CPT 群（あなたの運用に合わせる）
    $genshin_cpts = ['genshin_updated','genshin_updated_jp','genshin_build','artifacts'];

    if (in_array($pt, $genshin_cpts, true)) {
      $defaults['post_types'] = [$pt];
      $defaults['cats'] = [];
      $defaults['tagcloud_mode'] = 'post';
      $defaults['scope']['post_id'] = $post_id;
      return $defaults;
    }

    // 通常投稿：カテゴリ判定
    if (in_category('genshin-impact', $post_id)) {
      $defaults['post_types'] = ['post'];
      $defaults['cats'] = ['genshin-impact'];
      $defaults['show_materials'] = true;
      $defaults['allow_movies_fallback'] = true;
      $defaults['tagcloud_mode'] = 'category';
      // 記事別にしたいならここを post_id にする（運用次第）
      $defaults['scope']['post_id'] = 0;
      return $defaults;
    }

    if (in_category('tekken7', $post_id)) {
      $defaults['post_types'] = ['post'];
      $defaults['cats'] = ['tekken7'];
      $defaults['tagcloud_mode'] = 'category';
      return $defaults;
    }

    return $defaults;
  }

  // category / tag の典型パス
  if (count($segs) >= 2 && $segs[0] === 'category') {
    $defaults['cats'] = [sanitize_title($segs[1])];
    $defaults['post_types'] = ['post'];
    $defaults['tagcloud_mode'] = 'category';
    if ($defaults['cats'][0] === 'genshin-impact') {
      $defaults['show_materials'] = true;
      $defaults['allow_movies_fallback'] = true;
    }
    return $defaults;
  }
  if (count($segs) >= 2 && $segs[0] === 'tag') {
    $slug = sanitize_title($segs[1]);
    $defaults['tagcloud_mode'] = 'tax';
    $defaults['scope']['tax'] = [
      'taxonomy' => 'post_tag',
      'field' => 'slug',
      'terms' => [$slug],
    ];
    // post_tag が紐付く post_types を拾う
    $obj = get_taxonomy('post_tag');
    $defaults['post_types'] = !empty($obj->object_type) ? array_values((array)$obj->object_type) : ['post'];
    return $defaults;
  }

  // taxonomy ベストエフォート：先頭セグメントと rewrite.slug が一致する taxonomy を探す
  if (!empty($segs)) {
    $maybe_tax_base = sanitize_title($segs[0]);
    $maybe_term = isset($segs[1]) ? sanitize_title($segs[1]) : '';

    if ($maybe_tax_base && $maybe_term) {
      $taxes = get_taxonomies(['public' => true], 'objects');
      foreach ($taxes as $tax) {
        $base = '';
        if (!empty($tax->rewrite) && is_array($tax->rewrite) && !empty($tax->rewrite['slug'])) {
          $base = sanitize_title($tax->rewrite['slug']);
        }
        // rewrite無し tax はスキップ
        if (!$base) continue;

        if ($base === $maybe_tax_base) {
          $defaults['tagcloud_mode'] = 'tax';
          $defaults['scope']['tax'] = [
            'taxonomy' => $tax->name,
            'field' => 'slug',
            'terms' => [$maybe_term],
          ];
          $defaults['post_types'] = !empty($tax->object_type) ? array_values((array)$tax->object_type) : ['post'];
          return $defaults;
        }
      }
    }
  }

  return $defaults;
}

/** REST callback */
function gw_rest_sidebar_unified(WP_REST_Request $req) {

  // 1) defaults（テンプレと同じキーを持つ）
  $defaults = [
    'cats' => [],
    'post_types' => ['post'],
    'show_materials' => false,
    'allow_movies_fallback' => false,
    'featured_post_id' => 0,
    'tagcloud_mode' => 'category',
    'scope' => ['post_id'=>0, 'tax'=>null],
  ];

  // 2) auto 推測（あれば）
  $args = $defaults;
  $auto = (int)($req->get_param('auto') ?? 0);
  $url  = (string)($req->get_param('url') ?? '');
  if ($auto === 1 && $url) {
    $args = wp_parse_args(gw_sb_guess_args_from_url($url), $defaults);
  }

  // 3) 明示パラメータ（あれば上書き）
  $cats = gw_sb_csv_slugs((string)($req->get_param('cats') ?? ''));
  if (!empty($cats)) $args['cats'] = $cats;

  $pts = gw_sb_csv_post_types((string)($req->get_param('post_types') ?? ''));
  if (!empty($pts)) $args['post_types'] = $pts;

  if ($req->get_param('show_materials') !== null) {
    $args['show_materials'] = (bool)absint($req->get_param('show_materials'));
  }
  if ($req->get_param('allow_movies_fallback') !== null) {
    $args['allow_movies_fallback'] = (bool)absint($req->get_param('allow_movies_fallback'));
  }

  $args['featured_post_id'] = (int)($req->get_param('featured_post_id') ?? ($args['featured_post_id'] ?? 0));

  $mode = (string)($req->get_param('tagcloud_mode') ?? '');
  if (in_array($mode, ['category','post','tax'], true)) {
    $args['tagcloud_mode'] = $mode;
  }

  // scope（TagCloud の固定）
  $scope_post_id = (int)($req->get_param('scope_post_id') ?? 0);
  if ($scope_post_id > 0) {
    $args['scope']['post_id'] = $scope_post_id;
  }

  $scope_taxonomy = (string)($req->get_param('scope_taxonomy') ?? '');
  $scope_terms    = gw_sb_csv_slugs((string)($req->get_param('scope_tax_terms') ?? ''));
  $scope_field    = (string)($req->get_param('scope_tax_field') ?? 'slug');
  if ($scope_taxonomy && taxonomy_exists($scope_taxonomy) && !empty($scope_terms)) {
    $args['scope']['tax'] = [
      'taxonomy' => sanitize_key($scope_taxonomy),
      'field' => sanitize_key($scope_field ?: 'slug'),
      'terms' => $scope_terms,
    ];
  }

  // 4) 件数（上限あり）
  $per_popular   = max(1, min(20, (int)($req->get_param('per_popular') ?? 3)));
  $per_recent    = max(1, min(20, (int)($req->get_param('per_recent') ?? 3)));
  $per_materials = max(1, min(20, (int)($req->get_param('per_materials') ?? 5)));
  $per_movies    = max(1, min(20, (int)($req->get_param('per_movies') ?? 5)));
  $per_tagcloud  = max(1, min(200,(int)($req->get_param('per_tagcloud') ?? 60)));

  $materials_cat = (string)($req->get_param('materials_cat') ?? 'material');
  $materials_cat = $materials_cat ? sanitize_title($materials_cat) : 'material';

  $debug = (int)($req->get_param('debug') ?? 0);

  // 5) キャッシュ（5分）※引数に依存
  $cache_key = 'gw_sidebar_unified_' . md5(wp_json_encode([
    'v' => '20260210_movies_video', // ←好きな文字列でOK
    'a' => $args,
    'n' => [$per_popular,$per_recent,$per_materials,$per_movies,$per_tagcloud,$materials_cat],
  ]));

  $cached = get_transient($cache_key);
  if ($cached !== false) {
    return rest_ensure_response($cached);
  }

  // 6) 正規化
  $PT = array_values(array_filter((array)($args['post_types'] ?? ['post'])));
  if (empty($PT)) $PT = ['post'];
  $PT_ARG = gw_sb_pt_arg($PT);

  $CATS = array_values(array_filter((array)($args['cats'] ?? [])));
  $HAS_CATS = !empty($CATS);

  $scope = $args['scope'] ?? ['post_id'=>0,'tax'=>null];
  if (!is_array($scope)) $scope = ['post_id'=>0,'tax'=>null];

  // 7) featured
  $featured = null;
  $exclude_ids = [];

  $featured_id = (int)($args['featured_post_id'] ?? 0);
  if ($featured_id > 0 && gw_sb_featured_matches_scope($featured_id, $PT, $CATS)) {
    $featured = gw_sb_post_lite($featured_id);
    if ($featured) $exclude_ids[] = $featured_id;
  }

  // 8) Materials（必要な時だけ）
  $materials = [];
  if (!empty($args['show_materials'])) {
    $mq = new WP_Query([
      'post_type'           => 'post',
      'post_status'         => 'publish',
      'posts_per_page'      => $per_materials,
      'ignore_sticky_posts' => true,
      'no_found_rows'       => true,
      'category_name'       => $materials_cat,
      'post__not_in'        => $exclude_ids,
    ]);
    foreach ((array)($mq->posts ?? []) as $p) {
      $lite = gw_sb_post_lite($p->ID);
      if ($lite) $materials[] = $lite;
    }
    wp_reset_postdata();
  }

  // 9) Popular（文脈 post_types + cats）
  $pq_base = [
    'post_type'           => $PT_ARG,
    'post_status'         => 'publish',
    'posts_per_page'      => $per_popular,
    'orderby'             => 'comment_count',
    'order'               => 'DESC',
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
    'post__not_in'        => $exclude_ids,
  ];
  $pq_args = $HAS_CATS ? gw_sb_merge_cat_tax_query($pq_base, $CATS) : $pq_base;
  $pq = new WP_Query($pq_args);

  $popular = [];
  foreach ((array)($pq->posts ?? []) as $p) {
    $lite = gw_sb_post_lite($p->ID);
    if ($lite) $popular[] = $lite;
  }
  wp_reset_postdata();

  // 10) Recent（文脈 post_types + cats）
  $rq_base = [
    'post_type'           => $PT_ARG,
    'post_status'         => 'publish',
    'posts_per_page'      => $per_recent,
    'orderby'             => 'date',
    'order'               => 'DESC',
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
    'post__not_in'        => $exclude_ids,
  ];
  $rq_args = $HAS_CATS ? gw_sb_merge_cat_tax_query($rq_base, $CATS) : $rq_base;
  $rq = new WP_Query($rq_args);

  $recent = [];
  foreach ((array)($rq->posts ?? []) as $p) {
    $lite = gw_sb_post_lite($p->ID);
    if ($lite) $recent[] = $lite;
  }
  wp_reset_postdata();

  // 11) Movies（文脈 post_types + cats）
  $movies = gw_sb_collect_recent_movies($PT, $CATS, $per_movies);

  // 0件ならフォールバック（トップ救済など）
  if (
    empty($movies['featured']) && empty($movies['items']) &&
    !empty($args['allow_movies_fallback'])
  ) {
    // まず同じ post_types で cats無しへ
    $movies = gw_sb_collect_recent_movies($PT, [], $per_movies);

    // それでも無ければ全体（post）へ
    if (empty($movies['featured']) && empty($movies['items'])) {
      $movies = gw_sb_collect_recent_movies(['post'], [], $per_movies);
    }
  }

  // 12) TagCloud（terms 配列）
  $tag_terms = gw_sb_tagcloud_terms_scoped(
    $PT,
    $CATS,
    $scope,
    $per_tagcloud,
    false // allow_global_fallback（基本 false 推奨）
  );

  // 13) レスポンス
  $payload = [
    'args' => [
      'cats' => $CATS,
      'post_types' => $PT,
      'show_materials' => (bool)$args['show_materials'],
      'allow_movies_fallback' => (bool)$args['allow_movies_fallback'],
      'featured_post_id' => $featured_id,
      'tagcloud_mode' => (string)$args['tagcloud_mode'],
      'scope' => $scope,
    ],
    'featured' => $featured,
    'materials' => $materials,
    'popular' => $popular,
    'recent' => $recent,
    'movies' => $movies,
    'tag_cloud' => $tag_terms,
  ];

  if ($debug === 1) {
    $payload['debug'] = [
      'pt_arg' => $PT_ARG,
      'has_cats' => $HAS_CATS,
      'popular_q' => $pq_args,
      'recent_q'  => $rq_args,
    ];
  }

  set_transient($cache_key, $payload, 5 * MINUTE_IN_SECONDS);
  return rest_ensure_response($payload);
}
