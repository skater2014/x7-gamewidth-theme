<?php
/**
 * ============================================================
 * Weekly Material Schedule Widget (Widget版：今日だけ表示 + 日曜は切替)
 * - JST 05:00 で日付切替（0:00ズレを防ぐ）
 * - HTML構造：上段=素材 / 下段=キャラ（サイドバー幅でも崩れにくい）
 * - 日曜は「全部表示」せず Mon/Thu / Tue/Fri / Wed/Sat をボタンで切替
 * ============================================================
 */

/**
 * ✅ ゲーム内の「日付切り替え」を基準に曜日を返す
 * - アジア鯖想定：JST 05:00 リセット
 * - 05:00より前は「前日扱い」
 */
function gwc_effective_weekday($tz = 'Asia/Tokyo', $reset_hour = 5) {
    $dt = new DateTime('now', new DateTimeZone($tz));
    $hour = (int)$dt->format('G');
    if ($hour < (int)$reset_hour) {
        $dt->modify('-1 day');
    }
    return $dt->format('l'); // Monday / Tuesday / ...
}

/**
 * ✅ days(CSV) から Sunday切替用のグループを決める
 * - Mon/Thu(/Sun) -> mon
 * - Tue/Fri(/Sun) -> tue
 * - Wed/Sat(/Sun) -> wed
 */
function gwc_sunday_group_from_days($days_csv) {
    $days = array_filter(array_map('trim', explode(',', (string)$days_csv)));
    if (in_array('Monday', $days, true) || in_array('Thursday', $days, true)) return 'mon';
    if (in_array('Tuesday', $days, true) || in_array('Friday', $days, true)) return 'tue';
    if (in_array('Wednesday', $days, true) || in_array('Saturday', $days, true)) return 'wed';
    return 'other';
}

/**
 * ✅ テーマURL（スペースを%20に）
 * - get_stylesheet_directory_uri() はURLを返すが、テーマ名にスペースがあるので保険で置換
 */

/**
 * ✅ ファイル名用にURLエンコード（スペースや記号対策）
 * - "Mist Veiled Elixir.png" などに対応
 */
function gwc_encode_filename($name) {
    // rawurlencode はスペースを %20 にし、記号も安全にする
    return rawurlencode((string)$name);
}

/**
 * ============================================================
 * Widget本体
 * ============================================================
 */
class Weekly_Material_Schedule_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'weekly-material-schedule',
            'Weekly Material Schedule',
            array('description' => 'Display the weekly material farming schedule (today only).')
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];

        // タイトル
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }

        // ✅ 今日（ゲーム更新基準）
        $effective_day = gwc_effective_weekday('Asia/Tokyo', 5);

        // ✅ 辞書取得
        // - talents/characters 側：あなたの既存関数を使う（ここはそのまま）
        $weekly_materials_data = function_exists('get_weekly_materials_data') ? get_weekly_materials_data() : array();

        // - weapons 側：下に定義してある関数
        $weekly_weapon_materials_data = function_exists('get_weekly_weapon_materials_data') ? get_weekly_weapon_materials_data() : array();

        // ✅ JSへ渡す
        // - 日曜は初期 "mon"（Mon/Thu）を表示（サイドバーで「全部」は長すぎるため）
        $initial_group = 'mon';

        echo "<script>
            window.__gwcEffectiveDay = " . json_encode($effective_day) . ";
            window.__gwcSundayGroup  = " . json_encode($initial_group) . ";
        </script>";

        // 見出し表示領域
        echo '<div id="farmingSchedule"></div>';

        // ✅ ウィジェット専用クラス（CSS上書きをここに当てる）
        echo '<div class="farming-schedule farming-schedule--widget">';

        // ✅ 日曜だけ：切替UI
        if ($effective_day === 'Sunday') {
            echo '
            <div class="farming-sunday-toggle" data-sunday-toggle>
                <button type="button" class="is-active" data-group="mon">Mon / Thu</button>
                <button type="button" data-group="tue">Tue / Fri</button>
                <button type="button" data-group="wed">Wed / Sat</button>
            </div>';
        }

        // ✅ 表示（上：素材 / 下：キャラ）
        gwc_display_weekly_materials_widget($weekly_materials_data, $effective_day);

        // ✅ 表示（武器素材）
        gwc_display_weekly_weapon_materials_widget($weekly_weapon_materials_data, $effective_day);

        // ✅ JS（見出し更新 + 日曜フィルタ）
        echo '
        <script>
        document.addEventListener("DOMContentLoaded", function() {
            const effectiveDay = window.__gwcEffectiveDay || "";
            const root = document.querySelector(".farming-schedule--widget");
            const titleEl = document.getElementById("farmingSchedule");

            function setActiveGroup(group) {
                if (!root) return;
                window.__gwcSundayGroup = group;

                // data-sunday-group を持つ要素だけ絞る（平日はそもそも当日分だけ出てる）
                const items = root.querySelectorAll(".farming-list-item[data-sunday-group]");
                items.forEach((el) => {
                    const g = el.getAttribute("data-sunday-group") || "";
                    el.style.display = (effectiveDay === "Sunday")
                        ? (g === group ? "" : "none")
                        : "";
                });

                // ボタン active
                const btns = root.querySelectorAll("[data-sunday-toggle] button[data-group]");
                btns.forEach((b) => {
                    b.classList.toggle("is-active", b.getAttribute("data-group") === group);
                });
            }

            function updateHeader() {
                if (!titleEl) return;
                const now = new Date();
                const options = {
                    weekday: "long",
                    year: "numeric",
                    month: "long",
                    day: "numeric",
                    hour: "numeric",
                    minute: "numeric",
                    second: "numeric",
                    timeZoneName: "short"
                };
                const localDateTime = now.toLocaleString(undefined, options);

                let suffix = "";
                if (effectiveDay === "Sunday") {
                    const g = window.__gwcSundayGroup || "mon";
                    suffix = (g === "mon") ? " (Mon/Thu)" : (g === "tue") ? " (Tue/Fri)" : " (Wed/Sat)";
                }

                // ✅ 見出しは effectiveDay を使う（0:00ズレ対策）
                titleEl.innerHTML =
                    "<h2>Farmable " + effectiveDay + suffix + "</h2>" +
                    "<p>Now: " + localDateTime + "</p>";
            }

            // 日曜切替
            if (root) {
                const toggle = root.querySelector("[data-sunday-toggle]");
                if (toggle) {
                    toggle.addEventListener("click", function(e) {
                        const btn = e.target.closest("button[data-group]");
                        if (!btn) return;
                        setActiveGroup(btn.getAttribute("data-group"));
                        updateHeader();
                    });

                    // 初期表示（Mon/Thu）
                    setActiveGroup(window.__gwcSundayGroup || "mon");
                }
            }

            setInterval(updateHeader, 1000);
            updateHeader();
        });
        </script>
        ';

        echo '</div>'; // .farming-schedule
        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : esc_html__('New title', 'text_domain');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                <?php esc_attr_e('Title:', 'text_domain'); ?>
            </label>
            <input
                class="widefat"
                id="<?php echo esc_attr($this->get_field_id('title')); ?>"
                name="<?php echo esc_attr($this->get_field_name('title')); ?>"
                type="text"
                value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        return $instance;
    }
}

/**
 * ✅ ウィジェット登録
 */
add_action('widgets_init', function() {
    register_widget('Weekly_Material_Schedule_Widget');
});


/**
 * ============================================================
 * 表示：タレント素材（上：素材 / 下：キャラ）
 * ============================================================
 *
 * 想定データ構造（あなたの既存 get_weekly_materials_data の形を踏襲）：
 * [
 *   [
 *     'name' => 'Freedom',
 *     'days' => 'Monday, Thursday, Sunday',
 *     'characters' => [
 *        ['name'=>'X', 'rarity'=>5, 'image'=>'...', 'element'=>'Pyro'],
 *        ...
 *     ]
 *   ],
 *   ...
 * ]
 */
function gwc_display_weekly_materials_widget($data, $today) {
    if (empty($data) || !is_array($data)) {
        // 辞書が無い場合でも崩さない
        echo "<div class='farming-section characters'><p style='color:#fff;margin:0;'>No character materials data.</p></div>";
        return;
    }

    // ✅ 今日だけフィルタ
    // - 日曜は「全部出して data-sunday-group を付ける」→ JSで切替
    $items = array();

    foreach ($data as $set) {
        $days_csv = (string)($set['days'] ?? '');
        $days = array_filter(array_map('trim', explode(',', $days_csv)));
        $match = in_array($today, $days, true);

        if ($today !== 'Sunday' && !$match) continue;

        $items[] = $set;
    }

    if (empty($items)) {
        echo "<div class='farming-section characters'><p style='color:#fff;margin:0;'>No materials today.</p></div>";
        return;
    }

    $theme = gwc_theme_uri_safe();
    $base_farming = $theme . '/images/genshin/Farming/';
    $base_element = $theme . '/images/genshin/Characters/';

    echo "<div class='farming-section characters'>";
    echo "  <div class='farming-list'>";

    foreach ($items as $set) {
        $set_name = (string)($set['name'] ?? '');
        $days_csv = (string)($set['days'] ?? '');
        $group = gwc_sunday_group_from_days($days_csv);

        // ✅ 素材画像（例：Farming/Freedom.png）
        $mat_img = $base_farming . gwc_encode_filename($set_name) . '.png';

        echo "    <div class='farming-list-item' data-sunday-group='" . esc_attr($group) . "'>";

        // ===== 上段：素材 =====
        echo "      <div class='farming-item-head'>";
        echo "        <div class='farming-icon-wrapper'>";
        echo "          <img alt='" . esc_attr($set_name) . "' class='farming-icon' src='" . esc_url($mat_img) . "'>";
        echo "          <p>" . esc_html($set_name) . "</p>";
        echo "        </div>";
        echo "      </div>";

        // ===== 下段：キャラ =====
        echo "      <div class='farming-item-body'>";
        echo "        <div class='farming-characters'>";

        $characters = $set['characters'] ?? array();
        if (!empty($characters) && is_array($characters)) {
            foreach ($characters as $character) {
                $cname  = (string)($character['name'] ?? '');
                $rarity = (int)($character['rarity'] ?? 0);
                $img    = (string)($character['image'] ?? '');
                $elem   = (string)($character['element'] ?? '');

                // ✅ あなたの既存仕様を踏襲：URLは今のまま組む（後で辞書化したければここを差し替える）
                $slug = lcfirst(str_replace(' ', '-', $cname));
                $href = home_url('/genshin-impact-' . $slug . '-best-build');

                // ✅ element画像（例：Characters/Element_Pyro.png）
                $elem_img = $base_element . 'Element_' . $elem . '.png';

                echo "<a href='" . esc_url($href) . "' class='tierlist-portrait' style='order:-" . esc_attr($rarity) . "'>";
                echo "  <img alt='" . esc_attr($cname) . "' class='tierlist-icon rarity-" . esc_attr($rarity) . "' src='" . esc_url($img) . "'>";
                echo "  <img alt='" . esc_attr($elem) . "' class='tierlist-type' src='" . esc_url($elem_img) . "'>";
                echo "</a>";
            }
        }

        echo "        </div>";
        echo "      </div>";

        echo "    </div>";
    }

    echo "  </div>";
    echo "</div>";
}


/**
 * ============================================================
 * 表示：武器素材（ウィジェット用）
 * ============================================================
 *
 * 想定データ構造：
 * [
 *   ['name'=>'Branch', 'image'=>'...', 'days'=>'Monday, Thursday, Sunday'],
 *   ...
 * ]
 */
function gwc_display_weekly_weapon_materials_widget($data, $today) {
    if (empty($data) || !is_array($data)) {
        // 武器辞書が無い場合でも崩さない
        echo "<div class='farming-section weapons'><p style='color:#fff;margin:0;'>No weapon materials data.</p></div>";
        return;
    }

    // ✅ 今日だけフィルタ
    // - 日曜は「全部出して data-sunday-group を付ける」→ JSで切替
    $items = array();
    foreach ($data as $weapon) {
        $days_csv = (string)($weapon['days'] ?? '');
        $days = array_filter(array_map('trim', explode(',', $days_csv)));
        $match = in_array($today, $days, true);

        if ($today !== 'Sunday' && !$match) continue;
        $items[] = $weapon;
    }

    if (empty($items)) {
        echo "<div class='farming-section weapons'><p style='color:#fff;margin:0;'>No weapon materials today.</p></div>";
        return;
    }

    echo "<div class='farming-section weapons'>";
    echo "  <div class='farming-list'>";

    foreach ($items as $weapon) {
        $name = (string)($weapon['name'] ?? '');
        $img  = (string)($weapon['image'] ?? '');
        $days_csv = (string)($weapon['days'] ?? '');
        $group = gwc_sunday_group_from_days($days_csv);

        // ✅ 画像URL内のスペースを%20に
        $img = str_replace(' ', '%20', $img);

        echo "<div class='farming-list-item' data-sunday-group='" . esc_attr($group) . "'>";

        // 上段：素材（武器はキャラ無し）
        echo "  <div class='farming-item-head'>";
        echo "    <div class='farming-icon-wrapper'>";
        echo "      <img class='farming-icon' src='" . esc_url($img) . "' alt='" . esc_attr($name) . "'>";
        echo "      <p>" . esc_html($name) . "</p>";
        echo "    </div>";
        echo "  </div>";

        echo "</div>";
    }

    echo "  </div>";
    echo "</div>";
}


