<?php
/*
Template Name: TEST Genshin Impact Customize Characters Page
*/

get_header(); ?>




<div class="character-content">
    <div class="wrapper-lb1">
        <div id="nn_lb1" data-google-query-id="pub-9458790149381361">
            <!-- Google Ads --><!-- ディスプレイ広告 1,105*90 -->
            <ins class="adsbygoogle"
                 style="display:inline-block;width:1105px;height:90px"
                 data-ad-client="ca-pub-9458790149381361"
                 data-ad-slot="8136475858"></ins>
            <script>
                (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
            <!-- Google Ads end -->
        </div>
    </div>

    <!-- フィルター検索フォーム -->
    <div class="content-filters">
        <div class="search ml-auto">
            <div class="search-icon"></div>
            <input class="search-input" type="text" placeholder="Search for a character..." value="">
            <div class="search-close"></div>
        </div>
    </div>

<div class="tierlist-controls">
    <div class="tierlist-disclaimer">Build your own custom tier list and share it with your community!
    </div>
    <div class="button btn full d-lg-none" style="margin-bottom:0">Create Your Own on PC!
    </div>
    <div class="button btn d-none d-lg-flex">
        <img src="https://rerollcdn.com/WOW/UI/reset_icon.svg" alt="clear">Clear</div>
        <div class="button btn d-none d-lg-flex">
        <img src="https://rerollcdn.com/WOW/UI/share_icon.svg" alt="share">Share</div>
        </div>

<div class="filters">
    <div class="filters-list">
        <?php
        // 各フィルターカテゴリーのアイテムをまとめた連想配列
        $filterCategories = [
            "Rarity" => [
                ["alt" => "4", "src" => "rarity_4.png", "filter" => "4"],
                ["alt" => "5", "src" => "rarity_5.png", "filter" => "5"],
            ],
            "Element" => [
                ["alt" => "Anemo", "src" => "element_anemo.png", "filter" => "Anemo"],
                ["alt" => "Cryo", "src" => "element_cryo.png", "filter" => "Cryo"],
                ["alt" => "Electro", "src" => "element_electro.png", "filter" => "Electro"],
                ["alt" => "Dendro", "src" => "element_dendro.png", "filter" => "Dendro"],
                ["alt" => "Geo", "src" => "element_geo.png", "filter" => "Geo"],
                ["alt" => "Hydro", "src" => "element_hydro.png", "filter" => "Hydro"],
                ["alt" => "Pyro", "src" => "element_pyro.png", "filter" => "Pyro"]
            ],
            "Weapon" => [
                ["alt" => "Bow", "src" => "weapon_bow.png", "filter" => "Bow"],
                ["alt" => "Catalyst", "src" => "weapon_catalyst.png", "filter" => "Catalyst"],
                ["alt" => "Claymore", "src" => "weapon_claymore.png", "filter" => "Claymore"],
                ["alt" => "Polearm", "src" => "weapon_polearm.png", "filter" => "Polearm"],
                ["alt" => "Sword", "src" => "weapon_sword.png", "filter" => "Sword"]
            ]
        ];

        // 各フィルターカテゴリーに対してフィルターアイテムを出力
        foreach ($filterCategories as $category => $items) {
            echo '<div class="category-' . strtolower($category) . '">';
            echo '<h2>' . $category . '</h2>';
            outputFilterItems($items);
            echo '</div>';
        }
        ?>
    </div>


    <?php
    // 各フィルターカテゴリーのアイテムを出力する関数
    function outputFilterItems($items) {
        foreach ($items as $item) {
            $imgSrc = get_template_directory_uri() . '/images/genshin/' . $item["src"];
            echo '<img class="filters-item" alt="' . $item["alt"] . '" src="' . $imgSrc . '" filter="' . $item["filter"] . '">';
        }
    }
    ?>



<?php
    // ドロップゾーンのHTML生成
    function generateDropzoneRow($tier) {
        return '
            <div class="dropzone-row">
                <div class="dropzone-title ' . $tier . '">' . $tier . '</div>
                <div class="dropzone-characters d-none d-md-flex" tier="' . $tier . '"></div>
                <div class="dropzone-characters --mobile d-md-none" tier="' . $tier . '"></div>
            </div>';
    }

    // ドロップゾーンのHTML生成
    function generateDropzone() {
        $tiers = ['S', 'A', 'B', 'C', 'D'];
        $dropzoneHTML = '<div class="tierlist-dropzone">';
        foreach ($tiers as $tier) {
            $dropzoneHTML .= generateDropzoneRow($tier);
        }
        $dropzoneHTML .= '</div>';
        echo $dropzoneHTML;
    }

    generateDropzone();
    ?>　


<style>
        .character-portrait {
            cursor: move; /* カーソルを移動に変更 */
        }
    </style>


<div class="character-list">
    <?php
    $characters = get_genshin_characters();

    if (!empty($characters) && is_array($characters)) {
        foreach ($characters as $name => $info) :
            $elementFilter = strtolower($info['element']);
            $rarityFilter = strtolower(substr($info['rarity'], -1));
            $weaponFilter = isset($info['weapon']) ? strtolower($info['weapon']) : '';
    ?>
    <div class="character-portrait ui-draggable" filter="<?php echo $elementFilter . ' ' . $rarityFilter . ' ' . $weaponFilter; ?>">
        <a href="https://kaztokyo.sakura.ne.jp/genshin-impact/genshin-impact-blog-<?php echo strtolower($name); ?>-best-build">
            <img class="character-icon <?php echo $info['rarity']; ?>" src="<?php echo get_template_directory_uri(); ?>/images/genshin/Characters/<?php echo $name; ?>.png" width="70px" height="70px" alt="<?php echo $name; ?>">
            <img class="character-type" src="<?php echo get_template_directory_uri(); ?>/images/genshin/Characters/Element_<?php echo ucfirst($elementFilter); ?>.png" width="24px" height="24px" alt="<?php echo ucfirst($elementFilter); ?>">
            <div class="character-name"><?php echo $name; ?></div>
        </a>
    </div>
    <?php endforeach;
    }
    ?>
</div><!-- ディスプレイ広告 縦長 レスポンシブル -->
    <ins class="adsbygoogle"
         style="display:block"
         data-ad-client="ca-pub-9458790149381361"
         data-ad-slot="1273600322"
         data-ad-format="auto"
         data-full-width-responsive="true"></ins>
    <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
    </script>






    <?php get_footer('home1'); ?>
