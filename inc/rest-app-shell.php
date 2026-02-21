<?php
/**
 * inc/rest-app-shell.php
 *
 * GW RESET API（完成版）
 * - DOMだけで抜く（正規表現ゼロ ※BOM除去のみ例外）
 * - /reset 1本で head/header/page/footer/scripts + svg_defs を返す
 * - page-wrapper と page-wrapper-block を分離して返す（互換も維持）
 * - 旧: /head /header /footer /pagewrapper /pagewrapper-main /pagewrapper-block /footer-scripts 互換維持
 * - ✅ /posts（React用の記事一覧データAPI：抜粋/カテゴリ/コメント数 + ターム全部）
 * - ✅ /reset に terms_bundle を同梱（CPT/タクソ/ターム一覧 + 色）
 * - SSRF対策：同一ドメインのみ許可
 */

/* ============================================================
 * REST routes
 * ============================================================ */
add_action('rest_api_init', function () {

  // ============================================================
  // 1) 本命：/reset
  // ============================================================
  register_rest_route('gw/v1', '/reset', [
    'methods'  => 'GET',
    'permission_callback' => '__return_true',
    'callback' => function (WP_REST_Request $req) {

      $url    = (string)$req->get_param('url');     // 例: / , /genshin-impact/....
      $client = (string)$req->get_param('client');  // web | app（任意）
      $raw    = (string)$req->get_param('raw');     // head|header|footer|pagewrapper|pagewrapper-main|pagewrapper-block|scripts|svg|terms|1
      $include_terms = (string)$req->get_param('include_terms'); // 1|0（省略=1）

      if ($url === '') $url = '/';
      if ($client === '') $client = 'web';

      $parts = gw_reset_build_parts_($url, $client);
      if (is_wp_error($parts)) return $parts;

      // ✅ terms bundle（CPT/タクソ/ターム一覧）
      $want_terms = ($include_terms === '' || $include_terms === '1' || $include_terms === 'true');
      $terms_bundle = $want_terms ? gw_reset_terms_bundle_() : null;

      // raw=単体確認（ブラウザで断片を目視）
      if ($raw !== '') {

        if ($raw === 'svg') {
          header('Content-Type: image/svg+xml; charset=UTF-8');
          echo $parts['svg_defs'];
          exit;
        }

        // ✅ raw=terms で term JSON を目視
        if ($raw === 'terms') {
          header('Content-Type: application/json; charset=UTF-8');
          echo wp_json_encode($terms_bundle ? $terms_bundle : [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
          exit;
        }

        header('Content-Type: text/html; charset=UTF-8');

        if ($raw === 'head')              { echo $parts['head']; exit; }
        if ($raw === 'header')            { echo $parts['header_wrapper']; exit; }
        if ($raw === 'footer')            { echo $parts['footer_wrapper']; exit; }
        if ($raw === 'pagewrapper')       { echo $parts['page_wrapper']; exit; }          // 互換（main+block連結）
        if ($raw === 'pagewrapper-main')  { echo $parts['page_wrapper_main']; exit; }     // 追加
        if ($raw === 'pagewrapper-block') { echo $parts['page_wrapper_block']; exit; }    // 追加
        if ($raw === 'scripts')           { echo $parts['body_scripts']; exit; }

        // raw=1 → 全部まとめて表示
        echo "<!-- head -->\n" . $parts['head'] . "\n\n";
        echo "<!-- header-wrapper -->\n" . $parts['header_wrapper'] . "\n\n";
        echo "<!-- page-wrapper MAIN (.page-wrapper) -->\n" . $parts['page_wrapper_main'] . "\n\n";
        echo "<!-- page-wrapper BLOCK (.page-wrapper-block) -->\n" . $parts['page_wrapper_block'] . "\n\n";
        echo "<!-- page-wrapper (MAIN+BLOCK legacy combined) -->\n" . $parts['page_wrapper'] . "\n\n";
        echo "<!-- footer-wrapper -->\n" . $parts['footer_wrapper'] . "\n\n";
        echo "<!-- body scripts -->\n" . $parts['body_scripts'] . "\n\n";
        echo "<!-- svg defs (symbol-defs.svg) -->\n" . htmlspecialchars($parts['svg_defs'], ENT_NOQUOTES, 'UTF-8') . "\n\n";

        // ✅ terms も一緒に見る用（HTMLに埋める）
        if ($want_terms) {
          echo "\n<!-- terms_bundle JSON -->\n<pre style=\"white-space:pre-wrap;word-break:break-word;\">\n";
          echo htmlspecialchars(wp_json_encode($terms_bundle, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_NOQUOTES, 'UTF-8');
          echo "\n</pre>\n";
        }
        exit;
      }

      $out = [
        'type'   => 'reset',
        'url'    => $url,
        'client' => $client,

        'head'           => $parts['head'],
        'header_wrapper' => $parts['header_wrapper'],

        // ✅ 分離
        'page_wrapper_main'  => $parts['page_wrapper_main'],
        'page_wrapper_block' => $parts['page_wrapper_block'],

        // ✅ 互換（main+block連結）
        'page_wrapper' => $parts['page_wrapper'],

        'footer_wrapper' => $parts['footer_wrapper'],
        'body_scripts'   => $parts['body_scripts'],
        'svg_defs'       => $parts['svg_defs'],
      ];

      // ✅ 追加：terms_bundle（CPT/タクソ/ターム一覧）
      if ($want_terms) {
        $out['terms_bundle'] = $terms_bundle;
      }

      return rest_ensure_response($out);
    },
  ]);


  // ============================================================
  // 2) 旧ルート互換（404対策）
  // ============================================================

  register_rest_route('gw/v1', '/head', [
    'methods'  => 'GET',
    'permission_callback' => '__return_true',
    'callback' => function (WP_REST_Request $req) {
      $client = (string)$req->get_param('client');
      if ($client === '') $client = 'web';

      $parts = gw_reset_build_parts_('/', $client);
      if (is_wp_error($parts)) return $parts;

      return rest_ensure_response([
        'type'   => 'head',
        'client' => $client,
        'html'   => $parts['head'],
      ]);
    },
  ]);

  register_rest_route('gw/v1', '/header', [
    'methods'  => 'GET',
    'permission_callback' => '__return_true',
    'callback' => function (WP_REST_Request $req) {
      $url = (string)$req->get_param('url');
      if ($url === '') $url = '/';

      $parts = gw_reset_build_parts_($url, 'web');
      if (is_wp_error($parts)) return $parts;

      return rest_ensure_response([
        'type' => 'header',
        'url'  => $url,
        'html' => $parts['header_wrapper'],
      ]);
    },
  ]);

  register_rest_route('gw/v1', '/footer', [
    'methods'  => 'GET',
    'permission_callback' => '__return_true',
    'callback' => function (WP_REST_Request $req) {
      $url = (string)$req->get_param('url');
      if ($url === '') $url = '/';

      $parts = gw_reset_build_parts_($url, 'web');
      if (is_wp_error($parts)) return $parts;

      return rest_ensure_response([
        'type' => 'footer',
        'url'  => $url,
        'html' => $parts['footer_wrapper'],
      ]);
    },
  ]);

  // 旧互換：pagewrapper（main+block連結）
  register_rest_route('gw/v1', '/pagewrapper', [
    'methods'  => 'GET',
    'permission_callback' => '__return_true',
    'callback' => function (WP_REST_Request $req) {
      $url = (string)$req->get_param('url');
      if ($url === '') $url = '/';

      $parts = gw_reset_build_parts_($url, 'web');
      if (is_wp_error($parts)) return $parts;

      return rest_ensure_response([
        'type' => 'pagewrapper',
        'url'  => $url,
        'html' => $parts['page_wrapper'],
      ]);
    },
  ]);

  // 追加：pagewrapper-main（mainだけ）
  register_rest_route('gw/v1', '/pagewrapper-main', [
    'methods'  => 'GET',
    'permission_callback' => '__return_true',
    'callback' => function (WP_REST_Request $req) {
      $url = (string)$req->get_param('url');
      if ($url === '') $url = '/';

      $parts = gw_reset_build_parts_($url, 'web');
      if (is_wp_error($parts)) return $parts;

      return rest_ensure_response([
        'type' => 'pagewrapper-main',
        'url'  => $url,
        'html' => $parts['page_wrapper_main'],
      ]);
    },
  ]);

  // 追加：pagewrapper-block（blockだけ）
  register_rest_route('gw/v1', '/pagewrapper-block', [
    'methods'  => 'GET',
    'permission_callback' => '__return_true',
    'callback' => function (WP_REST_Request $req) {
      $url = (string)$req->get_param('url');
      if ($url === '') $url = '/';

      $parts = gw_reset_build_parts_($url, 'web');
      if (is_wp_error($parts)) return $parts;

      return rest_ensure_response([
        'type' => 'pagewrapper-block',
        'url'  => $url,
        'html' => $parts['page_wrapper_block'],
      ]);
    },
  ]);

  register_rest_route('gw/v1', '/footer-scripts', [
    'methods'  => 'GET',
    'permission_callback' => '__return_true',
    'callback' => function (WP_REST_Request $req) {
      $url = (string)$req->get_param('url');
      if ($url === '') $url = '/';

      $parts = gw_reset_build_parts_($url, 'web');
      if (is_wp_error($parts)) return $parts;

      return rest_ensure_response([
        'type' => 'footer-scripts',
        'url'  => $url,
        'html' => $parts['body_scripts'],
      ]);
    },
  ]);


  // ============================================================
  // 3) ✅ 記事一覧データAPI（React用）
  //   /wp-json/gw/v1/posts?cats=genshin-impact&page=1&per_page=12&post_type=post,genshin_updated&tax=category,new-character,news,parent_taxonomy
  // ============================================================
  register_rest_route('gw/v1', '/posts', [
    'methods'  => 'GET',
    'permission_callback' => '__return_true',
    'callback' => function (WP_REST_Request $req) {

      // cats: カテゴリslug（カンマ区切り）※空なら「全件」
      $cats_raw   = (string)$req->get_param('cats');
      $cats_slugs = array_filter(array_map('sanitize_title', array_map('trim', explode(',', $cats_raw))));

      // page / per_page
      $page = max(1, (int)$req->get_param('page'));

      $per = (int)$req->get_param('per_page');
      if ($per <= 0) $per = 12;
      $per = min(30, max(1, $per)); // 上限30

      // post_type: "post,genshin_updated" のようにカンマ区切りOK（未指定は post）
      $pt_raw     = (string)$req->get_param('post_type');
      $post_types = array_filter(array_map('sanitize_key', array_map('trim', explode(',', $pt_raw))));
      if (empty($post_types)) $post_types = ['post'];

      // ✅ 公開だけ許可
      $public_types = get_post_types(['public' => true], 'names');
      $post_types   = array_values(array_intersect($post_types, $public_types));
      if (empty($post_types)) $post_types = ['post'];

      // ✅ 返したいタクソ（未指定なら全部セット）
      $tax_raw = (string)$req->get_param('tax'); // 例: category,new-character,news,parent_taxonomy
      if ($tax_raw !== '') {
        $want_tax = array_filter(array_map('sanitize_key', array_map('trim', explode(',', $tax_raw))));
      } else {
        $want_tax = [
          'category',
          'new-character',
          'news',
          'new-character-jp',
          'news-jp',
          'parent_taxonomy',
        ];
      }

      // slug → term_id（cats指定がある時だけ）
      // ※ここは「通常カテゴリ(category)」の slug を使う仕様のまま
      $cat_ids = [];
      if (!empty($cats_slugs)) {
        foreach ($cats_slugs as $slug) {
          $term = get_category_by_slug($slug);
          if ($term && !is_wp_error($term)) $cat_ids[] = (int)$term->term_id;
        }
        $cat_ids = array_values(array_unique(array_filter($cat_ids)));

        if (empty($cat_ids)) {
          return new WP_Error('bad_request', 'invalid cats slug', ['status' => 400]);
        }
      }

      $qargs = [
        'post_type'              => $post_types,
        'post_status'            => 'publish',
        'posts_per_page'         => $per,
        'paged'                  => $page,
        'ignore_sticky_posts'    => true,
        'orderby'                => 'date',
        'order'                  => 'DESC',
        'update_post_meta_cache' => false,
        'update_post_term_cache' => true,
      ];

      // ✅ cats指定があればカテゴリ絞り込み（categoryのみ）
      if (!empty($cat_ids)) {
        $qargs['category__in'] = $cat_ids;
      }

      $q = new WP_Query($qargs);

      $items = [];
      foreach ($q->posts as $p) {
        $pid = (int)$p->ID;

        $thumb = '';
        if (has_post_thumbnail($pid)) {
          $thumb = (string)get_the_post_thumbnail_url($pid, 'medium_large');
        }

        $excerpt_html   = gw_posts_excerpt_inner_html_($pid);
        $category_html  = (string)get_the_category_list(', ', '', $pid);
        $comment_count  = (int)get_comments_number($pid);

        // ✅ 追加：ターム全部（色/リンク/slug/id/name）
        $terms_payload  = gw_posts_terms_payload_($pid, $want_tax);

        $items[] = [
          'id'            => $pid,
          'title'         => html_entity_decode(get_the_title($pid), ENT_QUOTES, 'UTF-8'),
          'link'          => get_permalink($pid),
          'date'          => get_the_date('c', $pid),
          'thumb'         => $thumb,
          'excerpt_html'  => $excerpt_html,
          'category_html' => $category_html,
          'comment_count' => $comment_count,

          // ✅ これが “タームが出ない” の解決
          'terms'         => $terms_payload,
        ];
      }
      wp_reset_postdata();

      return rest_ensure_response([
        'type'      => 'posts',
        'cats'      => $cats_slugs,
        'cat_ids'   => $cat_ids,
        'page'      => $page,
        'per_page'  => $per,
        'found'     => (int)$q->found_posts,
        'max_pages' => (int)$q->max_num_pages,
        'items'     => $items,
      ]);
    },
  ]);

}); // ✅ rest_api_init END（ここを閉じないと全部壊れる）


/* ============================================================
 * ✅ 投稿ごとのターム payload（色も含める）
 * ============================================================ */
if (!function_exists('gw_posts_terms_payload_')) {
  function gw_posts_terms_payload_($post_id, $taxonomies) {
    $post_id = (int)$post_id;
    $taxonomies = array_values(array_filter(array_map('sanitize_key', (array)$taxonomies)));

    $out = [];

    foreach ($taxonomies as $tx) {
      // taxonomy自体が存在しない場合は空で返す
      $tobj = get_taxonomy($tx);
      if (!$tobj) {
        $out[$tx] = [];
        continue;
      }

      $terms = get_the_terms($post_id, $tx);
      if (!$terms || is_wp_error($terms)) {
        $out[$tx] = [];
        continue;
      }

      $items = [];
      foreach ($terms as $t) {
        $color = get_term_meta($t->term_id, 'taxonomy_color', true);

        $link = '';
        $tl = get_term_link($t);
        if (!is_wp_error($tl)) $link = (string)$tl;

        $items[] = [
          'term_id' => (int)$t->term_id,
          'name'    => (string)$t->name,
          'slug'    => (string)$t->slug,
          'parent'  => (int)$t->parent,
          'count'   => (int)$t->count,
          'link'    => $link,
          'color'   => (string)($color ?: '#007bff'),
          'tax'     => $tx,
        ];
      }

      $out[$tx] = $items;
    }

    return $out;
  }
}


/* ============================================================
 * ✅ terms_bundle（CPT/タクソ/ターム一覧）
 * - あなたの登録した tax をここに列挙（category/parent_taxonomy/jpも含める）
 * ============================================================ */
function gw_reset_terms_bundle_() {

  // ✅ CPT（必要なら post も入れる）
  $post_types = [
    'post',
    'genshin_updated',
    'genshin_updated_jp',
  ];

  // ✅ タクソ全部
  $taxonomies = [
    'category',
    'new-character',
    'news',
    'new-character-jp',
    'news-jp',
    'parent_taxonomy',
  ];

  $out = [
    'post_types' => [],
    'taxonomies' => [],
  ];

  // post types
  foreach ($post_types as $pt) {
    $obj = get_post_type_object($pt);
    if (!$obj) continue;
    if (empty($obj->public)) continue;

    $out['post_types'][] = [
      'name'         => $pt,
      'label'        => (string)$obj->label,
      'rest_base'    => isset($obj->rest_base) ? (string)$obj->rest_base : '',
      'archive_link' => (string)get_post_type_archive_link($pt),
    ];
  }

  // taxonomies + terms
  foreach ($taxonomies as $tx) {
    $tobj = get_taxonomy($tx);
    if (!$tobj) continue;
    if (empty($tobj->public)) continue;

    $terms = get_terms([
      'taxonomy'   => $tx,
      'hide_empty' => false,
      'orderby'    => 'name',
      'order'      => 'ASC',
    ]);
    if (is_wp_error($terms)) $terms = [];

    $term_items = [];
    foreach ($terms as $term) {
      $link = '';
      $tl = get_term_link($term);
      if (!is_wp_error($tl)) $link = (string)$tl;

      $color = get_term_meta($term->term_id, 'taxonomy_color', true);

      $term_items[] = [
        'term_id' => (int)$term->term_id,
        'name'    => (string)$term->name,
        'slug'    => (string)$term->slug,
        'parent'  => (int)$term->parent,
        'count'   => (int)$term->count,
        'link'    => $link,
        'color'   => (string)($color ?: '#007bff'),
      ];
    }

    $out['taxonomies'][$tx] = [
      'name'         => $tx,
      'label'        => isset($tobj->label) ? (string)$tobj->label : $tx,
      'rest_base'    => isset($tobj->rest_base) ? (string)$tobj->rest_base : '',
      'hierarchical' => !empty($tobj->hierarchical),
      'object_type'  => array_values((array)$tobj->object_type),
      'terms'        => $term_items,
    ];
  }

  return $out;
}


/* ============================================================
 * 抜粋HTMLの “<p>の中身だけ” を返す（DOM。正規表現ゼロ）
 * ============================================================ */
if (!function_exists('gw_posts_excerpt_inner_html_')) {
  function gw_posts_excerpt_inner_html_($post_id) {
    $post_id = (int)$post_id;

    $html = apply_filters('the_excerpt', get_the_excerpt($post_id));
    if (!is_string($html) || $html === '') return '';

    if (!class_exists('DOMDocument') || !class_exists('DOMXPath')) {
      return $html;
    }

    libxml_use_internal_errors(true);

    $dom = new DOMDocument();
    $dom->loadHTML('<?xml encoding="utf-8" ?><div id="__x">' . $html . '</div>');

    libxml_clear_errors();

    $xpath = new DOMXPath($dom);
    $p = $xpath->query('//*[@id="__x"]//p')->item(0);

    if ($p) {
      $inner = '';
      foreach ($p->childNodes as $child) $inner .= $dom->saveHTML($child);
      return $inner;
    }

    return $html;
  }
}


/* ============================================================
 * 1回の取得で、全部の断片を作る（共通）
 * ============================================================ */
function gw_reset_build_parts_($url, $client) {

  $html = gw_reset_fetch_html_same_origin_($url);
  if (is_wp_error($html)) return $html;

  $dom = gw_reset_dom_load_($html);
  if (is_wp_error($dom)) return $dom;

  if ((string)$client === 'app') {
    gw_reset_strip_tracking_dom_($dom);
  }

  $head_inner   = gw_reset_head_inner_($dom);
  $header_html  = gw_reset_first_by_class_in_body_($dom, 'header-wrapper');
  $footer_html  = gw_reset_first_by_class_in_body_($dom, 'footer-wrapper');

  $page_main  = gw_reset_all_by_classes_in_body_($dom, ['page-wrapper']);
  $page_block = gw_reset_all_by_classes_in_body_($dom, ['page-wrapper-block']);

  $page_legacy = gw_reset_all_by_classes_in_body_($dom, ['page-wrapper', 'page-wrapper-block']);

  $scripts_html = gw_reset_body_scripts_($dom);
  $svg_defs     = gw_reset_symbol_defs_svg_();

  return [
    'head'               => $head_inner,
    'header_wrapper'     => $header_html,
    'page_wrapper_main'  => $page_main,
    'page_wrapper_block' => $page_block,
    'page_wrapper'       => $page_legacy,
    'footer_wrapper'     => $footer_html,
    'body_scripts'       => $scripts_html,
    'svg_defs'           => $svg_defs,
  ];
}


/* ============================================================
 * SSRF対策：同一ドメインだけ許可してHTML取得
 * ============================================================ */
function gw_reset_fetch_html_same_origin_($url_path_or_full) {
  $u = (string)$url_path_or_full;

  $home = home_url('/');
  $homeHost = wp_parse_url($home, PHP_URL_HOST);

  if (strpos($u, 'http') === 0) {
    $uHost = wp_parse_url($u, PHP_URL_HOST);
    if (!$uHost || $uHost !== $homeHost) {
      return new WP_Error('bad_host', 'Only same-origin URL is allowed', ['status' => 400]);
    }
    $target = $u;
  } else {
    if ($u === '' || $u[0] !== '/') $u = '/' . $u;
    $target = home_url($u);
  }

  if (strpos($target, '/wp-json/') !== false) {
    return new WP_Error('bad_url', 'wp-json URL is not allowed', ['status' => 400]);
  }
  if (strpos($target, '/wp-admin/') !== false) {
    return new WP_Error('bad_url', 'wp-admin URL is not allowed', ['status' => 400]);
  }

  $res = wp_remote_get($target, [
    'timeout'     => 15,
    'headers'     => ['X-GW-RESET-FETCH' => '1'],
    'redirection' => 5,
  ]);

  if (is_wp_error($res)) return $res;

  $code = wp_remote_retrieve_response_code($res);
  if ($code < 200 || $code >= 300) {
    return new WP_Error('http_error', 'Failed to fetch page HTML', ['status' => $code]);
  }

  return wp_remote_retrieve_body($res);
}


/* ============================================================
 * DOMロード
 * ============================================================ */
function gw_reset_dom_load_($html) {
  if (!class_exists('DOMDocument') || !class_exists('DOMXPath')) {
    return new WP_Error('dom_missing', 'DOM extension is required (DOMDocument/DOMXPath).', ['status' => 500]);
  }

  libxml_use_internal_errors(true);

  $dom = new DOMDocument();
  $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);

  libxml_clear_errors();
  return $dom;
}


/* ============================================================
 * head inner
 * ============================================================ */
function gw_reset_head_inner_($dom) {
  $heads = $dom->getElementsByTagName('head');
  if (!$heads || $heads->length === 0) return '';

  $head = $heads->item(0);
  $inner = '';
  foreach ($head->childNodes as $child) {
    $inner .= $dom->saveHTML($child);
  }
  return $inner;
}


/* ============================================================
 * body内で class一致の “最初の1個” の outerHTML
 * ============================================================ */
function gw_reset_first_by_class_in_body_($dom, $class_name) {
  $xpath = new DOMXPath($dom);
  $q = "//body//*[contains(concat(' ', normalize-space(@class), ' '), ' {$class_name} ')]";
  $nodes = $xpath->query($q);
  if ($nodes && $nodes->length > 0) {
    return $dom->saveHTML($nodes->item(0));
  }
  return '';
}


/* ============================================================
 * body内で 複数classの要素を “全部” 取得して DOM順に連結
 * ============================================================ */
function gw_reset_all_by_classes_in_body_($dom, $class_names) {
  $xpath = new DOMXPath($dom);

  $conds = [];
  foreach ($class_names as $c) {
    $c = trim((string)$c);
    if ($c === '') continue;
    $conds[] = "contains(concat(' ', normalize-space(@class), ' '), ' {$c} ')";
  }
  if (!$conds) return '';

  $q = "//body//*[" . implode(' or ', $conds) . "]";
  $nodes = $xpath->query($q);
  if (!$nodes || $nodes->length === 0) return '';

  $out = '';
  foreach ($nodes as $n) {
    $out .= $dom->saveHTML($n) . "\n";
  }
  return $out;
}


/* ============================================================
 * body内の script/noscript を全部
 * ============================================================ */
function gw_reset_body_scripts_($dom) {
  $xpath = new DOMXPath($dom);
  $nodes = $xpath->query('//body//script | //body//noscript');
  if (!$nodes || $nodes->length === 0) return '';

  $out = '';
  foreach ($nodes as $n) {
    $out .= $dom->saveHTML($n) . "\n";
  }
  return $out;
}


/* ============================================================
 * 親テーマの symbol-defs.svg を読む
 * ============================================================ */
function gw_reset_symbol_defs_svg_() {
  $path = get_template_directory() . '/images/symbol-defs.svg';
  if (!file_exists($path)) return '';

  $svg = file_get_contents($path);
  if (!is_string($svg) || $svg === '') return '';

  $svg = preg_replace('/^\xEF\xBB\xBF/', '', $svg);
  return $svg;
}


/* ============================================================
 * app用：トラッキング削除
 * ============================================================ */
function gw_reset_strip_tracking_dom_($dom) {
  $xpath = new DOMXPath($dom);

  $scripts = $xpath->query('//head//script | //body//script | //body//noscript');
  if (!$scripts || $scripts->length === 0) return;

  $list = [];
  foreach ($scripts as $n) $list[] = $n;

  foreach ($list as $n) {
    $src = '';
    if ($n->attributes && $n->attributes->getNamedItem('src')) {
      $src = (string)$n->attributes->getNamedItem('src')->nodeValue;
    }
    $text = (string)$n->textContent;

    $hit =
      (strpos($src, 'googletagmanager.com/gtm.js') !== false) ||
      (strpos($text, 'GTM-') !== false) ||
      (strpos($text, 'OneSignalDeferred') !== false) ||
      (strpos($text, 'OneSignal') !== false);

    if ($hit && $n->parentNode) {
      $n->parentNode->removeChild($n);
    }
  }
}
