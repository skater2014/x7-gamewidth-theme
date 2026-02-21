<?php
/* 
Template Name: Genshin-Impact-Farming/.php
*/
?>

<?php get_header(''); ?>

<div class="wrapper-lb1">
    <div id="nn_lb1" data-google-query-id="pub-9458790149381361">
        <!--google ads--><!-- ディスプレイ広告 1,105*90 -->
        <ins class="adsbygoogle"
            style="display:inline-block;width:1105px;height:90px"
            data-ad-client="ca-pub-9458790149381361"
            data-ad-slot="8136475858"></ins>
        <script>
            (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
        <!--google ads end-->
    </div>
</div>
<title>Farmable Today</title>

<div class="farming-schedule" id="farmingSchedule"></div>

<script>
    // ユーザーのローカルタイムゾーンに基づいて曜日、日付、時間を取得する関数
    function getLocalDateTime() {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: 'numeric',
            minute: 'numeric',
            second: 'numeric',
            timeZoneName: 'short'
        };
        return now.toLocaleString(undefined, options);
    }

    // 曜日に応じたファーマブルなテキストを取得する関数　en-US英語で表示
    function getFarmableText() {
        const dayOfWeek = new Date().toLocaleDateString('en-US', {
            weekday: 'long'
        });
        return `Farmable ${dayOfWeek}`;
    }

    // ブラウザのローカルタイムゾーンで曜日、日付、時間を表示
    function updateDateTime() {
        document.getElementById('farmingSchedule').innerHTML = `
                <h2>${getFarmableText()}</h2>
                <p>Today is ${getLocalDateTime()}</p>
            `;
    }

    // 1秒ごとに更新
    setInterval(updateDateTime, 1000);
</script>

<div class="farming-schedule">
    <!-- キャラクターのアセンション素材 -->
    <?php
    date_default_timezone_set('Asia/Tokyo'); // タイムゾーンを日本に設定

    // マスターデータ...

    $materialsData = [
        [
            'name' => 'Admonition',
            'days' => 'Monday, Thursday',
            'characters' => [
                ['name' => 'Tighnari', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Tighnari.png', 'element' => 'Dendro', 'rarity' => 5],
                ['name' => 'Traveler (Dendro)', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Traveler (Dendro).png', 'element' => 'Dendro', 'rarity' => 5],
                ['name' => 'Cyno', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Cyno.png', 'element' => 'Electro', 'rarity' => 5],
                ['name' => 'Faruzan', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Faruzan.png', 'element' => 'Anemo', 'rarity' => 4],
                ['name' => 'Candace', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Candace.png', 'element' => 'Hydro', 'rarity' => 4],
            ],
        ],
        [
            'name' => 'Freedom',
            'days' => 'Monday, Thursday',
            'characters' => [
                ['name' => 'Eula', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Eula.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Rosaria', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Rosaria.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Xingqiu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xingqiu.png', 'element' => 'Hydro', 'rarity' => 4],
            ],
        ],

        [
            'name' => 'Justice',
            'days' => 'Monday, Thursday',
            'characters' => [
                ['name' => 'Furina', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Furina.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Charlotte', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Charlotte.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Freminet', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Freminet.png', 'element' => 'Cryo', 'rarity' => 4],
            ],
        ],

        [
            'name' => 'Order',
            'days' => 'Wednesday, Saturday',
            'characters' => [
                ['name' => 'Wriothesley', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Wriothesley.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Chevreuse', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Chevreuse.png', 'element' => 'Pyro', 'rarity' => 4],
                ['name' => 'Lynette', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Lynette.png', 'element' => 'Anemo', 'rarity' => 4],
                ['name' => 'Arlecchino', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Arlecchino.png', 'element' => 'Pyro', 'rarity' => 5],

            ],
        ],
        [
            'name' => 'Prosperity',
            'days' => 'Monday, Thursday',
            'characters' => [
                ['name' => 'Keqing', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Keqing.png', 'element' => 'Electro', 'rarity' => 5],
                ['name' => 'Qiqi', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Qiqi.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Shenhe', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Shenhe.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Traveler (Geo)', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Traveler (Geo).png', 'element' => 'Geo', 'rarity' => 5],
                ['name' => 'Xiao', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xiao.png', 'element' => 'Anemo', 'rarity' => 5],
                ['name' => 'Yelan', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yelan.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Ningguang', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Ningguang.png', 'element' => 'Geo', 'rarity' => 4],
            ],
        ],
        [
            'name' => 'Transience',
            'days' => 'Monday, Thursday',
            'characters' => [
                ['name' => 'Kokomi', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kokomi.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Yoimiya', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yoimiya.png', 'element' => 'Pyro', 'rarity' => 5],
                ['name' => 'Traveler (Electro)', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Traveler (Electro).png', 'element' => 'Electro', 'rarity' => 5],
                ['name' => 'Heizou', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Heizou.png', 'element' => 'Anemo', 'rarity' => 4],
                ['name' => 'Kirara', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kirara.png', 'element' => 'Dendro', 'rarity' => 4],
                ['name' => 'Thoma', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Thoma.png', 'element' => 'Pyro', 'rarity' => 4],
            ],
        ],
        [
            'name' => 'Diligence',
            'days' => 'Tuesday, Friday',
            'characters' => [
                ['name' => 'Ganyu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Ganyu.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Hu Tao', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Hu Tao.png', 'element' => 'Pyro', 'rarity' => 5],
                ['name' => 'Kazuha', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kazuha.png', 'element' => 'Anemo', 'rarity' => 5],
                ['name' => 'Xiangling', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xiangling.png', 'element' => 'Pyro', 'rarity' => 4],
                ['name' => 'Yaoyao', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yaoyao.png', 'element' => 'Dendro', 'rarity' => 4],
                ['name' => 'Yun Jin', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yun Jin.png', 'element' => 'Geo', 'rarity' => 4],
                ['name' => 'Chongyun', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Chongyun.png', 'element' => 'Cryo', 'rarity' => 4],
            ],
        ],

        [
            'name' => 'Elegance',
            'days' => 'Tuesday, Friday',
            'characters' => [
                ['name' => 'Ayaka', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Ayaka.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Ayato', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Ayato.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Itto', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Itto.png', 'element' => 'Geo', 'rarity' => 5],
                ['name' => 'Kuki Shinobu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kuki Shinobu.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Sara', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Sara.png', 'element' => 'Electro', 'rarity' => 4],
            ],
        ],

        [
            'name' => 'Ingenuity',
            'days' => 'Tuesday, Friday',
            'characters' => [
                ['name' => 'Alhaitham', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Alhaitham.png', 'element' => 'Dendro', 'rarity' => 5],
                ['name' => 'Nahida', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Nahida.png', 'element' => 'Dendro', 'rarity' => 5],
                ['name' => 'Dori', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Dori.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Kaveh', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kaveh.png', 'element' => 'Dendro', 'rarity' => 4],
                ['name' => 'Layla', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Layla.png', 'element' => 'Cryo', 'rarity' => 4],
            ],
        ],
        [
            'name' => 'Resistance',
            'days' => 'Tuesday, Friday',
            'characters' => [
                ['name' => 'Diluc', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Diluc.png', 'element' => 'Pyro', 'rarity' => 5],
                ['name' => 'Eula', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Eula.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Jean', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Jean.png', 'element' => 'Anemo', 'rarity' => 5],
                ['name' => 'Mona', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Mona.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Noelle', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Noelle.png', 'element' => 'Geo', 'rarity' => 4],
                ['name' => 'Razor', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Razor.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Bennett', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Bennett.png', 'element' => 'Pyro', 'rarity' => 4],
            ],
        ],
        [
            'name' => 'Ballad',
            'days' => 'Wednesday, Saturday',
            'characters' => [
                ['name' => 'Albedo', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Albedo.png', 'element' => 'Geo', 'rarity' => 5],
                ['name' => 'Venti', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Venti.png', 'element' => 'Anemo', 'rarity' => 5],
                ['name' => 'Fischl', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Fischl.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Kaeya', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kaeya.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Lisa', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Lisa.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Mika', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Mika.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Rosaria', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Rosaria.png', 'element' => 'Cryo', 'rarity' => 4],
            ],
        ],

        [
            'name' => 'Gold',
            'days' => 'Wednesday, Saturday',
            'characters' => [
                ['name' => 'Baizhu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Baizhu.png', 'element' => 'Dendro', 'rarity' => 5],
                ['name' => 'Zhongli', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Zhongli.png', 'element' => 'Geo', 'rarity' => 5],
                ['name' => 'Beidou', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Beidou.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Xingqiu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xingqiu.png', 'element' => 'Hydro', 'rarity' => 4],
                ['name' => 'Xinyan', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xinyan.png', 'element' => 'Pyro', 'rarity' => 4],
                ['name' => 'Yanfei', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yanfei.png', 'element' => 'Pyro', 'rarity' => 4],
            ],
        ],
        [
            'name' => 'Light',
            'days' => 'Wednesday, Saturday',
            'characters' => [
                ['name' => 'Raiden', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Raiden.png', 'element' => 'Electro', 'rarity' => 5],
                ['name' => 'Yae Miko', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yae%20Miko.png', 'element' => 'Electro', 'rarity' => 5],
                ['name' => 'Gorou', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Gorou.png', 'element' => 'Geo', 'rarity' => 4],
                ['name' => 'Sayu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Sayu.png', 'element' => 'Anemo', 'rarity' => 4],
            ],
        ],
        [
            'name' => 'Praxis',
            'days' => 'Wednesday, Saturday',
            'characters' => [
                ['name' => 'Dehya', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Dehya.png', 'element' => 'Pyro', 'rarity' => 5],
                ['name' => 'Nilou', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Nilou.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Wanderer', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Wanderer.png', 'element' => 'Anemo', 'rarity' => 5],
                ['name' => 'Collei', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Collei.png', 'element' => 'Dendro', 'rarity' => 4],
            ],
        ],


        //新しいキャラクターの育成素材の追加

    ];

    // 本日のタレントマテリアルソート
    usort($materialsData, function ($a, $b) {
        // 名前で比較
        $nameComparison = strcmp($a['name'], $b['name']);

        // 名前が異なる場合
        if ($nameComparison !== 0) {
            return $nameComparison;
        }
    });




    // アセンション素材データを名前でソート
    usort($materialsData, function ($a, $b) {
        $nameComparison = strcmp($a['name'], $b['name']);
        if ($nameComparison !== 0) {
            return $nameComparison;
        }
    });

    // 本日の曜日を取得
    $today = date('l');
    // farming-section charactersが表示されたかどうかのフラグ
    $farmingSectionDisplayed = false;

    // 本日のアセンション素材の表示
    foreach ($materialsData as $set) {
        // 日曜日の場合は全てのアセンション素材を表示
        if ($today === 'Sunday' || in_array($today, explode(', ', $set['days']))) {
            // farming-section charactersがまだ表示されていない場合
            if (!$farmingSectionDisplayed) {
                echo "<div class='farming-section characters is-first'>"; // ← ここだけ is-first を付与
                $farmingSectionDisplayed = true; // フラグを立てて表示済みとする
                echo "  <div class='farming-list'>"; // farming-listを開始
            }

            // farming-list-itemの開始
            echo "    <div class='farming-list-item'>";
            echo "      <div class='farming-icon-wrapper'>";
            // キャラクターのタレントレベルに必要なアセンション素材のアイコン(画像)と名前を表示
            $imageName = str_replace([' ', '_'], '', $set['name']); // スペースとアンダースコアを削除
            $imageUrl = 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Farming/' . rawurlencode($imageName) . '.png';
            echo "        <img alt='{$set['name']}' class='farming-icon' src='{$imageUrl}'>";
            echo "        <p>{$set['name']}</p>"; // farming-iconの名前を表示
            echo "      </div>";
            echo "      <div class='farming-characters'>";

            foreach ($set['characters'] as $character) {

                // 画像ファイル名の作り方は「実ファイル名」に合わせる必要あり
                $characterName = str_replace([' ', '_'], '', $character['name']);

                $base = 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Characters/';

                $characterUrl = $base . rawurlencode($characterName) . '.png';
                $elementUrl   = $base . 'Element_' . rawurlencode($character['element']) . '.png';

                echo "<div class='character-info'>";
                echo "<a href='" . esc_url($characterUrl) . "' class='tierlist-portrait' style='order:-" . esc_attr($character['rarity']) . "'>";

                // ✅ ここを {$character['image']} じゃなくて $characterUrl にする
                echo "<img alt='" . esc_attr($character['name']) . "' class='tierlist-icon rarity-" . esc_attr($character['rarity']) . "' src='" . esc_url($characterUrl) . "'>";

                // ✅ 元素も新テーマへ
                echo "<img alt='" . esc_attr($character['element']) . "' class='tierlist-type' src='" . esc_url($elementUrl) . "'>";

                echo "</a>";
                echo "</div>";
            }


            echo "</div>"; // farming-charactersの終了
            echo "</div>"; // farming-list-itemの終了
        }
    }

    if ($farmingSectionDisplayed) {
        // farming-section charactersが表示されている場合
        // farming-listの終了
        echo "  </div>";
        // farming-section charactersの終了
        echo "</div>";
    }
    ?>



    <!-- 武器のアセンション素材のセクション -->
    <div class="farming-section weapons">
        <div class="farming-list">
            <h2>Weapon Ascension Materials</h2>
            <p>Covers Arrow Catalyst Claymore Sword Polearm basically.</p>
            <?php

            // 武器アセンション素材データ...

            $weaponMaterials = [
                ['name' => 'Branch', 'image' => 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Farming/Branch.png', 'days' => 'Monday, Thursday'],
                ['name' => 'Decarabian', 'image' => 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Farming/Decarabian.png', 'days' => 'Monday, Thursday'],
                ['name' => 'Guyun', 'image' => 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Farming/Guyun.png', 'days' => 'Monday, Thursday'],
                ['name' => 'Talisman of the Forest Dew', 'image' => 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Farming/Talisman_of_the_Forest_Dew.png', 'days' => 'Monday, Thursday'],

                ['name' => 'Boreal Wolf', 'image' => 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Farming/Boreal_Wolf.png', 'days' => 'Tuesday, Friday'],
                ['name' => 'Mist Veiled Elixir', 'image' => 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Farming/Mist_Veiled_Elixir.png', 'days' => 'Tuesday, Friday'],
                ['name' => 'Narukami', 'image' => 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Farming/Narukami.png', 'days' => 'Tuesday, Friday'],
                ['name' => 'Oasis Garden', 'image' => 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Farming/Oasis_Garden.png', 'days' => 'Tuesday, Friday'],

                ['name' => 'Aerosiderite', 'image' => 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Farming/Aerosiderite.png', 'days' => 'Wednesday, Saturday'],
                ['name' => 'Dandelion Gladiator', 'image' => 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Farming/Dandelion_Gladiator.png', 'days' => 'Wednesday, Saturday'],
                ['name' => 'Mask', 'image' => 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Farming/Mask.png', 'days' => 'Wednesday, Saturday'],
                ['name' => 'Scorching Might', 'image' => 'https://gamewidth.net/wp-content/themes/x7-gamewidth/images/genshin/Farming/Scorching_Might.png', 'days' => 'Wednesday, Saturday'],
            ];



            // 日曜日の場合は全ての武器アセンション素材を表示
            if ($today === 'Sunday') {
                $todayWeaponMaterials = $weaponMaterials;
                echo '<p>ALL Weapon Ascension Materials Available in Sunday</p>';
            } else {
                $todayWeaponMaterials = array_filter($weaponMaterials, function ($weapon) use ($today) {
                    $days = explode(', ', $weapon['days']);
                    return in_array($today, $days);
                });
            }

            if (!empty($todayWeaponMaterials)) {
                foreach ($todayWeaponMaterials as $weapon) {
                    echo '<div class="farming-list-item">';
                    echo '  <div class="farming-icon-wrapper">';
                    echo '    <img class="farming-icon" src="' . $weapon['image'] . '" alt="' . $weapon['name'] . '">';
                    echo '    <p>' . $weapon['name'] . '</p>';
                    echo '  </div>';
                    echo '</div>';
                }
            } else {
                echo '<p>今日の武器データはありません。</p>';
            }
            ?>
        </div>
    </div>

    <div class="wrapper-lb1">
        <div id="nn_lb1" data-google-query-id="pub-9458790149381361">
            <!--google ads--><!-- ディスプレイ広告 1,105*90 -->
            <ins class="adsbygoogle"
                style="display:inline-block;width:1105px;height:90px"
                data-ad-client="ca-pub-9458790149381361"
                data-ad-slot="8136475858"></ins>
            <script>
                (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
            <!--google ads end-->
        </div>
    </div>

    <?php
    /**
     * Character Materials (API) -> Material -> Characters 逆引き表示
     * API: https://gamewidth.net/wp-json/gwc/v1/characters
     */

    $cache_key = 'gwc_characters_v1_cache';
    $chars = get_transient($cache_key);

    if ($chars === false) {
        $api_url  = home_url('/wp-json/gwc/v1/characters'); // 同一ドメインならこれでOK
        $response = wp_remote_get($api_url, [
            'timeout' => 10,
            'headers' => ['Accept' => 'application/json'],
        ]);

        if (is_wp_error($response)) {
            echo '<p class="notice notice-error">Characters API error: ' . esc_html($response->get_error_message()) . '</p>';
            return;
        }

        $code = (int) wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);

        if ($code !== 200 || !$body) {
            echo '<p class="notice notice-error">Characters API error: HTTP ' . esc_html((string)$code) . '</p>';
            return;
        }

        $chars = json_decode($body, true);
        if (!is_array($chars)) {
            echo '<p class="notice notice-error">Characters API error: invalid JSON</p>';
            return;
        }

        // 12時間キャッシュ（必要なら調整）
        set_transient($cache_key, $chars, 12 * HOUR_IN_SECONDS);
    }

    /**
     * 素材 -> キャラ一覧 のMapを作る
     */
    $materials_map = [];

    foreach ($chars as $item) {
        $meta = $item['meta'] ?? [];
        $char_id   = $item['id'] ?? 0;
        $char_link = $item['link'] ?? '';

        $char_name    = $meta['_gwc_char_name'] ?? '';
        $portrait     = $meta['_gwc_portrait'] ?? '';
        $element_icon = $meta['_gwc_element_icon'] ?? '';
        $rarity       = isset($meta['_gwc_char_rarity']) ? (int)$meta['_gwc_char_rarity'] : 0;

        $materials = $meta['_gwc_materials'] ?? [];
        if (!$char_name || !is_array($materials)) continue;

        foreach ($materials as $m) {
            $m_name = $m['name'] ?? '';
            $m_icon = $m['icon'] ?? '';

            if ($m_name === '') continue;

            if (!isset($materials_map[$m_name])) {
                $materials_map[$m_name] = [
                    'name'       => $m_name,
                    'image_url'  => $m_icon,
                    'characters' => [], // 後でユニーク化
                ];
            } elseif (empty($materials_map[$m_name]['image_url']) && $m_icon) {
                $materials_map[$m_name]['image_url'] = $m_icon;
            }

            // 同名キャラ(多言語/重複投稿)が混ざる可能性があるのでユニークキーで保持
            $u = $char_id ? ($char_name . '|' . $char_id) : $char_name;

            $materials_map[$m_name]['characters'][$u] = [
                'name'         => $char_name,
                'icon'         => $portrait,
                'rarity'       => $rarity,
                'element_icon' => $element_icon,
                'link'         => $char_link,
            ];
        }
    }

    // 素材名でソート
    $materials = array_values($materials_map);
    usort($materials, function ($a, $b) {
        return strcmp($a['name'], $b['name']);
    });

    echo "<div class='farming-section characters is-second'>";
    echo "  <h2>Character Talents Materials</h2>";
    echo "  <div class='farming-list'>";

    foreach ($materials as $materialData) {
        $matName = $materialData['name'];
        $matImg  = $materialData['image_url'] ?? '';

        // アイコンが空なら、従来ルールで補完（必要なら）
        if (!$matImg) {
            $fallback = 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/' .
                rawurlencode(str_replace(' ', '_', $matName)) . '.png';
            $matImg = $fallback;
        }

        echo "    <div class='farming-list-item'>";
        echo "      <div class='farming-icon-wrapper'>";
        echo "        <img class='farming-icon' src='" . esc_url($matImg) . "' alt='" . esc_attr($matName) . "'>";
        echo "        <p>" . esc_html($matName) . "</p>";
        echo "      </div>";
        echo "      <div class='farming-characters'>";

        $chars_for_mat = array_values($materialData['characters'] ?? []);

        // レア度 desc → 名前 asc で並べる（CSS order も併用）
        usort($chars_for_mat, function ($a, $b) {
            $ra = (int)($a['rarity'] ?? 0);
            $rb = (int)($b['rarity'] ?? 0);
            if ($ra !== $rb) return $rb <=> $ra;
            return strcmp($a['name'] ?? '', $b['name'] ?? '');
        });

        foreach ($chars_for_mat as $ch) {
            $name   = $ch['name'] ?? '';
            $icon   = $ch['icon'] ?? '';
            $rarity = (int)($ch['rarity'] ?? 0);
            $eicon  = $ch['element_icon'] ?? '';
            $link   = $ch['link'] ?? '';

            // クリック先：キャラ記事（無ければ画像へ）
            $href = $link ?: $icon;

            echo "        <a class='tierlist-portrait' href='" . esc_url($href) . "' style='order:-" . esc_attr((string)$rarity) . "'>";

            if ($icon) {
                echo "          <img class='tierlist-icon rarity-" . esc_attr((string)$rarity) . "' src='" . esc_url($icon) . "' alt='" . esc_attr($name) . "'>";
            }

            if ($eicon) {
                echo "          <img class='tierlist-type' src='" . esc_url($eicon) . "' alt=''>";
            }

            echo "        </a>";
        }

        echo "      </div>";
        echo "    </div>";
    }

    echo "  </div>";
    echo "</div>";
    ?>


    <?php
    // キャラクターのデータを連想配列で定義
    $materialsData = [
        [
            'name' => 'Admonition',
            'days' => 'Monday, Thursday',
            'characters' => [
                ['name' => 'Candace', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Candace.png', 'element' => 'Hydro', 'rarity' => 4],
                ['name' => 'Cyno', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Cyno.png', 'element' => 'Electro', 'rarity' => 5],
                ['name' => 'Faruzan', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Faruzan.png', 'element' => 'Anemo', 'rarity' => 4],
                ['name' => 'Tighnari', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Tighnari.png', 'element' => 'Dendro', 'rarity' => 5],
                ['name' => 'Traveler (Dendro)', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Traveler (Dendro).png', 'element' => 'Dendro', 'rarity' => 5],
            ],
        ],
        [
            'name' => 'Freedom',
            'days' => 'Monday, Thursday',
            'characters' => [
                ['name' => 'Eula', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Eula.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Rosaria', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Rosaria.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Xingqiu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xingqiu.png', 'element' => 'Hydro', 'rarity' => 4],
            ],
        ],

        [
            'name' => 'Justice',
            'days' => 'Monday, Thursday',
            'characters' => [
                ['name' => 'Charlotte', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Charlotte.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Freminet', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Freminet.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Furina', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Furina.png', 'element' => 'Hydro', 'rarity' => 5],
            ],
        ],

        [
            'name' => 'Prosperity',
            'days' => 'Monday, Thursday',
            'characters' => [
                ['name' => 'Keqing', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Keqing.png', 'element' => 'Electro', 'rarity' => 5],
                ['name' => 'Ningguang', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Ningguang.png', 'element' => 'Geo', 'rarity' => 4],
                ['name' => 'Qiqi', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Qiqi.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Shenhe', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Shenhe.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Traveler (Geo)', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Traveler (Geo).png', 'element' => 'Geo', 'rarity' => 5],
                ['name' => 'Xiao', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xiao.png', 'element' => 'Anemo', 'rarity' => 5],
                ['name' => 'Yelan', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yelan.png', 'element' => 'Hydro', 'rarity' => 5],
            ],
        ],
        [
            'name' => 'Transience',
            'days' => 'Monday, Thursday',
            'characters' => [
                ['name' => 'Heizou', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Heizou.png', 'element' => 'Anemo', 'rarity' => 4],
                ['name' => 'Kirara', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kirara.png', 'element' => 'Dendro', 'rarity' => 4],
                ['name' => 'Kokomi', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kokomi.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Thoma', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Thoma.png', 'element' => 'Pyro', 'rarity' => 4],
                ['name' => 'Traveler (Electro)', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Traveler (Electro).png', 'element' => 'Electro', 'rarity' => 5],
                ['name' => 'Yoimiya', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yoimiya.png', 'element' => 'Pyro', 'rarity' => 5],
            ],
        ],

        [
            'name' => 'Elegance',
            'days' => 'Tuesday, Friday',
            'characters' => [
                ['name' => 'Ayaka', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Ayaka.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Ayato', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Ayato.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Itto', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Itto.png', 'element' => 'Geo', 'rarity' => 5],
                ['name' => 'Kuki Shinobu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kuki Shinobu.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Sara', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Sara.png', 'element' => 'Electro', 'rarity' => 4],
            ],
        ],

        [
            'name' => 'Ingenuity',
            'days' => 'Tuesday, Friday',
            'characters' => [
                ['name' => 'Alhaitham', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Alhaitham.png', 'element' => 'Dendro', 'rarity' => 5],
                ['name' => 'Dori', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Dori.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Kaveh', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kaveh.png', 'element' => 'Dendro', 'rarity' => 4],
                ['name' => 'Layla', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Layla.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Nahida', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Nahida.png', 'element' => 'Dendro', 'rarity' => 5],
            ],
        ],
        [
            'name' => 'Resistance',
            'days' => 'Tuesday, Friday',
            'characters' => [
                ['name' => 'Bennett', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Bennett.png', 'element' => 'Pyro', 'rarity' => 4],
                ['name' => 'Diluc', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Diluc.png', 'element' => 'Pyro', 'rarity' => 5],
                ['name' => 'Eula', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Eula.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Jean', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Jean.png', 'element' => 'Anemo', 'rarity' => 5],
                ['name' => 'Mona', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Mona.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Noelle', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Noelle.png', 'element' => 'Geo', 'rarity' => 4],
                ['name' => 'Razor', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Razor.png', 'element' => 'Electro', 'rarity' => 4],
            ],
        ],
        [
            'name' => 'Ballad',
            'days' => 'Wednesday, Saturday',
            'characters' => [
                ['name' => 'Albedo', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Albedo.png', 'element' => 'Geo', 'rarity' => 5],
                ['name' => 'Fischl', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Fischl.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Kaeya', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kaeya.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Lisa', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Lisa.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Mika', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Mika.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Rosaria', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Rosaria.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Venti', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Venti.png', 'element' => 'Anemo', 'rarity' => 5],
            ],
        ],

        [
            'name' => 'Gold',
            'days' => 'Wednesday, Saturday',
            'characters' => [
                ['name' => 'Baizhu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Baizhu.png', 'element' => 'Dendro', 'rarity' => 5],
                ['name' => 'Beidou', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Beidou.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Xingqiu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xingqiu.png', 'element' => 'Hydro', 'rarity' => 4],
                ['name' => 'Xinyan', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xinyan.png', 'element' => 'Pyro', 'rarity' => 4],
                ['name' => 'Yanfei', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yanfei.png', 'element' => 'Pyro', 'rarity' => 4],
                ['name' => 'Zhongli', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Zhongli.png', 'element' => 'Geo', 'rarity' => 5],
            ],
        ],
        [
            'name' => 'Light',
            'days' => 'Wednesday, Saturday',
            'characters' => [
                ['name' => 'Gorou', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Gorou.png', 'element' => 'Geo', 'rarity' => 4],
                ['name' => 'Raiden', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Raiden.png', 'element' => 'Electro', 'rarity' => 5],
                ['name' => 'Sayu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Sayu.png', 'element' => 'Anemo', 'rarity' => 4],
                ['name' => 'Yae Miko', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yae%20Miko.png', 'element' => 'Electro', 'rarity' => 5],
            ],
        ],
        [
            'name' => 'Praxis',
            'days' => 'Wednesday, Saturday',
            'characters' => [
                ['name' => 'Collei', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Collei.png', 'element' => 'Dendro', 'rarity' => 4],
                ['name' => 'Dehya', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Dehya.png', 'element' => 'Pyro', 'rarity' => 5],
                ['name' => 'Nilou', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Nilou.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Wanderer', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Wanderer.png', 'element' => 'Anemo', 'rarity' => 5],
            ],
        ],



        [
            'name' => 'Bloodjade Branch',
            'days' => 'Azhdaha',
            'characters' => [
                ['name' => 'Ayaka', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Ayaka.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Dori', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Dori.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Yanfei', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yanfei.png', 'element' => 'Pyro', 'rarity' => 4],
            ],
        ],
        [
            'name' => "Dragon Lord's Crown",
            'days' => 'Azhdaha',
            'characters' => [
                ['name' => 'Eula', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Eula.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Traveler (Electro)', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Traveler%20(Electro).png', 'element' => 'Electro', 'rarity' => 5],
                ['name' => 'Yoimiya', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yoimiya.png', 'element' => 'Pyro', 'rarity' => 5],
            ],
        ],
        [
            'name' => 'Gilded Scale',
            'days' => 'Azhdaha',
            'characters' => [
                ['name' => 'Kazuha', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kazuha.png', 'element' => 'Anemo', 'rarity' => 5],
                ['name' => 'Sayu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Sayu.png', 'element' => 'Anemo', 'rarity' => 4],
                ['name' => 'Yelan', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yelan.png', 'element' => 'Hydro', 'rarity' => 5],
            ],
        ],
        [
            'name' => 'Tail of Boreas',
            'days' => 'Andrius',
            'characters' => [
                ['name' => 'Qiqi', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Qiqi.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Traveler (Geo)', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Traveler%20(Geo).png', 'element' => 'Geo', 'rarity' => 5],
                ['name' => 'Venti', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Venti.png', 'element' => 'Anemo', 'rarity' => 5],
                ['name' => 'Xingqiu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xingqiu.png', 'element' => 'Hydro', 'rarity' => 4],
            ],
        ],
        [
            'name' => 'Ring of Boreas',
            'days' => 'Andrius',
            'characters' => [
                ['name' => 'Barbara', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Barbara.png', 'element' => 'Hydro', 'rarity' => 4],
                ['name' => 'Keqing', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Keqing.png', 'element' => 'Electro', 'rarity' => 5],
                ['name' => 'Klee', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Klee.png', 'element' => 'Pyro', 'rarity' => 5],
                ['name' => 'Mona', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Mona.png', 'element' => 'Hydro', 'rarity' => 5],
            ],
        ],

        [
            'name' => 'Spirit Locket of Boreas',
            'days' => 'Andrius',
            'characters' => [
                ['name' => 'Fischl', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Fischl.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Kaeya', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kaeya.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Ningguang', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Ningguang.png', 'element' => 'Geo', 'rarity' => 4],
                ['name' => 'Sucrose', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Sucrose.png', 'element' => 'Anemo', 'rarity' => 4],
            ],
        ],
        [
            'name' => "Dvalin's Plume",
            'days' => 'Dvalin',
            'characters' => [
                ['name' => 'Bennett', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Bennett.png', 'element' => 'Pyro', 'rarity' => 4],
                ['name' => 'Diluc', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Diluc.png', 'element' => 'Pyro', 'rarity' => 5],
                ['name' => 'Jean', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Jean.png', 'element' => 'Anemo', 'rarity' => 5],
            ],
        ],


        [
            'name' => "Dvalin's Claw",
            'days' => 'Dvalin',
            'characters' => [
                ['name' => 'Lisa', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Lisa.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Noelle', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Noelle.png', 'element' => 'Geo', 'rarity' => 4],
                ['name' => 'Razor', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Razor.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Xiangling', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xiangling.png', 'element' => 'Pyro', 'rarity' => 4],
            ],
        ],
        [
            'name' => "Dvalin's Sigh",
            'days' => 'Dvalin',
            'characters' => [
                ['name' => 'Amber', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Amber.png', 'element' => 'Pyro', 'rarity' => 4],
                ['name' => 'Beidou', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Beidou.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Chongyun', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Chongyun.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Traveler (Anemo)', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Traveler (Anemo).png', 'element' => 'Anemo', 'rarity' => 5],
            ],
        ],
        [
            'name' => "Tusk of Monoceros Caeli",
            'days' => 'Tartaglia',
            'characters' => [
                ['name' => 'Albedo', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Albedo.png', 'element' => 'Geo', 'rarity' => 5],
                ['name' => 'Xinyan', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xinyan.png', 'element' => 'Pyro', 'rarity' => 4],
                ['name' => 'Zhongli', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Zhongli.png', 'element' => 'Geo', 'rarity' => 5],
            ],
        ],
        [
            'name' => "Shard of a Foul Legacy",
            'days' => 'Tartaglia',
            'characters' => [
                ['name' => 'Childe', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Childe.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Diona', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Diona.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Hu Tao', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Hu Tao.png', 'element' => 'Pyro', 'rarity' => 5],
            ],
        ],
        [
            'name' => "Shadow of the Warrior",
            'days' => 'Tartaglia',
            'characters' => [
                ['name' => 'Ganyu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Ganyu.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Rosaria', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Rosaria.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Xiao', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xiao.png', 'element' => 'Anemo', 'rarity' => 5],
            ],
        ],
        [
            'name' => "Ashen Heart",
            'days' => 'Signora',
            'characters' => [
                ['name' => 'Itto', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Itto.png', 'element' => 'Geo', 'rarity' => 5],
                ['name' => 'Sara', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Sara.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Yun Jin', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yun Jin.png', 'element' => 'Geo', 'rarity' => 4],
            ],
        ],
        [
            'name' => "Hellfire Butterfly",
            'days' => 'Signora',
            'characters' => [
                ['name' => 'Kokomi', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kokomi.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Shenhe', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Shenhe.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Thoma', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Thoma.png', 'element' => 'Pyro', 'rarity' => 4],
            ],
        ],

        [
            'name' => "Molten Momentt",
            'days' => 'Signora',
            'characters' => [
                ['name' => 'Aloy', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Aloy.png', 'element' => 'Cryo', 'rarity' => 5],
                ['name' => 'Gorou', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Gorou.png', 'element' => 'Geo', 'rarity' => 5],
                ['name' => 'Raiden', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Raiden.png', 'element' => 'Electro', 'rarity' => 5],
            ],
        ],

        [
            'name' => "The Meaning of Aeons",
            'days' => 'Oneiric Euthymia',
            'characters' => [
                ['name' => 'Heizou', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Heizou.png', 'element' => 'Anemo', 'rarity' => 4],
                ['name' => 'Tighnari', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Tighnari.png', 'element' => 'Dendro', 'rarity' => 5],
                ['name' => 'Yae Miko', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yae%20Miko.png', 'element' => 'Electro', 'rarity' => 5],
            ],
        ],

        [
            'name' => "Mudra of the Malefic General",
            'days' => 'Oneiric Euthymia',
            'characters' => [
                ['name' => 'Ayato', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Ayato.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Cyno', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Cyno.png', 'element' => 'Electro', 'rarity' => 5],
                ['name' => 'Traveler (Dendro)', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Traveler%20(Dendro).png', 'element' => 'Dendro', 'rarity' => 5],
            ],
        ],

        [
            'name' => "Tears of the Calamitous God",
            'days' => 'Oneiric Euthymia',
            'characters' => [
                ['name' => 'Candace', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Candace.png', 'element' => 'Hydro', 'rarity' => 4],
                ['name' => 'Collei', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Collei.png', 'element' => 'Dendro', 'rarity' => 4],
                ['name' => 'Kuki Shinobu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kuki%20Shinobu.png', 'element' => 'Electro', 'rarity' => 4],
                ['name' => 'Nilou', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Nilou.png', 'element' => 'Hydro', 'rarity' => 5],
            ],
        ],
        [
            'name' => "Puppet Strings",
            'days' => 'Joururi Workshop',
            'characters' => [
                ['name' => 'Dehya', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Dehya.png', 'element' => 'Pyro', 'rarity' => 5],
                ['name' => 'Faruzan', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Faruzan.png', 'element' => 'Anemo', 'rarity' => 4],
                ['name' => 'Nahida', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Nahida.png', 'element' => 'Dendro', 'rarity' => 5],
            ],
        ],
        [
            'name' => "Mirror of Mushin",
            'days' => 'Joururi Workshop',
            'characters' => [
                ['name' => 'Alhaitham', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Alhaitham.png', 'element' => 'Dendro', 'rarity' => 5],
                ['name' => 'Layla', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Layla.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Mika', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Mika.png', 'element' => 'Cryo', 'rarity' => 4],
            ],
        ],
        [
            'name' => "Daka's Bell",
            'days' => 'Joururi Workshop',
            'characters' => [
                ['name' => 'Wanderer', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Wanderer.png', 'element' => 'Anemo', 'rarity' => 5],
                ['name' => 'Yaoyao', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Yaoyao.png', 'element' => 'Dendro', 'rarity' => 4],
            ],
        ],
        [
            'name' => "Worldspan Fern",
            'days' => 'The Realm of Beginnings',
            'characters' => [
                ['name' => 'Baizhu', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Baizhu.png', 'element' => 'Dendro', 'rarity' => 5],
                ['name' => 'Freminet', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Freminet.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Traveler (Hydro)', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Traveler%20(Hydro).png', 'element' => 'Hydro', 'rarity' => 5],
            ],
        ],
        [
            'name' => "Primordial Greenbloom",
            'days' => 'The Realm of Beginnings',
            'characters' => [
                ['name' => 'Kaveh', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kaveh.png', 'element' => 'Dendro', 'rarity' => 4],
                ['name' => 'Lyney', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Lyney.png', 'element' => 'Pyro', 'rarity' => 5],
                ['name' => 'Wriothesley', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Wriothesley.png', 'element' => 'Cryo', 'rarity' => 5],
            ],
        ],
        [
            'name' => "Everamber",
            'days' => 'The Realm of Beginnings',
            'characters' => [
                ['name' => 'Kirara', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Kirara.png', 'element' => 'Dendro', 'rarity' => 4],
                ['name' => 'Lynette', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Lynette.png', 'element' => 'Anemo', 'rarity' => 4],
                ['name' => 'Neuvillette', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Neuvillette.png', 'element' => 'Hydro', 'rarity' => 5],
            ],
        ],
        [
            'name' => "Lightless Eye of the Maelstrom",
            'days' => 'All-Devouring Narwhal',
            'characters' => [
                ['name' => 'Chevreuse', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Chevreuse.png', 'element' => 'Pyro', 'rarity' => 4],
            ],
        ],
        [
            'name' => "Lightless Mass",
            'days' => 'All-Devouring Narwhal',
            'characters' => [
                ['name' => 'Furina', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Furina.png', 'element' => 'Hydro', 'rarity' => 5],
                ['name' => 'Gaming', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Gaming.png', 'element' => 'Pyro', 'rarity' => 4],
            ],
        ],
        [
            'name' => "Lightless Silk String",
            'days' => 'All-Devouring Narwhal',
            'characters' => [
                ['name' => 'Charlotte', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Charlotte.png', 'element' => 'Cryo', 'rarity' => 4],
                ['name' => 'Navia', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Navia.png', 'element' => 'Geo', 'rarity' => 5],
            ],
        ],
        [
            'name' => 'Cloudseam Scale',
            'days' => 'Solitary Suanni',
            'characters' => [
                ['name' => 'Xianyun', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Xianyun.png', 'element' => 'Anemo', 'rarity' => 5],
            ],
        ],

    ];


    // 本日のタレントマテリアルソート
    usort($materialsData, function ($a, $b) {
        // rarity で比較
        $rarityComparison = $b['characters'][0]['rarity'] - $a['characters'][0]['rarity'];

        // rarity が異なる場合
        if ($rarityComparison !== 0) {
            return $rarityComparison;
        }

        // rarity が同じ場合は name で昇順に比較
        return strcmp($a['name'], $b['name']);
    });

    // ▼ここから置換（ReactTableヘッダー〜最後の3閉じタグまで全削除して、このブロックを貼る）
    echo "<div class='farming-section characters is-second'>";
    echo "  <div class='farming-list'>";

    foreach ($materialsData as $materialData) {
        $matName = $materialData['name'];
        $matImg  = 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/' . rawurlencode(str_replace(' ', '_', $matName)) . '.png';

        echo "    <div class='farming-list-item'>";
        echo "      <div class='farming-icon-wrapper'>";
        echo "        <img class='farming-icon' src='{$matImg}' alt='" . esc_attr($matName) . "'>";
        echo "        <p>{$matName}</p>";
        echo "      </div>";
        echo "      <div class='farming-characters'>";

        foreach ($materialData['characters'] as $ch) {
            $rarity = isset($ch['rarity']) ? (int)$ch['rarity'] : 0;
            $name   = $ch['name'];
            // 画像キーは 'image' or 'icon' どちらでも対応
            $icon   = $ch['image'] ?? ($ch['icon'] ?? '');
            $elem   = $ch['element'] ?? '';

            $href   = 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/' . rawurlencode(str_replace(' ', '_', $name)) . '.png';

            echo "        <a class='tierlist-portrait' href='{$href}' style='order:-{$rarity}'>";
            if ($icon) {
                echo "          <img class='tierlist-icon rarity-{$rarity}' src='{$icon}' alt='" . esc_attr($name) . "'>";
            }
            if ($elem !== '') {
                $elemImg = 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Element_' . rawurlencode($elem) . '.png';
                echo "          <img class='tierlist-type' src='{$elemImg}' alt='" . esc_attr($elem) . "'>";
            }
            echo "        </a>";
        }

        echo "      </div>";
        echo "    </div>";
    }

    echo "  </div>";
    echo "</div>";
    // ▲ここまで置換

    ?>
    <div class="wrapper-lb1">
        <div id="nn_lb1" data-google-query-id="pub-9458790149381361">
            <!-- Google Ads --><!-- ディスプレイ広告 1,105*90 -->
            <ins class="adsbygoogle" style="display:inline-block;width:1105px;height:90px" data-ad-client="ca-pub-9458790149381361" data-ad-slot="8136475858"></ins>
            <script>
                (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
            <!-- Google Ads end -->
        </div>
    </div>

    <h2 style="margin-top:30px">Weapon Ascension Materials</h2>
    <div class="ReactTable table multi-char">
        <div class="rt-table" role="grid">
            <div class="rt-thead -header" style="min-width:200px">
                <div class="rt-tr" role="row">
                    <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="flex: 100 0 auto; width: 100px;">
                        <div class="">Material</div>
                    </div>
                    <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="flex: 100 0 auto; width: 100px;">
                        <div class="">Days</div>
                    </div>
                </div>
            </div>
            <div class="rt-tbody" style="min-width:200px">
                <?php
                $materials = [
                    ['name' => 'Branch', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/Branch.png', 'days' => 'Monday, Thursday'],
                    ['name' => 'Decarabian', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/Decarabian.png', 'days' => 'Monday, Thursday'],
                    ['name' => 'Guyun', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/Guyun.png', 'days' => 'Monday, Thursday'],
                    ['name' => 'Talisman of the Forest Dew', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/Talisman_of_the_Forest_Dew.png', 'days' => 'Monday, Thursday'],
                    ['name' => 'Boreal Wolf', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/Boreal_Wolf.png', 'days' => 'Tuesday, Friday'],
                    ['name' => 'Mist Veiled Elixir', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/Mist_Veiled_Elixir.png', 'days' => 'Tuesday, Friday'],
                    ['name' => 'Narukami', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/Narukami.png', 'days' => 'Tuesday, Friday'],
                    ['name' => 'Oasis Garden', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/Oasis_Garden.png', 'days' => 'Tuesday, Friday'],
                    ['name' => 'Aerosiderite', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/Aerosiderite.png', 'days' => 'Wednesday, Saturday'],
                    ['name' => 'Dandelion Gladiator', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/Dandelion_Gladiator.png', 'days' => 'Wednesday, Saturday'],
                    ['name' => 'Mask', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/Mask.png', 'days' => 'Wednesday, Saturday'],
                    ['name' => 'Scorching Might', 'image' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Farming/Scorching_Might.png', 'days' => 'Wednesday, Saturday'],
                ];

                foreach ($materials as $material) {
                    echo '<div class="rt-tr-group" role="rowgroup">';
                    echo '<div class="rt-tr" role="row">';
                    echo '<div class="rt-td" role="gridcell" style="flex: 100 0 auto; width: 100px;"><img class="table-image potion" src="' . $material['image'] . '" alt="' . $material['name'] . '">' . $material['name'] . '</div>';
                    echo '<div class="rt-td" role="gridcell" style="flex: 100 0 auto; width: 100px;">' . $material['days'] . '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
        <div class="-loading">
            <div class="-loading-inner">Loading...</div>
        </div>
    </div>


    <?php get_footer('home1'); ?>