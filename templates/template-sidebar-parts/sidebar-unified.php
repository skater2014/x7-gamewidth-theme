<?php
/**
 * Template Part: Sidebar Unified (sidebar-unified.php)
 *
 * 目的：
 * - どのテンプレからでも同じファイルを呼べる（sidebar を1本化）
 * - 表示文脈（記事 / カテゴリ / タグ / 任意タクソノミー / CPTアーカイブ）に応じて
 *   Popular / Recent / Movies / Tag Cloud を “その文脈だけ” で出す
 *
 * 呼び出し例：
 * 1) カテゴリ文脈（Genshin）
 * get_template_part('template-sidebar-parts/sidebar', 'unified', [
 *   'cats' => ['genshin-impact'],
 *   'post_types' => ['post'],
 *   'show_materials' => true,
 *   'allow_movies_fallback' => true,
 * ]);
 *
 * 2) カテゴリ文脈（Tekken）
 * get_template_part('template-sidebar-parts/sidebar', 'unified', [
 *   'cats' => ['tekken7'],
 *   'post_types' => ['post'],
 *   'show_materials' => false,
 *   'allow_movies_fallback' => false,
 * ]);
 *
 * 3) CPT文脈（Genshin Updated）
 * get_template_part('template-sidebar-parts/sidebar', 'unified', [
 *   'cats' => [],
 *   'post_types' => ['genshin_updated'],
 *   'show_materials' => false,
 *   'allow_movies_fallback' => false,
 * ]);
 *
 * 追加で使える任意引数（将来用）：
 * - scope_tax: ['taxonomy'=>'xxx','field'=>'slug','terms'=>['yyy']]
 *   → タクソノミー一覧ページ等で TagCloud を “そのターム” に固定したいときに使える
 */

// ----------------------------------------
// 0) 引数の標準化
// ----------------------------------------
$args = wp_parse_args($args ?? [], [
  'cats' => [],                    // カテゴリslugで絞る（カテゴリ文脈）
  'post_types' => ['post'],        // 投稿タイプで絞る（CPT文脈）
  'show_materials' => false,       // Materialsセクションを出すか（主にgenshin-impact）
  'allow_movies_fallback' => false,// Moviesが0件の時に全体へフォールバックしてよいか
  'featured_post_id' => 0,         // 任意：特集記事ID（未使用なら0）
  'scope_tax' => null,             // 任意：TagCloud用の明示taxスコープ
]);

// 表示オプション（必要なら変更）
$SHOW_DATE     = true;
$SHOW_CATEGORY = false;
$SHOW_EXCERPT  = false;

// post_types を配列に正規化
$PT = array_values(array_filter((array)($args['post_types'] ?? ['post'])));
if (empty($PT)) $PT = ['post'];

// WP_Query の post_type は「1個なら文字列」「複数なら配列」が自然なので整形
$PT_ARG = (count($PT) === 1) ? $PT[0] : $PT;

// cats を配列に正規化
$CATS = array_values(array_filter((array)($args['cats'] ?? [])));
$HAS_CATS = !empty($CATS);

// ----------------------------------------
// 1) TagCloud用：現在の“表示文脈”を推定してスコープを作る
// ----------------------------------------
$scope = [
  'post_id' => 0,   // singular（記事別）用：その記事ID
  'tax'     => null // taxonomy/tag一覧用：['taxonomy'=>'xxx','field'=>'slug','terms'=>['yyy']]
];

$qo  = get_queried_object();
$qid = (int) get_queried_object_id();

// ✅ 明示指定があれば優先（任意で将来使える）
if (!empty($args['scope_tax']) && is_array($args['scope_tax'])) {
  $scope['tax'] = $args['scope_tax'];
}

// ✅ cats が空のときだけ「今の画面」から推測して埋める
// ※ cats が既に指定されているテンプレ（genshin-impact/tekken7）は推測しない
if (empty($CATS) && empty($scope['tax'])) {

  // 1) 個別記事 → その記事のタグだけ（記事別TagCloud）
  if (is_singular() && $qid > 0) {
    $scope['post_id'] = $qid;

    // ついでにカテゴリも拾っておく（Popular/Recentなどにも効く）
    $CATS = wp_get_post_terms($qid, 'category', ['fields' => 'slugs']);
    $CATS = array_values(array_filter((array)$CATS));
    $HAS_CATS = !empty($CATS);
  }

  // 2) カテゴリ一覧 → そのカテゴリ（カテゴリ別TagCloud）
  elseif (is_category() && $qo instanceof WP_Term) {
    $CATS = [$qo->slug];
    $HAS_CATS = true;
  }

  // 3) タクソノミー一覧（タグ含む） → そのターム（タクソノミー別TagCloud）
  elseif ((is_tax() || is_tag()) && $qo instanceof WP_Term) {
    $scope['tax'] = [
      'taxonomy' => $qo->taxonomy,
      'field'    => 'slug',
      'terms'    => [$qo->slug],
    ];
  }

  // 4) CPTアーカイブ → $PT（post_types）で既にスコープが切れてるので何もしない
}

// ----------------------------------------
// 2) DEBUG（必要なら確認に使う）
// ----------------------------------------
echo "\n<!-- SIDEBAR DEBUG:"
  . " cats=" . esc_html(wp_json_encode($CATS))
  . " post_types=" . esc_html(wp_json_encode($PT))
  . " PT_ARG=" . esc_html(is_array($PT_ARG) ? wp_json_encode($PT_ARG) : $PT_ARG)
  . " scope_post_id=" . (int)($scope['post_id'] ?? 0)
  . " scope_tax=" . esc_html(is_array($scope['tax'] ?? null) ? wp_json_encode($scope['tax']) : 'null')
  . " queried_id=" . (int)$qid
  . " queried_pt=" . esc_html(get_post_type($qid))
  . " is_singular=" . (is_singular() ? '1' : '0')
  . " -->\n";

// ----------------------------------------
// 3) ヘルパー関数群
// ----------------------------------------

/**
 * 投稿サムネイル表示
 */
if (!function_exists('sb_thumb_img_unified')) {
  function sb_thumb_img_unified($post_id, $size = 'sidebar-card') {
    if (function_exists('gw_sidebar_thumb_html')) {
      echo gw_sidebar_thumb_html($post_id);
      return;
    }
    if (has_post_thumbnail($post_id)) {
      echo get_the_post_thumbnail($post_id, $size, [
        'class' => 'sidebar-thumb',
        'loading' => 'lazy',
        'decoding' => 'async',
      ]);
      return;
    }
    echo '<img class="sidebar-thumb" src="' .
      esc_url(get_template_directory_uri() . '/images/noimage.gif') .
      '" alt="" loading="lazy" decoding="async">';
  }
}

/**
 * “文脈カテゴリ”を WP_Query args にマージ（tax_queryを追加）
 * - CPTが category をサポートしてない場合は効かない（＝catsは空運用が正解）
 */
if (!function_exists('sb_merge_cat_args')) {
  function sb_merge_cat_args(array $base, array $cats) {
    $cats = array_values(array_filter((array)$cats));
    if (empty($cats)) return $base;

    $tax_query = $base['tax_query'] ?? [];
    $tax_query[] = [
      'taxonomy' => 'category',
      'field'    => 'slug',
      'terms'    => array_map('sanitize_title', $cats),
      'operator' => 'IN', // OR
    ];
    $base['tax_query'] = $tax_query;
    return $base;
  }
}

/**
 * カード一覧 共通ループ
 */
if (!function_exists('sb_loop_cards_unified')) {
  function sb_loop_cards_unified(WP_Query $q, $featured_first = false, $show_date = true, $show_cat = false, $show_excerpt = false) {
    if ($q->have_posts()): ?>
      <ul class="sidebar-list">
        <?php $i = 0; while ($q->have_posts()): $q->the_post(); $i++; ?>
          <li class="sidebar-card<?php echo ($featured_first && $i === 1) ? ' sidebar-card--featured' : ''; ?>">
            <a class="sidebar-card__link" href="<?php the_permalink(); ?>">
              <span class="sidebar-card__thumb"><?php sb_thumb_img_unified(get_the_ID()); ?></span>
              <span class="sidebar-card__body">
                <span class="sidebar-card__title"><?php the_title(); ?></span>

                <?php if ($show_date || $show_cat): ?>
                  <span class="sidebar-card__meta">
                    <?php if ($show_date): ?>
                      <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                        <?php echo esc_html(get_the_date(get_option('date_format'))); ?>
                      </time>
                    <?php endif; ?>
                    <?php if ($show_cat): ?>
                      <span class="dot">•</span>
                      <span class="cats"><?php the_category(', '); ?></span>
                    <?php endif; ?>
                  </span>
                <?php endif; ?>

                <?php if ($show_excerpt): ?>
                  <span class="sidebar-card__excerpt">
                    <?php
                      if (function_exists('dess_get_excerpt')) echo dess_get_excerpt(60);
                      else echo esc_html(wp_trim_words(get_the_excerpt(), 14));
                    ?>
                  </span>
                <?php endif; ?>
              </span>
            </a>
          </li>
        <?php endwhile; ?>
      </ul>
    <?php endif;
    wp_reset_postdata();
  }
}

/**
 * “動画っぽい投稿”判定
 */
if (!function_exists('sb_is_video_post')) {
  function sb_is_video_post($post_id) {
    if (function_exists('gw_has_video') && gw_has_video($post_id)) return true;
    if (function_exists('has_post_format') && has_post_format('video', $post_id)) return true;

    $content = (string)get_post_field('post_content', $post_id);
    if (stripos($content, '[video') !== false) return true;
    if (preg_match('~https?://(?:www\.)?(youtube\.com|youtu\.be|vimeo\.com|twitch\.tv)/~i', $content)) return true;
    if (stripos($content, '<iframe') !== false) return true;

    return false;
  }
}

/**
 * 文脈（post_types + cats）から Recent Movies を集める
 */
if (!function_exists('sb_collect_recent_videos_by_scope')) {
  function sb_collect_recent_videos_by_scope($post_types = ['post'], $cats = [], $limit = 5) {
    $post_types = array_values(array_filter((array)$post_types));
    if (empty($post_types)) $post_types = ['post'];

    $cats = array_values(array_filter((array)$cats));

    $base = [
      'post_type'           => (count($post_types) === 1) ? $post_types[0] : $post_types,
      'posts_per_page'      => 30,
      'ignore_sticky_posts' => true,
      'no_found_rows'       => true,
      'orderby'             => 'date',
      'order'               => 'DESC',
      'fields'              => 'ids',
    ];
    if (!empty($cats)) {
      $base = sb_merge_cat_args($base, $cats);
    }

    $q = new WP_Query($base);

    $videos = [];
    if (!empty($q->posts)) {
      foreach ($q->posts as $pid) {
        if (sb_is_video_post($pid)) {
          $videos[] = get_post($pid);
          if (count($videos) >= $limit) break;
        }
      }
    }
    wp_reset_postdata();
    return $videos;
  }
}

/**
 * TagCloud：記事別 / カテゴリ別 / タクソノミー別 / CPT別 に分離して出す
 *
 * - 記事別：その記事に付いたタグのみ（最優先）
 * - カテゴリ別：そのカテゴリ配下の投稿群が持つタグのみ
 * - タクソノミー別（タグ一覧/任意tax一覧）：そのターム配下の投稿群が持つタグのみ
 * - CPT別（cats空）：そのCPTの投稿群が持つタグのみ
 *
 * フォールバック：
 * - 記事にタグが無い → cats（その記事カテゴリ）が取れていればカテゴリ別へ落とす
 * - それでも何も拾えない → allow_global_fallback が true のときだけ全体へ（トップ等の救済用）
 */
if (!function_exists('sb_render_tag_cloud_scoped')) {
  function sb_render_tag_cloud_scoped($post_types = ['post'], $cats = [], $opts = [], $scope = []) {

    $defaults = [
      'smallest' => 14,
      'largest'  => 18,
      'unit'     => 'px',
      'number'   => 60,
      'format'   => 'flat',
      'taxonomy' => 'post_tag',
      'echo'     => true,

      // ✅ 何も拾えない時に “全体タグクラウド” に逃がすか
      // 記事やカテゴリ文脈は false 推奨 / トップ等は true でもOK
      'allow_global_fallback' => false,
    ];
    $args = array_merge($defaults, $opts);

    $post_types = array_values(array_filter((array)$post_types));
    if (empty($post_types)) $post_types = ['post'];

    $cats = array_values(array_filter((array)$cats));

    $post_id = (int)($scope['post_id'] ?? 0);
    $tax     = $scope['tax'] ?? null;

    // -----------------------------
    // キャッシュキー：文脈を全部含める
    // -----------------------------
    $key = 'sb_tagcloud_' . md5(
      'pt=' . implode(',', $post_types) .
      '|cats=' . implode(',', $cats) .
      '|pid=' . $post_id .
      '|tax=' . (is_array($tax) ? ($tax['taxonomy'] . '/' . implode(',', (array)$tax['terms'])) : '')
    );

    if ($cached = get_transient($key)) {
      echo $cached;
      return;
    }

    // ============================================================
    // A) 記事別：その記事に付いたタグだけ（最優先）
    // ============================================================
    if ($post_id > 0) {
      $tag_ids = wp_get_object_terms($post_id, 'post_tag', ['fields' => 'ids']);
      $tag_ids = array_unique(array_filter((array)$tag_ids));

      if (!empty($tag_ids)) {
        $html = wp_tag_cloud(array_merge($args, [
          'include' => implode(',', $tag_ids),
          'echo'    => false,
        ]));
        set_transient($key, $html, 10 * MINUTE_IN_SECONDS); // 10分キャッシュ
        echo $html;
        return;
      }

      // 記事にタグが無い → カテゴリ別へ落としたい（cats が取れてればBへ）
      // catsが空なら、そのままBへ進む
    }

    // ============================================================
    // B) 投稿群を作って、その投稿群が持つタグでクラウド化
    //    - taxスコープ > cats > CPT(post_types) の順で効く
    // ============================================================
    $qargs = [
      'post_type'           => (count($post_types) === 1) ? $post_types[0] : $post_types,
      'posts_per_page'      => 500,
      'ignore_sticky_posts' => true,
      'no_found_rows'       => true,
      'fields'              => 'ids',
    ];

    // タクソノミー（is_tax/is_tag等）スコープ
    if (is_array($tax) && !empty($tax['taxonomy']) && !empty($tax['terms'])) {
      $qargs['tax_query'] = [[
        'taxonomy' => $tax['taxonomy'],
        'field'    => $tax['field'] ?? 'slug',
        'terms'    => (array)$tax['terms'],
        'operator' => 'IN',
      ]];
    }

    // カテゴリスコープ（cats）
    if (!empty($cats)) {
      $qargs = sb_merge_cat_args($qargs, $cats);
    }

    $q = new WP_Query($qargs);
    $post_ids = (array)($q->posts ?? []);
    wp_reset_postdata();

    // 投稿が無い → フォールバック
    if (empty($post_ids)) {
      $html = '';
      if (!empty($args['allow_global_fallback'])) {
        $html = wp_tag_cloud(array_merge($args, ['echo' => false]));
      }
      set_transient($key, $html, 10 * MINUTE_IN_SECONDS);
      echo $html;
      return;
    }

    // 投稿群が持つタグを抽出
    $tag_ids = wp_get_object_terms($post_ids, 'post_tag', [
      'fields'  => 'ids',
      'orderby' => 'count',
      'order'   => 'DESC',
    ]);
    $tag_ids = array_unique(array_filter((array)$tag_ids));

    // タグが無い → フォールバック
    if (empty($tag_ids)) {
      $html = '';
      if (!empty($args['allow_global_fallback'])) {
        $html = wp_tag_cloud(array_merge($args, ['echo' => false]));
      }
      set_transient($key, $html, 10 * MINUTE_IN_SECONDS);
      echo $html;
      return;
    }

    $html = wp_tag_cloud(array_merge($args, [
      'include' => implode(',', $tag_ids),
      'echo'    => false,
    ]));

    set_transient($key, $html, 10 * MINUTE_IN_SECONDS);
    echo $html;
  }
}

/**
 * featured_post_id が “今の文脈” に合うか（雑にチェック）
 */
if (!function_exists('sb_featured_matches_scope')) {
  function sb_featured_matches_scope($post_id, $post_types = ['post'], $cats = []) {
    $p = get_post($post_id);
    if (!$p) return false;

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
}

?>

<aside id="sidebar" class="sidebar">

  <!-- ① 上部：広告 / 任意ウィジェット -->
  <?php if (is_active_sidebar('sidebar-ad-top')) { dynamic_sidebar('sidebar-ad-top'); } ?>
  <?php if (is_active_sidebar('sidebar-1'))      { dynamic_sidebar('sidebar-1'); } ?>

  <?php
  // ①-β Featured（任意）
  $featured_id = (int)($args['featured_post_id'] ?? 0);
  if ($featured_id > 0 && sb_featured_matches_scope($featured_id, $PT, $CATS)) {
    $fq = new WP_Query([
      'post_type'      => $PT_ARG,
      'post__in'       => [$featured_id],
      'posts_per_page' => 1,
    ]);
    if ($fq->have_posts()): ?>
      <section class="sb-block card">
        <h2 class="sb-title">Featured</h2>
        <?php sb_loop_cards_unified($fq, true, $SHOW_DATE, $SHOW_CATEGORY, $SHOW_EXCERPT); ?>
      </section>
    <?php endif; wp_reset_postdata();
  }

  // Featured を Popular/Recent に重複表示しない
  $exclude_ids = $featured_id > 0 ? [$featured_id] : [];
  ?>

  <?php
  /**
   * ② Materials（必要なときだけ）
   * - 原則：カテゴリ文脈（genshin-impact）の時だけ true にする想定
   * - category_name は「スラッグ」なので、あなたの実スラッグに合わせること
   */
  if (!empty($args['show_materials'])) {
    $mq = new WP_Query([
      'post_type'           => 'post',
      'posts_per_page'      => 5,
      'ignore_sticky_posts' => true,
      'no_found_rows'       => true,
      'category_name'       => 'material', // ★ここは実スラッグに合わせる（例：material）
      'post__not_in'        => $exclude_ids,
    ]);
    if ($mq->have_posts()): ?>
      <section class="sb-block card">
        <h2 class="sb-title">Materials</h2>
        <?php sb_loop_cards_unified($mq, true, true, false, false); ?>
      </section>
    <?php endif; wp_reset_postdata();
  }
  ?>

  <?php
  /**
   * ③ Popular（文脈 post_types + cats で絞る）
   */
  $pq_base = [
    'post_type'           => $PT_ARG,
    'posts_per_page'      => 3,
    'orderby'             => 'comment_count',
    'ignore_sticky_posts' => true,
    'post__not_in'        => $exclude_ids,
  ];
  $pq = new WP_Query($HAS_CATS ? sb_merge_cat_args($pq_base, $CATS) : $pq_base);
  ?>
  <section class="sb-block card">
    <h2 class="sb-title">Popular Posts</h2>
    <?php sb_loop_cards_unified($pq, false, $SHOW_DATE, $SHOW_CATEGORY, $SHOW_EXCERPT); ?>
  </section>

  <?php
  /**
   * ④ Recent（文脈 post_types + cats で絞る）
   */
  $rq_base = [
    'post_type'           => $PT_ARG,
    'posts_per_page'      => 3,
    'ignore_sticky_posts' => true,
    'post__not_in'        => $exclude_ids,
  ];
  $rq = new WP_Query($HAS_CATS ? sb_merge_cat_args($rq_base, $CATS) : $rq_base);
  ?>
  <section class="sb-block card">
    <h2 class="sb-title">Recent Posts</h2>
    <?php sb_loop_cards_unified($rq, false, $SHOW_DATE, $SHOW_CATEGORY, $SHOW_EXCERPT); ?>
  </section>

  <!-- ⑤ 中段：広告 / 任意ウィジェット -->
  <?php if (is_active_sidebar('sidebar-ad-middle')) { dynamic_sidebar('sidebar-ad-middle'); } ?>
  <?php if (is_active_sidebar('sidebar-2'))        { dynamic_sidebar('sidebar-2'); } ?>

  <?php
  /**
   * ⑥ Recent Movies（文脈 post_types + cats）
   * - allow_movies_fallback=true の場合だけ、0件なら全体へ逃がす（トップ等用）
   */
  $movies = sb_collect_recent_videos_by_scope($PT, $CATS, 5);

  if (empty($movies) && !empty($args['allow_movies_fallback']) && function_exists('gw_collect_recent_videos')) {
    $movies = gw_collect_recent_videos(5);
  }
  ?>

  <?php if (!empty($movies)): ?>
    <section class="sb-block card">
      <h2 class="sb-title">Recent Movies</h2>

      <?php $featured = array_shift($movies); ?>

      <div class="video-featured">
        <?php if (function_exists('gw_has_video') && gw_has_video($featured->ID) && function_exists('gw_lite_embed_html')): ?>
          <?php echo gw_lite_embed_html($featured->ID, 'lite-embed'); ?>
        <?php else: ?>
          <a class="video-featured__thumb" href="<?php echo esc_url(get_permalink($featured->ID)); ?>">
            <?php sb_thumb_img_unified($featured->ID); ?>
          </a>
        <?php endif; ?>

        <div class="card-body">
          <h3 class="video-title">
            <a href="<?php echo esc_url(get_permalink($featured->ID)); ?>">
              <?php echo esc_html(get_the_title($featured->ID)); ?>
            </a>
          </h3>
          <time class="movie-date movie-date--featured" datetime="<?php echo esc_attr(get_the_date('c', $featured->ID)); ?>">
            <?php echo esc_html(get_the_date(get_option('date_format'), $featured->ID)); ?>
          </time>
        </div>
      </div>

      <?php if (!empty($movies)): ?>
        <div class="video-list">
          <?php foreach ($movies as $p): ?>
            <div class="video-item">
              <div class="video-item__thumb">
                <?php if (function_exists('gw_has_video') && gw_has_video($p->ID) && function_exists('gw_lite_embed_html')): ?>
                  <?php echo gw_lite_embed_html($p->ID, 'lite-embed lite-embed--sm'); ?>
                <?php else: ?>
                  <a href="<?php echo esc_url(get_permalink($p->ID)); ?>">
                    <?php sb_thumb_img_unified($p->ID); ?>
                  </a>
                <?php endif; ?>
              </div>
              <div class="video-item__body">
                <div class="video-item__title">
                  <a href="<?php echo esc_url(get_permalink($p->ID)); ?>">
                    <?php echo esc_html(get_the_title($p->ID)); ?>
                  </a>
                </div>
                <time class="movie-date" datetime="<?php echo esc_attr(get_the_date('c', $p->ID)); ?>">
                  <?php echo esc_html(get_the_date(get_option('date_format'), $p->ID)); ?>
                </time>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </section>
  <?php endif; ?>

  <!-- ⑦ Tag Cloud：記事別/カテゴリ別/タクソノミー別/CPT別 -->
  <section class="sb-block card">
    <h2 class="sb-title">Tag Cloud</h2>
    <div class="tagcloud">
      <?php
        // allow_global_fallback は基本 false 推奨。
        // トップなど「何も出ないと困る」画面だけ true にするなら、
        // 呼び出し側から opts で true を渡す運用にしてもOK。
        sb_render_tag_cloud_scoped($PT, $CATS, [
          'smallest' => 14,
          'largest'  => 18,
          'unit'     => 'px',
          'number'   => 60,
          'allow_global_fallback' => false,
        ], $scope);
      ?>
    </div>
  </section>

  <!-- ⑧ 下部：任意ウィジェット / 広告 -->
  <?php
// 週刊ファーミング表：genshin-impact + genshin_updated（CPT）でも出す
  $is_genshin_cat = !empty($CATS) && in_array('genshin-impact', $CATS, true);

  $is_genshin_updated =
    is_post_type_archive('genshin_updated') ||
    is_post_type_archive('genshin_updated_jp') ||
    is_singular('genshin_updated') ||
    is_singular('genshin_updated_jp');

  if (is_active_sidebar('weekly-farming-schedule') && ($is_genshin_cat || $is_genshin_updated)) {
    dynamic_sidebar('weekly-farming-schedule');
  }
  ?>
  <?php if (is_active_sidebar('sidebar-ad-bottom')) { dynamic_sidebar('sidebar-ad-bottom'); } ?>

</aside>
