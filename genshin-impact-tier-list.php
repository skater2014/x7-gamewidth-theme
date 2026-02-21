<?php
/*
Template Name: 1000TESTGenshin-Impact-tier-list Page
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

<!-- フィルターの追加 -->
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
            echo '<div>' . $category . '</div>';
            outputFilterItems($items);
            echo '</div>';
        }
        ?>
    </div>
</div>

<?php
// 各フィルターカテゴリーのアイテムを出力する関数
function outputFilterItems($items) {
    foreach ($items as $item) {
        $imgSrc = get_template_directory_uri() . '/images/genshin/' . $item["src"];
        echo '<img class="filters-item" alt="' . $item["alt"] . '" src="' . $imgSrc . '" data-filter="' . $item["filter"] . '">';
    }
}
?>

    <!-- ドロップゾーンのHTML生成 -->
    <?php
        // ドロップゾーンの行を生成する関数
        function generateDropzoneRow($tier) {
            // 開始タグ
            $html = '<div class="dropzone-row">';

            // ドロップゾーンのタイトル
            $html .= '<div class="dropzone-title ' . $tier . '">' . $tier . '</div>';

            // ドロップゾーン内のキャラクターを収める要素
            $html .= '<div class="dropzone-characters d-flex" id="tier-' . $tier . '" ondrop="drop(event)" ondragover="allowDrop(event)"></div>';

            // モバイル用のドロップゾーン内のキャラクターを収める要素
            $html .= '<div class="dropzone-characters --mobile d-md-none" id="tier-mobile-' . $tier . '" ondrop="drop(event)" ondragover="allowDrop(event)"></div>';

            // 終了タグ
            $html .= '</div>';

            // 生成したHTMLを返す
            return $html;
        }

        // ドロップゾーン全体を生成する関数
        function generateDropzone() {
            // ティア（ランク）のリスト
            $tiers = ['S', 'A', 'B', 'C', 'D'];

            // ドロップゾーン全体の開始タグ
            $dropzoneHTML = '<div class="tierlist-dropzone">';

            // 各ティアに対してドロップゾーンの行を生成し、HTMLに追加
            foreach ($tiers as $tier) {
                $dropzoneHTML .= generateDropzoneRow($tier);
            }

            // ドロップゾーン全体の終了タグ
            $dropzoneHTML .= '</div>';

            // 生成したHTMLを出力
            echo $dropzoneHTML;
        }
    ?>

    <!-- ドロップゾーンのHTML生成 -->
    <?php generateDropzone(); ?>





<div class="tierlist-list d-none d-md-flex" id="character-list">
    <?php
    $characters = get_genshin_characters();
    foreach ($characters as $characterName => $info) {
        $characterId = strtolower(str_replace(' ', '_', $characterName));
        $characterImageUrl = "https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/" . rawurlencode($characterName) . ".png";
        $elementImageUrl = "https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/Characters/Element_" . ucfirst($info['element']) . ".png";

        $elementFilter = strtolower($info['element']);
        $rarityFilter = strtolower($info['rarity']);
        $weaponFilter = strtolower($info['weapon']);

        echo '<a class="tierlist-portrait ui-draggable ui-draggable-handle" draggable="true" id="' . $characterId . '" href="/characters/' . $characterId . '"';
        echo isset($info['order']) ? ' style="order: ' . $info['order'] . ';"' : '';
        echo ' alt="' . ucfirst($elementFilter) . '" data-filter="' . $elementFilter . ' ' . $rarityFilter . ' ' . $weaponFilter . '"';
        echo '>';
        echo '<div class="tierlist-icon-wrapper">';
        echo '<img src="' . esc_url($characterImageUrl) . '" class="tierlist-icon ' . esc_attr($info['rarity']) . '" alt="' . esc_attr($characterName) . '" data-filter="' . $elementFilter . ' ' . $rarityFilter . ' ' . $weaponFilter . '">';
        echo '<img src="' . $elementImageUrl . '" class="tierlist-type" alt="' . $info['element'] . '" data-filter="' . $elementFilter . ' ' . $rarityFilter . ' ' . $weaponFilter . '">';
        echo '</div>';
        echo '<h2 class="tierlist-name">' . $characterName . '</h2>';
        echo '</a>';
    }
    ?>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const filters = document.querySelectorAll('.filters-item');
    const characters = document.querySelectorAll('.tierlist-portrait');

    characters.forEach(character => {
        character.style.display = 'flex';
    });

    filters.forEach(filter => {
        let clickCount = 0;
        let timer;

        filter.addEventListener('click', function () {
            clickCount++;
            if (clickCount === 1) {
                timer = setTimeout(function () {
                    const selectedFilter = getNormalizedFilter(filter.getAttribute('data-filter'));
                    applyFilter(selectedFilter);
                    console.log('フィルターの単一クリック：', selectedFilter);
                    clickCount = 0;
                }, 200);
            } else if (clickCount === 2) {
                clearTimeout(timer);
                applyFilter('all');
                console.log('フィルターのダブルクリック');
                clickCount = 0;
            }
        });

        filter.addEventListener('dblclick', function () {
            applyFilter('all');
            console.log('フィルターのダブルクリック');
        });
    });

    function applyFilter(selectedFilter) {
        characters.forEach(character => {
            const characterFilters = getNormalizedFilter(character.getAttribute('data-filter')).split(' ');
            const shouldDisplay = characterFilters.includes(selectedFilter) || selectedFilter === 'all';
            if (shouldDisplay) {
                character.style.display = 'flex';
            } else {
                character.style.display = 'none';
            }
        });
    }

    function getNormalizedFilter(filterValue) {
        // rarity-5 を 5 に、rarity-4 を 4 に変換
        return filterValue.replace('rarity-', '');
    }
});
</script>



<script>
// フィルターを適用する関数 genshin-impact-weapons.php
function applyFilter(item) {
    const filterValue = (jQuery(item).attr('filter') || '').toLowerCase();
    const weapons = jQuery('.ReactTable .rt-tr-group');
    
    weapons.each(function () {
        const weaponFilters = jQuery(this).attr('filter');
        if (!weaponFilters) return;

        const weaponFiltersLower = weaponFilters.toLowerCase().split(' ');
        const shouldDisplay = weaponFiltersLower.includes(filterValue) || filterValue === 'all';

        const displayClass = shouldDisplay ? 'flex' : 'none';
        const hideClass = shouldDisplay ? 'none' : 'flex';

        jQuery(this).removeClass(hideClass).addClass(displayClass);
    });
}

// 検索フィルターを適用する関数
function applySearchFilter(searchTerm) {
    const characters = jQuery('.tierlist-portrait.ui-draggable-handle');
    characters.each(function () {
        const characterName = jQuery(this).find('.tierlist-name').text().toLowerCase();
        const shouldDisplay = characterName.includes(searchTerm);
        if (shouldDisplay) {
            jQuery(this).addClass('show').css('display', 'flex'); // 表示
        } else {
            jQuery(this).removeClass('show').css('display', 'none'); // 非表示
        }
    });
}


// ドラッグアンドドロップ
jQuery(document).ready(function (jQuery) {
    jQuery(".tierlist-portrait").draggable({
        helper: "clone",
        revert: function(dropped) {
            return !dropped;
        }
    });

    jQuery(".dropzone-characters").droppable({
        accept: ".tierlist-portrait",
        tolerance: "pointer",
        drop: function (event, ui) {
            const characterClone = ui.helper.clone();
            characterClone.removeClass("ui-draggable-dragging");

            const displayClass = 'flex';
            characterClone.addClass(displayClass);

            characterClone.appendTo(jQuery(this));
        }
    });
});

// ページが読み込まれたときに実行される処理
jQuery(document).ready(function () {
    const filters = jQuery('.filters-item');
    const characters = jQuery('.character-portrait');
    const searchInput = jQuery('.search-input');

    characters.each(function () {
        jQuery(this).addClass('show');
    });

    filters.each(function () {
        let clickCount = 0;
        let timer;

        jQuery(this).on('click', function () {
            clickCount++;
            if (clickCount === 1) {
                timer = setTimeout(function () {
                    const selectedFilter = jQuery(this).attr('filter').toLowerCase();
                    applyFilter(selectedFilter);
                    clickCount = 0;
                }.bind(this), 200);
            } else if (clickCount === 2) {
                clearTimeout(timer);
                applyFilter('all');
                clickCount = 0;
            }
        });
    });

    searchInput.on('input', function () {
        const searchTerm = searchInput.val().trim().toLowerCase();
        applySearchFilter(searchTerm);
    });
});

</script><!-- ディスプレイ広告 縦長 レスポンシブル -->
    <ins class="adsbygoogle"
         style="display:block"
         data-ad-client="ca-pub-9458790149381361"
         data-ad-slot="1273600322"
         data-ad-format="auto"
         data-full-width-responsive="true"></ins>
    <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
    </script>


<script>
   // ページが読み込まれたときの処理
document.addEventListener("DOMContentLoaded", function () {
    // PHP から取得したキャラクターデータ（サーバーサイド）を JavaScript（クライアントサイド）にオブジェクトに変換
    const charactersData = <?php echo json_encode(get_genshin_characters()); ?>;

    // キャラクターデータの各要素に対して処理を行う
    Object.keys(charactersData).forEach(character => {
        // キャラクターの Tier（ランク）を取得
        const tier = charactersData[character].tier;

        // Tier が定義されている場合
        if (tier) {
            // ドロップゾーンの ID を生成
            const dropzoneId = `tier-${tier}`;

            // ドロップゾーンの要素を取得
            const dropzoneElement = document.getElementById(dropzoneId);

            // ドロップゾーンが存在する場合
            if (dropzoneElement) {
                // キャラクターの要素を取得
                const characterElement = document.getElementById(character);

                // キャラクターの要素が存在する場合
                if (characterElement) {
                    // キャラクターに特定のスタイルを追加（ここでは 'character-in-dropzone'）
                    characterElement.classList.add('character-in-dropzone');

                    // キャラクターをドロップゾーンに追加
                    dropzoneElement.appendChild(characterElement);
                } else {
                    console.error(`Character element not found for ${character}`);
                }
            } else {
                console.error(`Dropzone not found for tier: ${tier}`);
            }
        } else {
            console.error(`Tier not defined for character: ${character}`);
        }
    });

    // 変数の初期化
    const droppedCharacterCount = 0;
    const charactersPerRow = 4; // 適切な値に設定する必要があります
    const maxColumns = 3; // 列の最大数（適宜調整してください）
    const tierlistDropzone = document.querySelector('.tierlist-dropzone');

    // ドロップ処理の関数
    function drop(event) {
        event.preventDefault();

        const droppedElementId = event.dataTransfer.getData("text");
        const droppedElement = document.getElementById(droppedElementId);

        // キャラクターのドロップ先のTierを取得
        const tier = droppedElement.getAttribute("filter").split(" ")[0].toUpperCase();

        // 対応するドロップゾーンを取得
        const dropzoneId = `tier-${tier}`;
        const dropzoneElement = document.getElementById(dropzoneId);

        // ドロップゾーンが存在する場合
        if (dropzoneElement) {
            // キャラクターをドロップゾーンに追加
            dropzoneElement.appendChild(droppedElement);

            // ドロップされたキャラクターのカウントをインクリメント
            droppedCharacterCount++;
            console.log("Dropped and organized! Total dropped characters:", droppedCharacterCount, event);

            // 対応するドロップゾーンのキャラクターが一定数以上になったら新しい行を作成
            if (dropzoneElement.childElementCount >= charactersPerRow) {
                createNewColumn(tier);
            }
        } else {
            console.error(`Dropzone not found for tier: ${tier}`);
        }
    }

    // 新しい列を作成する処理
    function createNewColumn(tier) {
        // 列の上限を超えていないか確認
        const dropzoneId = `tier-${tier}`;
        const dropzoneElement = document.getElementById(dropzoneId);
        if (dropzoneElement.childElementCount % maxColumns === 0) {
            // 新しい列を作成
            const newColumn = document.createElement('div');
            newColumn.classList.add('dropzone-column');
            dropzoneElement.appendChild(newColumn);

            // 各列に対してイベントリスナーを設定（必要に応じて）
            // newColumn.addEventListener('click', function() {
            //     // 列がクリックされたときの処理
            // });
        }
    }

    // 各キャラクター要素にドラッグイベントを設定
    const characterElements = document.querySelectorAll('.tierlist-portrait');
    characterElements.forEach(characterElement => {
        characterElement.addEventListener('dragstart', drag);
    });

    // 各ドロップゾーン要素にドラッグオーバーイベントを設定
    const dropzoneElements = document.querySelectorAll('.dropzone-row');
    dropzoneElements.forEach(dropzoneElement => {
        dropzoneElement.addEventListener('dragover', allowDrop);
        dropzoneElement.addEventListener('drop', drop);
    });
});

jQuery(document).ready(function (jQuery) {
    jQuery(".tierlist-portrait").draggable({
        helper: "clone",
        revert: "invalid" // ドロップが有効でない場合に元の位置に戻る
    });

    jQuery(".dropzone-characters").droppable({
        accept: ".tierlist-portrait",
        tolerance: "pointer",
        drop: function (event, ui) {
            const characterClone = ui.helper.clone();
            characterClone.removeClass("ui-draggable-dragging");

            // 新しく適用するクラスを定義
            const displayClass = 'flex';

            // 新しいクラスを追加
            characterClone.addClass(displayClass);

            characterClone.appendTo(jQuery(this));
        }
    });
});

</script>


</div>

<?php get_footer('home1'); ?>
