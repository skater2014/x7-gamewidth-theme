<?php
/*
Template Name: Genshin-Impact Weapons Page
*/
?>
<?php get_header(); ?>



<div class="weapons-content">
    <div class="wrapper-lb1">

        <!--google ads--><!-- ディスプレイ広告 1,105*90 -->
        <ins class="adsbygoogle"
            style="display:inline-block;width:1105px;height:90px"
            data-ad-client="ca-pub-9458790149381361"
            data-ad-slot="8136475858"></ins>
        <script>
            (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
        <!--google ads end-->

        <div id="nn_lb1"></div>
    </div>

    <div class="wrapper-mpu1">
        <amp-ad width="100vw" height="320" type="adsense" data-ad-client="ca-pub-9458790149381361" data-ad-slot="1744180096" data-auto-format="rspv" data-full-width="">
        </amp-ad>
    </div>




    <!-- フィルター検索フォーム -->
    <div class="content-filters">
        <div class="search ml-auto">
            <div class="search-icon"></div>
            <input class="search-input" type="text" placeholder="Search for weapons..." value="">
            <div class="search-close"></div>
        </div>
    </div>
    <div class="filters">
        <div class="filters-list">
            <?php
            // 各フィルターカテゴリーのアイテムをまとめた連想配列
            $filterCategories = [
                "Rarity" => [
                    ["alt" => "3", "src" => "rarity_3.png", "filter" => "3"],
                    ["alt" => "4", "src" => "rarity_4.png", "filter" => "4"],
                    ["alt" => "5", "src" => "rarity_5.png", "filter" => "5"],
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
    </div>

    <?php
    // 各フィルターカテゴリーのアイテムを出力する関数
    function outputFilterItems($items)
    {
        foreach ($items as $item) {
            $imgSrc = get_template_directory_uri() . '/images/genshin/' . $item["src"];
            echo '<img class="filters-item" alt="' . $item["alt"] . '" src="' . $imgSrc . '" filter="' . $item["filter"] . '">';
        }
    }
    ?>

    <div class="weapon-table">
        <div class="ReactTable">
            <div class="rt-table" role="grid">
                <div class="rt-thead -header" style="min-width:610px">
                    <div class="rt-tr" role="row">
                        <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="flex: 160 0 auto; width: 160px;">
                            <div class="">Weapon</div>
                        </div>
                        <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="text-align: center; flex: 50 0 auto; width: 50px;">
                            <div class="">Type</div>
                        </div>
                        <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="text-align: center; flex: 50 0 auto; width: 50px;">
                            <div class="">Rarity</div>
                        </div>
                        <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="text-align: center; flex: 50 0 auto; width: 50px;">
                            <div class="">ATK</div>
                        </div>
                        <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="flex: 100 0 auto; width: 100px;">
                            <div class="">Secondary</div>
                        </div>
                        <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="flex: 100 0 auto; width: 100px;">
                            <div class="">Drop</div>
                        </div>
                    </div>
                </div>

                <div class="rt-tbody" style="min-width:610px">
                    <?php
                    // Weapons data
                    $weapons = [
                        [
                            "name" => "A Thousand Floating Dreams",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/A_Thousand_Floating_Dreams.png",
                            "type" => "Catalyst",
                            "rarity" => "5",
                            "damage" => "542",
                            "attribute" => "Elemental Mastery",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Wolf's Gravestone",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Wolf's_Gravestone.png",
                            "type" => "Claymore",
                            "rarity" => "5",
                            "damage" => "608",
                            "attribute" => "ATK",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Xiphos' Moonlight",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Xiphos'_Moonlight.png",
                            "type" => "Sword",
                            "rarity" => "4",
                            "damage" => "510",
                            "attribute" => "Elemental Mastery",
                            "source" => "Wish"
                        ],

                        [
                            "name" => "Akuoumaru",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Akuoumaru.png",
                            "type" => "Claymore",
                            "rarity" => "4",
                            "damage" => "510",
                            "attribute" => "ATK",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Alley Hunter",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Alley_Hunter.png",
                            "type" => "Bow",
                            "rarity" => "4",
                            "damage" => "565",
                            "attribute" => "CRIT Rate",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Amenoma Kageuchi",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Amenoma_Kageuchi.png",
                            "type" => "Sword",
                            "rarity" => "4",
                            "damage" => "454",
                            "attribute" => "ATK",
                            "source" => "Crafting"
                        ],
                        [
                            "name" => "Amos' Bow",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Amos'_Bow.png",
                            "type" => "Bow",
                            "rarity" => "5",
                            "damage" => "608",
                            "attribute" => "ATK",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Aqua Simulacra",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Aqua_Simulacra.png",
                            "type" => "Bow",
                            "rarity" => "5",
                            "damage" => "542",
                            "attribute" => "CRIT DMG",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Aquila Favonia",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Aquila_Favonia.png",
                            "type" => "Sword",
                            "rarity" => "5",
                            "damage" => "674",
                            "attribute" => "Physical DMG Bonus",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Ballad of the Boundless Blue",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Ballad_of_the_Boundless_Blue.png",
                            "type" => "Catalyst",
                            "rarity" => "4",
                            "damage" => "565",
                            "attribute" => "Energy Recharge",
                            "source" => "Event"
                        ],
                        [
                            "name" => "Ballad of the Fjords",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Ballad_of_the_Fjords.png",
                            "type" => "Polearm",
                            "rarity" => "4",
                            "damage" => "510",
                            "attribute" => "CRIT Rate",
                            "source" => "BP Bounty"
                        ],
                        [
                            "name" => "Beacon of the Reed Sea",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Beacon_of_the_Reed_Sea.png",
                            "type" => "Claymore",
                            "rarity" => "5",
                            "damage" => "608",
                            "attribute" => "CRIT Rate",
                            "source" => "Wish"
                        ],

                        [
                            "name" => "Black Tassel",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Black_Tassel.png",
                            "type" => "Polearm",
                            "rarity" => "3",
                            "damage" => "354",
                            "attribute" => "HP",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Blackcliff Agate",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Blackcliff_Agate.png",
                            "type" => "Catalyst",
                            "rarity" => "4",
                            "damage" => "510",
                            "attribute" => "CRIT DMG",
                            "source" => "Starglitter Exchange"
                        ],
                        [
                            "name" => "Blackcliff Longsword",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Blackcliff_Longsword.png",
                            "type" => "Sword",
                            "rarity" => "4",
                            "damage" => "565",
                            "attribute" => "CRIT DMG",
                            "source" => "Starglitter Exchange"
                        ],
                        [
                            "name" => "Blackcliff Pole",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Blackcliff_Pole.png",
                            "type" => "Polearm",
                            "rarity" => "4",
                            "damage" => "510",
                            "attribute" => "CRIT DMG",
                            "source" => "Starglitter Exchange"
                        ],
                        [
                            "name" => "Blackcliff Slasher",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Blackcliff_Slasher.png",
                            "type" => "Claymore",
                            "rarity" => "4",
                            "damage" => "510",
                            "attribute" => "CRIT DMG",
                            "source" => "Starglitter Exchange"
                        ],
                        [
                            "name" => "Blackcliff Warbow",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Blackcliff_Warbow.png",
                            "type" => "Bow",
                            "rarity" => "4",
                            "damage" => "565",
                            "attribute" => "CRIT DMG",
                            "source" => "Starglitter Exchange"
                        ],
                        [
                            "name" => "Bloodtainted Greatsword",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Bloodtainted_Greatsword.png",
                            "type" => "Claymore",
                            "rarity" => "3",
                            "damage" => "354",
                            "attribute" => "Elemental Mastery",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Calamity Queller",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Calamity_Queller.png",
                            "type" => "Polearm",
                            "rarity" => "5",
                            "damage" => "741",
                            "attribute" => "ATK",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Cashflow Supervision",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Cashflow_Supervision.png",
                            "type" => "Catalyst",
                            "rarity" => "5",
                            "damage" => "674",
                            "attribute" => "CRIT Rate",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Cinnabar Spindle",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Cinnabar_Spindle.png",
                            "type" => "Sword",
                            "rarity" => "4",
                            "damage" => "454",
                            "attribute" => "DEF",
                            "source" => "Event"
                        ],
                        [
                            "name" => "Compound Bow",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Compound_Bow.png",
                            "type" => "Bow",
                            "rarity" => "4",
                            "damage" => "454",
                            "attribute" => "Physical DMG Bonus",
                            "source" => "Crafting"
                        ],
                        [
                            "name" => "Cool Steel",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Cool_Steel.png",
                            "type" => "Sword",
                            "rarity" => "3",
                            "damage" => "401",
                            "attribute" => "ATK",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Crescent Pike",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Crescent_Pike.png",
                            "type" => "Polearm",
                            "rarity" => "4",
                            "damage" => "565",
                            "attribute" => "Physical DMG Bonus",
                            "source" => "Crafting"
                        ],
                        [
                            "name" => "Dark Iron Sword",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Dark_Iron_Sword.png",
                            "type" => "Sword",
                            "rarity" => "3",
                            "damage" => "401",
                            "attribute" => "Elemental Mastery",
                            "source" => "Vendor"
                        ],
                        [
                            "name" => "Deathmatch",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Deathmatch.png",
                            "type" => "Polearm",
                            "rarity" => "4",
                            "damage" => "454",
                            "attribute" => "CRIT Rate",
                            "source" => "BP Bounty"
                        ],
                        [
                            "name" => "Debate Club",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Debate_Club.png",
                            "type" => "Claymore",
                            "rarity" => "3",
                            "damage" => "401",
                            "attribute" => "ATK",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Dodoco Tales",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Dodoco_Tales.png",
                            "type" => "Catalyst",
                            "rarity" => "4",
                            "damage" => "454",
                            "attribute" => "ATK",
                            "source" => "Event"
                        ],
                        [
                            "name" => "Dragon's Bane",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Dragon's_Bane.png",
                            "type" => "Polearm",
                            "rarity" => "4",
                            "damage" => "454",
                            "attribute" => "Elemental Mastery",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Dragonspine Spear",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Dragonspine_Spear.png",
                            "type" => "Polearm",
                            "rarity" => "4",
                            "damage" => "454",
                            "attribute" => "Physical DMG Bonus",
                            "source" => "Crafting"
                        ],
                        [
                            "name" => "Elegy for the End",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Elegy_for_the_End.png",
                            "type" => "Bow",
                            "rarity" => "5",
                            "damage" => "608",
                            "attribute" => "Energy Recharge",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Emerald Orb",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Emerald_Orb.png",
                            "type" => "Catalyst",
                            "rarity" => "3",
                            "damage" => "448",
                            "attribute" => "Elemental Mastery",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "End of the Line",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/End_of_the_Line.png",
                            "type" => "Bow",
                            "rarity" => "4",
                            "damage" => "510",
                            "attribute" => "Energy Recharge",
                            "source" => "Sumeru Fishing Association"
                        ],
                        [
                            "name" => "Engulfing Lightning",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Engulfing_Lightning.png",
                            "type" => "Polearm",
                            "rarity" => "5",
                            "damage" => "608",
                            "attribute" => "Energy Recharge",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Everlasting Moonglow",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Everlasting_Moonglow.png",
                            "type" => "Catalyst",
                            "rarity" => "5",
                            "damage" => "608",
                            "attribute" => "HP",
                            "source" => "Wish"
                        ],
                        [
                            "name" => "Eye of Perception",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Eye_of_Perception.png",
                            "type" => "Catalyst",
                            "rarity" => "4",
                            "damage" => "454",
                            "attribute" => "ATK",
                            "source" => "Wish"
                        ],

                        [
                            'name' => 'Fading Twilight',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Fading_Twilight.png',
                            'type' => 'Bow',
                            'rarity' => '4',
                            'damage' => '565',
                            'attribute' => 'Energy Recharge',
                            'source' => 'Wish',
                        ],

                        [
                            'name' => 'Favonius Codex',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Favonius_Codex.png',
                            'type' => 'Catalyst',
                            'rarity' => '4',
                            'damage' => '510',
                            'attribute' => 'Energy Recharge',
                            'source' => 'Wish',
                        ],

                        [
                            'name' => 'Favonius Codex',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Favonius_Codex.png',
                            'type' => 'Catalyst',
                            'rarity' => '4',
                            'damage' => '510',
                            'attribute' => 'Energy Recharge',
                            'source' => 'Wish',
                        ],

                        [
                            'name' => 'The First Great Magic',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/The_First_Great_Magic.png',
                            'type' => 'Bow',
                            'rarity' => '5',
                            'damage' => '608',
                            'attribute' => 'CRIT DMG',
                            'source' => 'Wish'
                        ],

                        [
                            'name' => 'Favonius Greatsword',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Favonius_Greatsword.png',
                            'type' => 'Claymore',
                            'rarity' => '4',
                            'damage' => '454',
                            'attribute' => 'Energy Recharge',
                            'source' => 'Wish',
                        ],

                        [
                            'name' => "Crimson Moon's Semblance",
                            'image' => "https://rerollcdn.com/GENSHIN/Weapons/Crimson_Moon's_Semblance.png",
                            'type' => 'Polearm',
                            'rarity' => '5',
                            'damage' => '674',
                            'attribute' => 'CRIT Rate',
                            'source' => 'Wish',
                        ],

                        [
                            'name' => 'Lithic Spear',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Lithic_Spear.png',
                            'type' => 'Polearm',
                            'rarity' => '4',
                            'damage' => '565',
                            'attribute' => 'ATK',
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Magic Guide',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Magic_Guide.png',
                            'type' => 'Catalyst',
                            'rarity' => '3',
                            'damage' => '354',
                            'attribute' => 'Elemental Mastery',
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Makhaira Aquamarine',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Makhaira_Aquamarine.png',
                            'type' => 'Claymore',
                            'rarity' => '4',
                            'damage' => '510',
                            'attribute' => 'Elemental Mastery',
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Mappa Mare',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Mappa_Mare.png',
                            'type' => 'Catalyst',
                            'rarity' => 4,
                            'damage' => 565, // Assuming 'attack' is correct for this weapon
                            'attribute' => 'Elemental Mastery', // Changed 'special_attribute' to 'attribute'
                            'source' => 'Crafting', // Changed 'summon' to 'source'
                        ],
                        [
                            'name' => 'Memory of Dust',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Memory_of_Dust.png',
                            'type' => 'Catalyst',
                            'rarity' => 5,
                            'damage' => 608,
                            'attribute' => 'ATK', // Changed 'special_attribute' to 'attribute'
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Messenger',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Messenger.png',
                            'type' => 'Bow',
                            'rarity' => 3,
                            'damage' => 448,
                            'attribute' => 'CRIT DMG', // Changed 'special_attribute' to 'attribute'
                            'source' => 'Chest', // Changed 'summon' to 'source'
                        ],
                        [
                            'name' => 'Missive Windspear',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Missive_Windspear.png',
                            'type' => 'Polearm',
                            'rarity' => 4,
                            'damage' => 510,
                            'attribute' => 'ATK',
                            'source' => 'Event',
                        ],
                        [
                            'name' => 'Mistsplitter Reforged',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Mistsplitter_Reforged.png',
                            'type' => 'Sword',
                            'rarity' => 5,
                            'damage' => 674,
                            'attribute' => 'CRIT DMG',
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Mitternachts Waltz',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Mitternachts_Waltz.png',
                            'type' => 'Bow',
                            'rarity' => 4,
                            'damage' => 510,
                            'attribute' => 'Physical DMG Bonus',
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Moonpiercer',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Moonpiercer.png',
                            'type' => 'Polearm',
                            'rarity' => 4,
                            'damage' => 565,
                            'attribute' => 'Elemental Mastery',
                            'source' => 'Crafting',
                        ],
                        [
                            'name' => 'Mouun\'s Moon',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Mouun\'s_Moon.png',
                            'type' => 'Bow',
                            'rarity' => 4,
                            'damage' => 565,
                            'attribute' => 'ATK', // Changed 'attribute' to 'attribute'
                            'source' => 'Wish', // Changed 'summon' to 'source'
                        ],
                        [
                            'name' => 'Oathsworn Eye',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Oathsworn_Eye.png',
                            'type' => 'Catalyst',
                            'rarity' => 4,
                            'damage' => 565,
                            'attribute' => 'ATK', // Changed 'attribute' to 'attribute'
                            'source' => 'Event',
                        ],
                        [
                            'name' => 'Otherworldly Story',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Otherworldly_Story.png',
                            'type' => 'Catalyst',
                            'rarity' => 3,
                            'damage' => 401,
                            'attribute' => 'Energy Recharge', // Changed 'attribute' to 'attribute'
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Polar Star',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Polar_Star.png',
                            'type' => 'Bow',
                            'rarity' => 5,
                            'damage' => 608,
                            'attribute' => 'CRIT Rate', // Changed 'attribute' to 'attribute'
                            'source' => 'Wish',
                        ],

                        [
                            'name' => 'Portable Power Saw',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Portable_Power_Saw.png',
                            'type' => 'Claymore',
                            'rarity' => 4,
                            'damage' => 454,
                            'attribute' => 'Base HP', // Changed 'attribute' to 'attribute'
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Predator',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Predator.png',
                            'type' => 'Bow',
                            'rarity' => 4,
                            'damage' => 510,
                            'attribute' => 'ATK', // Changed 'attribute' to 'attribute'
                            'source' => 'Event',
                        ],
                        [
                            'name' => 'Primordial Jade Cutter',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Primordial_Jade_Cutter.png',
                            'type' => 'Claymore',
                            'rarity' => 5,
                            'damage' => 542,
                            'attribute' => 'CRIT Rate', // Changed 'attribute' to 'attribute'
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Primordial Jade Winged-Spear',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Primordial_Jade_Winged-Spear.png',
                            'type' => 'Polearm',
                            'rarity' => 5,
                            'damage' => 674,
                            'attribute' => 'CRIT Rate', // Changed 'attribute' to 'attribute'
                            'source' => 'Wish',
                        ],
                        [
                            'name' => "Prospector's Drill",
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Prospector\'s_Drill.png',
                            'type' => 'Polearm',
                            'rarity' => 4,
                            'damage' => 565,
                            'attribute' => 'Base ATK', // Changed 'attribute' to 'attribute'
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Prototype Amber',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Prototype_Amber.png',
                            'type' => 'Catalyst',
                            'rarity' => 4,
                            'damage' => 510,
                            'attribute' => 'HP', // Changed 'attribute' to 'attribute'
                            'source' => 'Crafting',
                        ],
                        [
                            'name' => 'Prototype Archaic',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Prototype_Archaic.png',
                            'type' => 'Catalyst',
                            'rarity' => 4,
                            'damage' => 565,
                            'attribute' => 'ATK',
                            'source' => 'Crafting',
                        ],
                        [
                            'name' => 'Prototype Crescent',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Prototype_Crescent.png',
                            'type' => 'Claymore',
                            'rarity' => 4,
                            'damage' => 510,
                            'attribute' => 'ATK',
                            'source' => 'Crafting',
                        ],

                        [
                            'name' => "Prospector's Drill",
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Prospector\'s_Drill.png',
                            'type' => 'Polearm',
                            'rarity' => 4,
                            'damage' => 565,
                            'attribute' => 'Base ATK',
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Prototype Amber',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Prototype_Amber.png',
                            'type' => 'Catalyst',
                            'rarity' => 4,
                            'damage' => 510,
                            'attribute' => 'HP',
                            'source' => 'Crafting',
                        ],
                        [
                            'name' => 'Prototype Archaic',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Prototype_Archaic.png',
                            'type' => 'Claymore',
                            'rarity' => 4,
                            'damage' => 565,
                            'attribute' => 'ATK',
                            'source' => 'Crafting',
                        ],
                        [
                            'name' => 'Prototype Crescent',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Prototype_Crescent.png',
                            'type' => 'Claymore',
                            'rarity' => 4,
                            'damage' => 510,
                            'attribute' => 'ATK',
                            'source' => 'Crafting',
                        ],
                        [
                            'name' => 'Prototype Rancour',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Prototype_Rancour.png',
                            'type' => 'Sword',
                            'rarity' => 4,
                            'damage' => 565,
                            'attribute' => 'Physical DMG Bonus',
                            'source' => 'Crafting',
                        ],
                        [
                            'name' => 'Prototype Starglitter',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Prototype_Starglitter.png',
                            'type' => 'Polearm',
                            'rarity' => 4,
                            'damage' => 510,
                            'attribute' => 'Energy Recharge',
                            'source' => 'Crafting',
                        ],
                        [
                            'name' => 'Rainslasher',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Rainslasher.png',
                            'type' => 'Bow',
                            'rarity' => 4,
                            'damage' => 510,
                            'attribute' => 'Elemental Mastery',
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Range Gauge',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Range_Gauge.png',
                            'type' => 'Bow',
                            'rarity' => 4,
                            'damage' => 565,
                            'attribute' => 'Base ATK',
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Raven Bow',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Raven_Bow.png',
                            'type' => 'Bow',
                            'rarity' => 3,
                            'damage' => 448,
                            'attribute' => 'Elemental Mastery',
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Recurve Bow',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Recurve_Bow.png',
                            'type' => 'Bow',
                            'rarity' => 3,
                            'damage' => 354,
                            'attribute' => 'HP',
                            'source' => 'Chest',
                        ],
                        [
                            'name' => 'Redhorn Stonethresher',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Redhorn_Stonethresher.png',
                            'type' => 'Claymore',
                            'rarity' => 5,
                            'damage' => 542,
                            'attribute' => 'CRIT DMG',
                            'source' => 'Wish',
                        ],
                        [
                            'name' => 'Rightful Reward',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Rightful_Reward.png',
                            'type' => 'Polearm',
                            'rarity' => 4,
                            'damage' => 565,
                            'attribute' => 'HP',
                            'source' => 'Crafting',
                        ],
                        [
                            'name' => 'Royal Bow',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Royal_Bow.png',
                            'type' => 'Bow',
                            'rarity' => 4,
                            'damage' => 510,
                            'attribute' => 'ATK',
                            'source' => 'Starglitter Exchange',
                        ],
                        [
                            'name' => 'Royal Greatsword',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Royal_Greatsword.png',
                            'type' => 'Claymore',
                            'rarity' => 4,
                            'damage' => 565,
                            'attribute' => 'ATK',
                            'source' => 'Starglitter Exchange',
                        ],
                        [
                            'name' => 'Royal Grimoire',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Royal_Grimoire.png',
                            'type' => 'Catalyst',
                            'rarity' => 4,
                            'damage' => 565,
                            'attribute' => 'ATK',
                            'source' => 'Starglitter Exchange',
                        ],
                        [
                            'name' => 'Royal Longsword',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Royal_Longsword.png',
                            'type' => 'Polearm',
                            'rarity' => 4,
                            'damage' => 510,
                            'attribute' => 'ATK',
                            'source' => 'Starglitter Exchange',
                        ],
                        [
                            'name' => 'Royal Spear',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Royal_Spear.png',
                            'type' => 'Polearm',
                            'rarity' => '4',
                            'damage' => '565',
                            'attribute' => 'ATK',
                            'source' => 'Starglitter Exchange'
                        ],
                        [
                            'name' => 'Rust',
                            'image' => 'https://rerollcdn.com/GENSHIN/Weapons/Rust.png',
                            'type' => 'Bow',
                            'rarity' => 4,
                            'damage' => 510,
                            'attribute' => 'ATK',
                            'source' => 'Wish',
                        ],
                        [
                            "name" => "Sacrificial Bow",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Sacrificial_Bow.png",
                            "type" => "Bow",
                            "rarity" => 4,
                            "damage" => 565,
                            "attribute" => "Energy Recharge",
                            "source" => "Wish",
                        ],
                        [
                            "name" => "Sacrificial Fragments",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Sacrificial_Fragments.png",
                            "type" => "Catalyst",
                            "rarity" => 4,
                            "damage" => 454,
                            "attribute" => "Elemental Mastery",
                            "source" => "Wish",
                        ],

                        [
                            "name" => "Silvershower Heartstrings",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Silvershower_Heartstrings.png",
                            "type" => "Bow",
                            "rarity" => 5,
                            "damage" => 542,
                            "attribute" => "Base HP",
                            "source" => "Wish",
                        ],

                        [
                            "name" => "Sacrificial Greatsword",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Sacrificial_Greatsword.png",
                            "type" => "Claymore",
                            "rarity" => 4,
                            "damage" => 565,
                            "attribute" => "Energy Recharge",
                            "source" => "Wish",
                        ],
                        [
                            "name" => "Sacrificial Jade",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Sacrificial_Jade.png",
                            "type" => "Catalyst",
                            "rarity" => 4,
                            "damage" => 454,
                            "attribute" => "CRIT Rate",
                            "source" => "BP Bounty",
                        ],
                        [
                            "name" => "Sacrificial Sword",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Sacrificial_Sword.png",
                            "type" => "Sword",
                            "rarity" => 4,
                            "damage" => 454,
                            "attribute" => "Energy Recharge",
                            "source" => "Wish",
                        ],
                        [
                            "name" => "Sapwood Blade",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Sacrificial_Sword.png",
                            "type" => "Claymore",
                            "rarity" => 4,
                            "damage" => 565,
                            "attribute" => "Energy Recharge",
                            "source" => "Crafting",
                        ],
                        [
                            "name" => "Scion of the Blazing Sun",
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Scion_of_the_Blazing_Sun.png",
                            "type" => "Bow",
                            "rarity" => 4,
                            "damage" => 565,
                            "attribute" => "CRIT Rate",
                            "source" => "BP Bounty",
                        ],
                        [
                            "name" => "Serpent Spine",
                            "type" => "Claymore",
                            "rarity" => 4,
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Serpent_Spine.png",
                            "damage" => 510,
                            "attribute" => "CRIT Rate",
                            "source" => "BP Bounty",
                        ],
                        [
                            "name" => "Sharpshooter's Oath",
                            "type" => "Bow",
                            "rarity" => 3,
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Sharpshooter's_Oath.png",
                            "damage" => 401,
                            "attribute" => "CRIT DMG",
                            "source" => "Wish",
                        ],
                        [
                            "name" => "Skyrider Greatsword",
                            "type" => "Claymore",
                            "rarity" => 3,
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Skyrider_Greatsword.png",
                            "damage" => 401,
                            "attribute" => "Physical DMG Bonus",
                            "source" => "Wish",
                        ],
                        [
                            "name" => "Skyrider Sword",
                            "type" => "Sword",
                            "rarity" => 3,
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Skyrider_Sword.png",
                            "damage" => 354,
                            "attribute" => "Energy Recharge",
                            "source" => "Wish",
                        ],
                        [
                            "name" => "Skyward Atlas",
                            "type" => "Catalyst",
                            "rarity" => 5,
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Skyward_Atlas.png",
                            "damage" => 674,
                            "attribute" => "ATK",
                            "source" => "Wish",
                        ],
                        [
                            "name" => "Skyward Blade",
                            "type" => "Sword",
                            "rarity" => 5,
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Skyward_Blade.png",
                            "damage" => 608,
                            "attribute" => "Energy Recharge",
                            "source" => "Wish",
                        ],

                        [
                            "name" => "Skyward Harp",
                            "type" => "Bow",
                            "rarity" => 5,
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Skyward_Harp.png",
                            "damage" => 674,
                            "attribute" => "CRIT Rate",
                            "source" => "Wish",
                        ],

                        [
                            "name" => "Tome of the Eternal Flow",
                            "type" => "Catalyst",
                            "rarity" => 5,
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Tome_of_the_Eternal_Flow.png",
                            "damage" => 542,
                            "attribute" => "CRIT DMG",
                            "source" => "Wish",
                        ],

                        [
                            "name" => "Uraku Misugiri",
                            "type" => "Sword",
                            "rarity" => 5,
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Uraku_Misugiri.png",
                            "damage" => 542,
                            "attribute" => "CRIT DMG",
                            "source" => "Wish",
                        ],

                        [
                            "name" => "Verdict",
                            "type" => "Claymore",
                            "rarity" => 5,
                            "image" => "https://rerollcdn.com/GENSHIN/Weapons/Verdict.png",
                            "damage" => 674,
                            "attribute" => "CRIT DMG",
                            "source" => "Wish",
                        ],

                        // 他の武器データも同様に配列に追加
                    ];

                    // アルファベット順に武器名をソート
                    usort($weapons, function ($a, $b) {
                        return strcmp($a["name"], $b["name"]);
                    });

                    // Loop through each weapon and generate HTML// React Tableの行グループを表すdiv要素を作成

                    foreach ($weapons as $weapon) {
                        // フィルター機能　type rarity
                        echo '<div class="rt-tr-group" role="rowgroup" filter="' . strtolower($weapon["type"]) . ' ' . $weapon["rarity"] . '">';

                        // React Tableの行を表すdiv要素を作成
                        echo '<div class="rt-tr -' . ($weapon["rarity"] % 2 == 0 ? 'even' : 'odd') . '" role="row">';

                        // 武器の画像と名前を表示するセルを作成
                        echo '<div class="rt-td" role="gridcell" style="flex: 160 0 auto; width: 160px;">';
                        echo '<div class="table-image-wrapper"><img class="table-image rarity-' . $weapon["rarity"] . '" src="' . $weapon["image"] . '" alt="' . $weapon["name"] . '">' . $weapon["name"] . '</div>';
                        echo '</div>';

                        // 武器のtype種類を表示するセルを作成
                        echo '<div class="rt-td" role="gridcell" style="justify-content: center; text-align: center; flex: 50 0 auto; width: 50px;">';
                        echo '<img class="table-image sm" src="https://rerollcdn.com/GENSHIN/UI/weapon_' . strtolower($weapon["type"]) . '.png" alt="Skill Star" style="margin-right: 0px;">';
                        echo '</div>';

                        // 武器のraity希少度を表示するセルを作成
                        echo '<div class="rt-td" role="gridcell" style="justify-content: center; text-align: center; flex: 50 0 auto; width: 50px;">';
                        echo '<img class="table-rarity" src="https://rerollcdn.com/GENSHIN/UI/rarity_' . $weapon["rarity"] . '.png" alt="Skill Star">';
                        echo '</div>';

                        // 武器のdamageを表示するセルを作成
                        if (isset($weapon["damage"])) {
                            echo '<div class="rt-td t1" role="gridcell" style="justify-content: center; text-align: center; flex: 50 0 auto; width: 50px;">' . $weapon["damage"] . '</div>';
                        } else {
                            echo '<div class="rt-td t1" role="gridcell" style="flex: 50 0 auto; width: 50px;"></div>';
                        }

                        // 武器のattributeを表示するセルを作成
                        echo '<div class="rt-td t1" role="gridcell" style="flex: 100 0 auto; width: 100px;">';
                        if (isset($weapon["attribute"])) {
                            echo $weapon["attribute"];
                        }
                        echo '</div>';

                        // 武器のsource入手方法を表示するセルを作成
                        echo '<div class="rt-td t1" role="gridcell" style="flex: 100 0 auto; width: 100px;">';
                        if (isset($weapon["source"])) {
                            echo $weapon["source"];
                        }
                        echo '</div>';

                        // React Tableの行を閉じる
                        echo '</div>';

                        // React Tableの行グループを閉じる
                        echo '</div>';
                    }
                    ?>

                </div>
            </div>
        </div>
    </div>
</div><ins class="adsbygoogle"
    style="display:block"
    data-ad-format="autorelaxed"
    data-ad-client="ca-pub-9458790149381361"
    data-ad-slot="1338686100"></ins>
<script>
    (adsbygoogle = window.adsbygoogle || []).push({});
</script>

<?php get_footer('home1'); ?>