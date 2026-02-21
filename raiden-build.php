<?php
/**
 * Template Name: raiden-build.php
 * Description: Template for displaying Genshin Impact character builds RAIDEN.
 */

get_header(); ?>

  <div class="row">
    <main class="content" style="background: #1c1f46;">
      <div class="character">
        <!-- Character Intro Section -->
        <div class="character-intro">
          <!-- Character Image -->
          <?php
                $image_url = 'https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/Raiden.png';
                $image_alt = 'Raiden';
                $image_classes = 'character-portrait rarity-5';

                echo '<img src="' . esc_url($image_url) . '" class="' . esc_attr($image_classes) . '" alt="' . esc_attr($image_alt) . '">';
                ?>
            <!-- Character Header -->
            <div class="character-header">
              <div class="character-title">
                <h1 class="character-name">Genshin Impact Raiden Build</h1> <img class="character-element" src="https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/element_electro.png" alt="Electro"> </div>
              <div class="character-path"> <img class="character-path-icon" src="https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/weapon_sword.png" alt="Sword">Sword </div>
              <div class="character-role">Main DPS</div>
            </div>
           <!-- Character Materials -->
          <div class="character-materials">
              <?php
                $image_base_path = 'https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/raiden//';

              $materials = array(
                    'Light' => 'Light',
                    'Molten_Momentt' => 'Molten Momentt',
                    'Vajrada Amethyst Sliver' => 'Vajrada Amethyst Sliver',
                    'Storm Beads' => 'Storm Beads',
                    'Amakumo Fruit' => 'Amakumo Fruit',
                    'Old_Handguard' => 'Old Handguard',
                );

              //ucwords 最初の文字を大文字にかえる
              foreach ($materials as $image_filename => $material_name) :
                  $formatted_material_name = ucwords(str_replace('_', ' ', $material_name));
                  $image_file_path = $image_base_path . str_replace(' ', '_', $image_filename) . '.png';
                  ?>
                  <div class="character-materials-item">
                      <img class="character-materials-icon" src="<?php echo esc_url($image_file_path); ?>" alt="<?php echo esc_attr($formatted_material_name); ?>">
                      <div class="character-materials-name">
                          <?php echo esc_html($formatted_material_name); ?>
                      </div>
                  </div>
              <?php endforeach; ?>
          <!-- Character Build Section -->

            <div class="character-build">
              <!-- Raiden Best Weapons -->
              <div class="character-build-section">
                  <h2 class="character-build-section-title">Raiden Best Weapons</h2>
                  <div class="character-build-weapons">
                      <?php
                      $weapons = array(
                          array('Engulfing Lightning', 1,5),
                          array('Staff of Homa', 2,5),
                          array('Primordial Jade Winged-Spear', 3,5),
                          array('Staff of the Scarlet Sands', 4,5),
                          array('The Catch', 5,4)
                            );

                      foreach ($weapons as $weapon) :
                // 配列から武器情報を取得
                $weaponName = $weapon[0];
                $weaponRank = $weapon[1];
                $weaponRarity = $weapon[2];

                // 手動で設定したクラスを追加
                $additionalClasses = ' rarity-' . esc_html($weaponRarity);

                // 武器名からURLエンコードして画像URLを生成
                $encodedWeaponName = urlencode(str_replace([' ', '_'], '_', $weaponName));
                $imageUrl = "https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/raiden/{$encodedWeaponName}.png";
                ?>
                <!-- 武器情報を表示するブロック -->
                <div class="character-build-weapon">
                    <!-- 武器ランクを表示 -->
                    <div class="character-build-weapon-rank"><?php echo esc_html($weaponRank); ?></div>
                    <!-- 武器アイコンを表示（クラスに手動で追加したレアリティ情報も含む）-->
                    <img class="character-build-weapon-icon<?php echo $additionalClasses; ?>" src="<?php echo esc_url($imageUrl); ?>" alt="<?php echo esc_attr($weaponName); ?>">
                    <!-- 武器名を表示 -->
                    <div class="character-build-weapon-name">
                        <?php echo esc_html($weaponName); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

              <!-- Ayato Best Artifacts -->
            <!-- Ayato Best Artifacts -->
              <div class="character-build-section">
                  <h2 class="character-build-section-title">Raiden Best Artifacts</h2>
                  <?php
                  $artifacts = array(
                      array('Blizzard Strayer', 1),
                      array('Noblesse Oblige', 2),
                      array('emblem of severed fate', 3),
                      array("shimenawas reminiscence", 4),
                  );

                  foreach ($artifacts as $artifact) :
                      $artifactName = $artifact[0];
                      $artifactRank = $artifact[1];

                      // アーティファクトの画像URLを動的に生成（大文字小文字を区別せず）
                      $imageUrl = "https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/" . str_replace(' ', '_', strtolower($artifactName)) . ".png";
                  ?>
                      <div class="character-build-weapon">
                          <div class="character-build-weapon-rank">
                              <?php echo esc_html($artifactRank); ?> </div>
                          <div class="character-build-weapon-content <?php echo ($artifactRank === 4) ? 'full' : ''; ?>"> 
                              <img class="character-build-weapon-icon rarity-5" src="<?php echo esc_url($imageUrl); ?>" alt="<?php echo esc_attr($artifactName); ?>">
                              <div class="character-build-weapon-name">
                                  <?php echo esc_html(ucwords($artifactName)); ?> <!-- 最初だけ大文字に変換 -->
                              </div>
                              <div class="character-build-weapon-count">
                                  <?php echo esc_html($artifactRank); ?> 
                              </div>
                          </div>
                      </div>
                  <?php endforeach; ?>
              </div>


            </div>
            <!-- Character Stats -->
            <div class="character-stats">
              <h2 class="character-stats-title">Raiden Best Stats</h2>
              <div class="character-stats-item"><b>Sands:</b> ATK%</div>
              <div class="character-stats-item"><b>Goblet:</b> Cryo DMG</div>
              <div class="character-stats-item"><b>Circlet:</b> CRIT DMG / ATK%</div>
              <div class="character-stats-item full"><b>Substats:</b> CRIT DMG > ATK% > Energy Recharge</div>
            </div>
            <!-- Character Credit Link --><a href="https://docs.google.com/spreadsheets/d/e/2PACX-1vRq-sQxkvdbvaJtQAGG6iVz2q2UN9FCKZ8Mkyis87QHFptcOU3ViLh0_PJyMxFSgwJZrd10kbYpQFl1/pubhtml#" target="_blank" class="character-credit">Character Builds by Genshin Impact Helper →</a> </div>
        <div class="wrapper-lb1">
          <div id="nn_lb1" data-google-query-id="pub-9458790149381361">
            <amp-ad width="100vw" height="320"
     type="adsense"
     data-ad-client="ca-pub-9458790149381361"
     data-ad-slot="1744180096"
     data-auto-format="rspv"
     data-full-width="">
  <div overflow=""></div>
</amp-ad>
          </div>
        </div>
        <div class="wrapper-mpu1" style="margin-bottom: 0px;">
          <div id="nn_mobile_mpu2"></div>
        </div>

                <!-- ナビゲーション -->
                  <div class="character-navigation">
                      <a class="character-navigation-link" href="#teams">Teams</a>
                      <a class="character-navigation-link" href="#passives">Passives</a>
                      <a class="character-navigation-link" href="#talents">Talents</a>
                      <a class="character-navigation-link" href="#constellations">Constellations</a>
                      <a class="character-navigation-link" href="#ascension">Ascension</a>
                      <a class="character-navigation-link" href="#showcase">Showcase</a>
                  </div>

                  <!-- JavaScript -->
                  <script>
                      document.addEventListener("DOMContentLoaded", function () {
                          document.querySelectorAll('.character-navigation-link').forEach(function (link) {
                              link.addEventListener('click', function (event) {
                                  event.preventDefault();

                                  // クリックされたリンクの href 属性の値（対応するセクションの id）を取得
                                  var targetId = this.getAttribute('href').substring(1);

                                  // 対応するセクションの要素を取得
                                  var targetElement = document.getElementById(targetId);

                                  if (targetElement) {
                                      targetElement.scrollIntoView({ behavior: 'smooth' });
                                  }
                              });
                          });
                      });
                  </script>

        <!-- Character Teams Section -->
        <div class="character-teams" id="teams">
          <h2 class="character-category">Best Raiden Teams</h2>
          <!-- Raiden Freeze Team -->
          <div class="character-team">
            <div class="character-team-name">Raiden Freeze
              <div class="character-team-characters">
                <?php
                                // 既存のキャラクター情報を取得
                                //$characters = get_genshin_characters();

                                // 欲しいキャラクターの情報だけを取得
                                $Raiden_Teams1["Raiden"] = array("element" => "electro", "rarity" => "rarity-5");
                                $Raiden_Teams1["Xingqiu"] = array("element" => "hydro", "rarity" => "rarity-4");
                                $Raiden_Teams1["Bennett"] = array("element" => "pyro", "rarity" => "rarity-4");
                                $Raiden_Teams1["Jean"] = array("element" => "anemo", "rarity" => "rarity-5");
                                // キャラクター情報を出力
                                foreach ($Raiden_Teams1 as $name => $info) :
                                    ?>
                  <div class="character-portrait character-teams"> <a href="https://kaztokyo.sakura.ne.jp/genshin-impact-blog-<?php echo strtolower($name); ?>-best-build">
                                            <img class="character-icon <?php echo $info['rarity']; ?>" src="<?php echo get_template_directory_uri(); ?>/images/genshin/<?php echo $name; ?>.png" width="70px" height="70px" alt="<?php echo $name; ?>">
                                            <img class="character-type" src="<?php echo get_template_directory_uri(); ?>/images/genshin/element_<?php echo $info['element']; ?>.png" width="24px" height="24px" alt="<?php echo $info['element']; ?>">
                                            <div class="character-name"><?php echo $name; ?></div>
                                        </a> </div>
                  <?php endforeach; ?> </div>
            </div>
          </div>
         
          <!-- Raiden/Ganyu Mono Cryo Team -->
          <div class="character-team">
            <div class="character-team-name">Raiden/Ganyu Mono Cryo
              <div class="character-team-characters">
                <?php
                                // 既存のキャラクター情報を取得
                                //$characters = get_genshin_characters();

                                // 欲しいキャラクターの情報だけを取得
                                $Raiden_Teams2["Raiden"] = array("element" => "electro", "rarity" => "rarity-5");
                                $Raiden_Teams2["Kuki Shinobu"] = array("element" => "electro", "rarity" => "rarity-4");
                                $Raiden_Teams2["Nahida"] = array("element" => "dendro", "rarity" => "rarity-5");
                                $Raiden_Teams2["Xiangling"] = array("element" => "pyro", "rarity" => "rarity-4");
                                // キャラクター情報を出力
                                foreach ($Raiden_Teams2 as $name => $info) :
                                    ?>
                  <div class="character-portrait"> <a href="https://kaztokyo.sakura.ne.jp/genshin-impact-blog-<?php echo strtolower($name); ?>-best-build">
                                            <img class="character-icon <?php echo $info['rarity']; ?>" src="<?php echo get_template_directory_uri(); ?>/images/genshin/<?php echo $name; ?>.png" width="70px" height="70px" alt="<?php echo $name; ?>">
                                            <img class="character-type" src="<?php echo get_template_directory_uri(); ?>/images/genshin/element_<?php echo $info['element']; ?>.png" width="24px" height="24px" alt="<?php echo $info['element']; ?>">
                                            <div class="character-name"><?php echo $name; ?></div>
                                        </a> </div>
                  <?php endforeach; ?>
                  <!-- Add character information as needed -->
              </div>
            </div>
          </div>
          <!-- Raiden/Ganyu Furina Hydro Team -->
          <div class="character-team">
            <div class="character-team-name">Raiden/Furina Jean Cyro
              <div class="character-team-characters">
                <?php
                            // 既存のキャラクター情報を取得
                            //$characters = get_genshin_characters();

                            // 欲しいキャラクターの情報だけを取得
                            $Raiden_Teams3["Raiden"] = array("element" => "electro", "rarity" => "rarity-5");
                            $Raiden_Teams3["Thoma"] = array("element" => "pyro", "rarity" => "rarity-4");
                            $Raiden_Teams3["Xiangling"] = array("element" => "pyro", "rarity" => "rarity-4");
                            $Raiden_Teams3["Bennett"] = array("element" => "pyro", "rarity" => "rarity-4");
                            // キャラクター情報を出力
                            foreach ($Raiden_Teams3 as $name => $info) :
                                ?>
                  <div class="character-portrait"> <a href="https://kaztokyo.sakura.ne.jp/genshin-impact-blog-<?php echo strtolower($name); ?>-best-build">
                                        <img class="character-icon <?php echo $info['rarity']; ?>" src="<?php echo get_template_directory_uri(); ?>/images/genshin/<?php echo $name; ?>.png" width="70px" height="70px" alt="<?php echo $name; ?>">
                                        <img class="character-type" src="<?php echo get_template_directory_uri(); ?>/images/genshin/element_<?php echo $info['element']; ?>.png" width="24px" height="24px" alt="<?php echo $info['element']; ?>">
                                        <div class="character-name"><?php echo $name; ?></div>
                                    </a> </div>
                  <?php endforeach; ?>
                  <!-- Add character information as needed -->
              </div>
            </div>
          </div>
          
            <?php
                    // Raiden Passivesの情報を格納する配列
                    $passivesInfo = array(
                        "Ascension1" => array(
                            "icon" => "https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/raiden/talent_4.png",
                            "title" => "Ascension 1",
                            "name" => "Amatsumi Kunitsumi Sanctification",
                            "description" => "After using Kamisato Art: Hyouka, Kamisato Raiden's Normal and Charged attacks deal 30% increased DMG for 6s."
                        ),
                        "Ascension4" => array(
                            "icon" => "https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/raiden/talent_5.png",
                            "title" => "Ascension 4",
                            "name" => "Kanten Senmyou Blessing",
                            "description" => "When the Cryo application at the end of Kamisato Art: Senho hits an opponent, Kamisato Raiden gains the following effects: Restores 10 Stamina Gains 18% Cryo DMG Bonus for 10s."
                        ),
                        "Passive" => array(
                            "icon" => "https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/raiden/talent_6.png",
                            "title" => "Passive",
                            "name" => "Fruits of Shinsa",
                            "description" => "When Raiden crafts Weapon Ascension Materials, she has a 10% chance to receive double the product."
                        )
                    );

                    // Raiden Constellationsの情報を格納する配列
                    $constellationsInfo = array(
                        "Constellation1" => array(
                            "icon" => "https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/raiden/constellation_1.png",
                            "title" => "Constellation 1",
                            "name" => "Ominous Inscription",
                            "description" => "Chakra Desiderata will gather Resolve even faster. When Electro characters use their Elemental Bursts, the Resolve gained is increased by 80%. When characters of other Elemental Types use their Elemental Bursts, the Resolve gained is increased by 20%.."
                        ),
                        "Constellation2" => array(
                            "icon" => "https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/raiden/constellation_2.png",
                            "title" => "Constellation 2",
                            "name" => "Steelbreaker",
                            "description" => "Secret Art: Musou Shinsetsu's Musou no Hitotachi and Musou Isshin attacks will ignore 60% of opponents' DEF."
                        ),
                        "Constellation3" => array(
                            "icon" => "https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/raiden/constellation_3.png",
                            "title" => "Constellation 3",
                            "name" => "Shinkage Bygones",
                            "description" => "Increases the Level of Kamisato Art: Soumetsu by 3. Maximum upgrade level is 15."
                        ),
                        "Constellation4" => array(
                            "icon" => "https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/raiden/constellation_4.png",
                            "title" => "Constellation 4",
                            "name" => "Pledge of Propriety",
                            "description" => "When the Musou Isshin state applied by Secret Art: Musou Shinsetsu expires, all nearby party members (excluding the Raiden Shogun) gain 30% bonus ATK for 10s."
                        ),
                        "Constellation5" => array(
                            "icon" => "https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/raiden/constellation_5.png",
                            "title" => "Constellation 5",
                            "name" => "Shogun's Descent",
                            "description" => "Increase the Level of Transcendence: Baleful Omen by 3. Maximum upgrade level is 15."
                        ),
                        "Constellation6" => array(
                            "icon" => "https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/raiden/constellation_6.png",
                            "title" => "Constellation 6",
                            "name" => "Wishbearer",
                            "description" => "While in the Musou Isshin state applied by Secret Art: Musou Shinsetsu, the Raiden Shogun's Normal, Charged, and Plunging Attacks will decrease all nearby party members' (but not including the Raiden Shogun herself) Elemental Burst CD by 1s when they hit opponents. This effect can trigger once every 1s, and can trigger a total of 5 times during the state's duration."
                        )
                    );
                    ?>

                   <div class="character-skills" id="talents">
                    <h2 class="character-category">Raiden Talents</h2>

                    <?php
                    // 配列でタレント情報を定義
                    $talents = array(
                        array(
                            'icon' => 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/UI_GachaTypeIcon_Sword.png',
                            'title' => 'Normal Attack',
                            'name' => 'Origin',
                            'description' => 'Normal Attack Performs up to 5 consecutive spear strikes. Charged Attack Consumes a certain amount of Stamina to perform an upward slash. Plunging Attack Plunges from mid-air to strike the ground below, damaging opponents along the path and dealing AoE DMG upon impact.'
                        ),
                        array(
                            'icon' => 'https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/raiden/talent_2.png',
                            'title' => 'Elemental Skill',
                            'name' => 'Transcendence: Baleful Omen',
                            'description' => 'The Raiden Shogun unveils a shard of her Euthymia, dealing Electro DMG to nearby opponents, and granting nearby party members the Eye of Stormy Judgment. Eye of Stormy Judgment When characters with this buff attack and deal DMG to opponents, the Eye will unleash a coordinated attack, dealing AoE Electro DMG at the1 opponent\'s position. Characters who gain the Eye of Stormy Judgment will have their Elemental Burst DMG increased based on the Energy Cost of the Elemental Burst during the Eye\'s duration. The Eye can initiate one coordinated attack every 0.9s per party. Coordinated attacks generated by characters not controlled by you deal 20% of the normal DMG.'
                        ),
                        array(
                            'icon' => 'https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/raiden/talent_2.png',
                            'title' => 'Elemental Burst',
                            'name' => 'Secret Art: Musou Shinsetsu',
                            'description' => 'Gathering truths unnumbered and wishes uncounted, the Raiden Shogun unleashes the Musou no Hitotachi and deals AoE Electro DMG, using Musou Isshin in combat for a certain duration afterward. The DMG dealt by Musou no Hitotachi and Musou Isshin\'s attacks will be increased based on the number of Chakra Desiderata\'s Resolve stacks consumed when this skill is used. Musou Isshin While in this state, the Raiden Shogun will wield her tachi in battle, while her Normal, Charged, and Plunging Attacks will be infused with Electro DMG, which cannot be overridden. When such attacks hit opponents, she will regenerate Energy for all nearby party members. Energy can be restored this way once every 1s, and this effect can be triggered 5 times throughout this skill\'s duration. While in this state, the Raiden Shogun\'s resistance to interruption is increased, and she is immune to Electro-Charged reaction DMG. While Musou Isshin is active, the Raiden Shogun\'s Normal, Charged, and Plunging Attack DMG will be considered Elemental Burst DMG. The effects of Musou Isshin will be cleared when the Raiden Shogun leaves the field. Chakra Desiderata When nearby party members (excluding the Raiden Shogun herself) use their Elemental Bursts, the Raiden Shogun will build up Resolve stacks based on the Energy Cost of these Elemental Bursts. The maximum number of Resolve stacks is 60. The Resolve gained by Chakra Desiderata will be cleared 300s after the Raiden Shogun leaves the field.'
                        )
                    );
                    ?>

                    <?php
                    // タレント情報をループで表示
                    foreach ($talents as $talent) :
                    ?>
                        <div class="character-skill">
                            <div class="character-skill-header">
                                <img class="character-skill-icon" src="<?php echo esc_url($talent['icon']); ?>" alt="<?php echo esc_attr($talent['title']); ?>">
                                <h3 class="character-skill-title"><?php echo esc_html($talent['title']); ?></h3>
                            </div>
                            <div class="character-skill-body">
                                <h2 class="character-skill-name"><?php echo esc_html($talent['name']); ?></h2>
                                <div class="character-skill-description"><?php echo esc_html($talent['description']); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>



              <?php
                    // Raiden Passivesの情報を出力
                    ?>
                <div class="character-skills" id="passives">
                  <h2 class="character-category">Raiden Passives</h2>
                  <?php foreach ($passivesInfo as $passive) : ?>
                  <div class="character-skill">
                    <div class="character-skill-header"><img class="character-skill-icon" src="<?php echo $passive['icon']; ?>" alt="<?php echo $passive['name']; ?>">
                      <h2 class="character-skill-title">
                        <?php echo $passive['title']; ?> </h2>
                    </div>
                    <div class="character-skill-body">
                      <h2 class="character-skill-name">
                        <?php echo $passive['name']; ?> </h2>
                      <div class="character-skill-description">
                        <?php echo $passive['description']; ?> </div>
                    </div>
                  </div>
                  <?php endforeach; ?> </div>
                <?php
                    // Raiden Constellationsの情報を出力
                    ?>
                  <div class="character-skills" id="constellations">
                    <h2 class="character-category">Raiden Constellations</h2>
                    <?php foreach ($constellationsInfo as $constellation) : ?>
                    <div class="character-skill">
                      <div class="character-skill-header"><img class="character-skill-icon" src="<?php echo $constellation['icon']; ?>" alt="<?php echo $constellation['name']; ?>">
                        <h2 class="character-skill-title">
                          <?php echo $constellation['title']; ?> </h2>
                      </div>
                      <div class="character-skill-body">
                        <h2 class="character-skill-name">
                          <?php echo $constellation['name']; ?> </h2>
                        <div class="character-skill-description">
                          <?php echo $constellation['description']; ?> </div>
                      </div>
                    </div>
                    <?php endforeach; ?> 
                  </div>
              
                   
                      <!--Character Ascension Section-->
                      <div class="character-ascension" style="display: contents;">
                          <h2 class="character-category">Raiden Ascension Costs</h2>
                          <!--Table Data-->
                            <div class="ReactTable table" id="ascension">
                              <div class="rt-table" role="grid">
                                  <div class="rt-thead -header" style="min-width: 1200px;">
                                      <div class="rt-tr" role="row">
                                          <?php
                                          // 表のヘッダーを動的に生成
                                          $headerColumns = ["Rank", "Lvl", "Cost", "Material", "Material", "Material", "Material"];
                                          foreach ($headerColumns as $header) :
                                          ?>
                                              <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="text-align: center; flex: <?= ($header === "Cost") ? "80" : "60"; ?> 0 auto; width: <?= ($header === "Cost") ? "80" : "60"; ?>px;">
                                                  <div class=""><?= $header; ?></div>
                                              </div>
                                          <?php endforeach; ?>
                                      </div>
                                  </div>
                                  <div class="rt-tbody" style="min-width: 1200px;">
                                      <?php
                                      // Raidenの昇華アイテムの情報
                                      $raidenAscensionItems = array(
                                          array("Rank" => "1", "Lvl" => "20", "Cost" => "20000", "Material1" => "Vajrada Amethyst Sliver", "Count1" => "1", "Material2" => "", "Count2" => "", "Material3" => "Amakumo Fruit", "Count3" => "3", "Material4" => "Old Handguard", "Count4" => "3"),
                                          array("Rank" => "2", "Lvl" => "40", "Cost" => "40000", "Material1" => "Vajrada Amethyst Fragment", "Count1" => "3", "Material2" => "Storm Beads", "Count2" => "2", "Material3" => "Amakumo Fruit", "Count3" => "10", "Material4" => "Old Handguard", "Count4" => "15"),
                                          array("Rank" => "3", "Lvl" => "50", "Cost" => "60000", "Material1" => "Vajrada Amethyst Fragment", "Count1" => "6", "Material2" => "Storm Beads", "Count2" => "4", "Material3" => "Amakumo Fruit", "Count3" => "20", "Material4" => "Kageuchi Handguard", "Count4" => "12"),
                                          array("Rank" => "4", "Lvl" => "60", "Cost" => "80000", "Material1" => "Vajrada Amethyst Chunk", "Count1" => "3", "Material2" => "Storm Beads", "Count2" => "8", "Material3" => "Amakumo Fruit", "Count3" => "30", "Material4" => "Kageuchi Handguard", "Count4" => "18"),
                                          array("Rank" => "5", "Lvl" => "70", "Cost" => "100000", "Material1" => "Vajrada Amethyst Chunk", "Count1" => "6", "Material2" => "Storm Beads", "Count2" => "12", "Material3" => "Amakumo Fruit", "Count3" => "45", "Material4" => "Famed Handguard", "Count4" => "12"),
                                          array("Rank" => "6", "Lvl" => "80", "Cost" => "120000", "Material1" => "Vajrada Amethyst Gemstone", "Count1" => "6", "Material2" => "Storm Beads", "Count2" => "20", "Material3" => "Amakumo Fruit", "Count3" => "60", "Material4" => "Famed Handguard", "Count4" => "24")
                                          // 追加の昇華ランク情報も同様に追加
                                      );

                                      foreach ($raidenAscensionItems as $ascensionItem) :
                                      ?>
                                          <!-- アイテムごとの表示 -->
                                          <div class="rt-tr-group" role="rowgroup">
                                              <div class="rt-tr -odd" role="row">
                                                  <?php
                                                  // Rank、Lvl、Costの情報を表示
                                                  foreach (["Rank", "Lvl", "Cost"] as $infoKey) :
                                                  ?>
                                                      <div class="rt-td" role="gridcell" style="justify-content: center; text-align: center; flex: <?= ($infoKey === "Cost") ? "80" : "60"; ?> 0 auto; width: <?= ($infoKey === "Cost") ? "80" : "60"; ?>px;">
                                                          <?= $ascensionItem[$infoKey]; ?>
                                                      </div>
                                                  <?php endforeach; ?>

                                                  <?php
                                                  // Material1からMaterial4までの情報をまとめて表示
                                                  for ($i = 1; $i <= 4; $i++) :
                                                      $materialKey = "Material{$i}";
                                                      $countKey = "Count{$i}";
                                                      $material = $ascensionItem[$materialKey];
                                                      $materialUrl = "https://rerollcdn.com/GENSHIN/Farming/NEW/" . ucfirst(str_replace(" ", "_", $material)) . ".png";
                                                  ?>
                                                      <div class="rt-td" role="gridcell" style="flex: 150 0 auto; width: 150px;">
                                                          <?php if ($material != "") : ?>
                                                              <div class="table-image-wrapper">
                                                                  <img class="table-image" src="<?= $materialUrl; ?>" alt="<?= $material; ?>">
                                                                  <span class="table-image-count"><?= $ascensionItem[$countKey]; ?></span>
                                                              </div>
                                                              <?= ucfirst(str_replace(" ", "_", $material)); // アイテム名を大文字とアンダースコアに変更して表示 ?>
                                                          <?php endif; ?>
                                                      </div>
                                                  <?php endfor; ?>
                                              </div>
                                          </div>
                                      <?php endforeach; ?>
                                  </div>
                              </div>
                          </div>
                          <!--Table Data end-->
                      </div>
                      <!--Character Ascension Section end-->



        </div>
        <!--character team-->
        <h2 class="character-category">Raiden Showcase</h2>
        <div class="character-showcase" id="showcase">
             <lite-youtube videoid="BYBKAZ-VjDI" params="rel=0"></lite-youtube>
        </div>


      <!--character end-->
      <!--<div><?php //echo do_shortcode('[mwai_chatbot id="default"]'); ?></div>-->
    </main>
  </div>
  <?php get_footer(); ?>