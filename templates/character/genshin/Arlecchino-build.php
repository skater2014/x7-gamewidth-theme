<?php
/**
 * Template Name: Arlecchino.php
 * Description: Arlecchino build page using the SAME HTML structure as gwc_render_build output.
 */
if (!defined('ABSPATH')) exit;
get_header();
?>

<div class="wrapper-lb1">
  <div id="nn_lb1" data-google-query-id="pub-9458790149381361">
    <!--google ads--><!-- ディスプレイ広告 1,105*90 -->
    <ins class="adsbygoogle" style="display:inline-block;width:1105px;height:90px" data-ad-client="ca-pub-9458790149381361" data-ad-slot="8136475858"></ins>
    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
    <!--google ads end-->
  </div>
</div>

<div class="row">
  <main class="content" style="background:#1c1f46;">

    <div class="character">
      <!-- ========== INTRO (same DOM as reference) ========== -->
      <div class="character-intro">
        <?php
          $portrait = 'https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/Arlecchino.png';
          $element  = get_template_directory_uri().'/images/genshin/element_pyro.png';
          $weaponIc = get_template_directory_uri().'/images/genshin/weapon_polearm.png';
        ?>
        <img src="<?php echo esc_url($portrait); ?>" class="character-portrait rarity-5 show" alt="Arlecchino">

        <div class="character-header">
          <div class="character-title">
            <!-- H1 は記事タイトル -->
            <h1 class="character-name-title"><?php echo esc_html( get_the_title() ?: 'Genshin Impact Arlecchino Build' ); ?></h1>
            <img class="character-element" src="<?php echo esc_url($element); ?>" alt="element">
          </div>

          <!-- 下段：名前 / 武器 / 役割（同一HTML構造） -->
          <div class="character-intro">
            <div class="character-name">Genshin Impact Arlecchino Build</div>
            <div class="character-path">
              <img class="character-path-icon" src="<?php echo esc_url($weaponIc); ?>" alt="Polearm">
              <span class="weapon-type">Polearm</span>
            </div>
            <div class="character-role">Main DPS</div>
          </div>
        </div>

        <!-- ========== MATERIALS (same DOM) ========== -->
        <div class="character-materials">
          <?php
          $materials = [
            ['Order','Order'],
            ['Fading Candle','Fading Candle'],
            ['Agnidus Agate Sliver','Agnidus Agate Sliver'],
            ['Rainbow Rose','Rainbow Rose'],
            ["Recruit's Insignia","Recruit's Insignia"],
            ['Fragment of a Golden Melody','Fragment of a Golden Melody'],
          ];
          foreach($materials as [$file,$name]):
            $src = 'https://gamewidth.net/wp-content/themes/Xiaoyu Tekken7/images/genshin/farming/'.str_replace(' ','_', $file).'.png';
          ?>
            <div class="character-materials-item">
              <img class="character-materials-icon" src="<?php echo esc_url($src); ?>" alt="<?php echo esc_attr($name); ?>">
              <div class="character-materials-name"><?php echo esc_html($name); ?></div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- ========== BUILD (same DOM) ========== -->
        <div class="character-build">

          <!-- Weapons -->
          <div class="character-build-section">
            <h2 class="character-build-section-title">Arlecchino Best Weapons</h2>
            <div class="character-build-weapons">
              <?php
              $weapons = [
                ["Crimson Moon's Semblance", 1, 5],
                ['Primordial Jade Winged-Spear', 2, 5],
                ['Staff of the Scarlet Sands', 3, 5],
                ['Deathmatch', 4, 3],
                ['Blackcliff Pole', 5, 3],
              ];
              foreach($weapons as [$nm,$rank,$rarity]):
                $icon = get_template_directory_uri().'/images/genshin/weapons/'.rawurlencode(str_replace(' ','_',$nm)).'.png';
              ?>
                <div class="character-build-weapon">
                  <div class="character-build-weapon-rank"><?php echo (int)$rank; ?></div>
                  <img class="character-build-weapon-icon rarity-<?php echo (int)$rarity; ?>" src="<?php echo esc_url($icon); ?>" alt="<?php echo esc_attr($nm); ?>">
                  <div class="character-build-weapon-name"><?php echo esc_html($nm); ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Artifacts (same grouping & nodes) -->
          <div class="character-build-section">
            <h2 class="character-build-section-title">Arlecchino Best Artifacts</h2>
            <?php
              $arts = [
                ['Fragment of Harmonic Whimsy',1,4],
                ["Gladiator's Finale",2,4],
                ["Gilded Dreams",3,4],
                ["Crimson Witch of Flames",4,2],
                ["Fragment of Harmonic Whimsy",4,2],
                ["Fragment of Harmonic Whimsy",5,2],
                ["Gladiator's Finale",5,2],
              ];
              $prevRank = null;
              foreach($arts as [$nm,$rank,$count]):
                $icon = get_template_directory_uri().'/images/genshin/'.strtolower(str_replace(' ','_',$nm)).'.png';
                if ($prevRank !== $rank) {
                  if ($prevRank !== null) echo '</div>';
                  echo '<div class="character-build-weapon">';
                  $prevRank = $rank;
                }
                echo '<div class="character-build-weapon-rank">'.(int)$rank.'</div>';
                echo '<div class="character-build-weapon-content">';
                echo '<img class="character-build-weapon-icon rarity-5" src="'.esc_url($icon).'" alt="'.esc_attr($nm).'">';
                echo '<div class="character-build-weapon-name">'.esc_html($nm).'</div>';
                echo '<div class="character-build-weapon-count">'.(int)$count.'</div>';
                echo '</div>';
              endforeach;
              if ($prevRank !== null) echo '</div>';
            ?>
          </div>
        </div>

        <!-- Stats -->
        <div class="character-stats">
          <h2 class="character-stats-title">Arlecchino Best Stats</h2>
          <div class="character-stats-item"><b>Sands:</b> ATK%</div>
          <div class="character-stats-item"><b>Goblet:</b> Pyro DMG%</div>
          <div class="character-stats-item"><b>Circlet:</b> CRIT Rate/CRIT DMG%</div>
          <div class="character-stats-item full"><b>Substats:</b> Energy Recharge &gt; CRIT Rate/ CRIT DMG &gt; ATK</div>
        </div>
      </div>

      <!-- ========== NAV (same DOM) ========== -->
      <div class="character-navigation">
        <a class="character-navigation-link" href="#teams">Teams</a>
        <a class="character-navigation-link" href="#passives">Passives</a>
        <a class="character-navigation-link" href="#talents">Talents</a>
        <a class="character-navigation-link" href="#constellations">Constellations</a>
        <a class="character-navigation-link" href="#ascension">Ascension</a>
        <a class="character-navigation-link" href="#showcase">Showcase</a>
      </div>

      <!-- ad block (unchanged) -->
      <div class="wrapper-lb1">
        <div id="nn_lb1" data-google-query-id="pub-9458790149381361"><ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-9458790149381361" data-ad-slot="3081506014" data-ad-format="auto" data-full-width-responsive="true"></ins>
          <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>
      </div>

      <div class="wrapper-mpu1" style="margin-bottom:0"><div id="nn_mobile_mpu2"></div></div>

      <!-- ========== TEAMS (same DOM) ========== -->
      <div class="character-teams" id="teams">
        <h2 class="character-category">Best Arlecchino Teams</h2>

        <!-- Team 1 -->
        <div class="character-team">
          <div class="character-team-name">Arlecchino Vaporize Teams
            <div class="character-team-characters">
              <?php
              $T1 = [
                ["Arlecchino","pyro",5],
                ["Yelan","hydro",5],
                ["Bennett","pyro",4],
                ["Xingqiu","hydro",4],
              ];
              foreach($T1 as [$name,$elem,$rar]): ?>
                <div class="character-portrait show">
                  <a href="https://kaztokyo.sakura.ne.jp/genshin-impact-blog-<?php echo strtolower(str_replace(' ','',$name)); ?>-best-build">
                    <img class="character-icon rarity-<?php echo (int)$rar; ?>" src="<?php echo esc_url( get_template_directory_uri().'/images/genshin/'.$name.'.png'); ?>" width="70" height="70" alt="<?php echo esc_attr($name); ?>">
                    <img class="character-type" src="<?php echo esc_url( get_template_directory_uri().'/images/genshin/element_'.$elem.'.png'); ?>" width="24" height="24" alt="<?php echo esc_attr($elem); ?>">
                    <div class="character-name"><?php echo esc_html($name); ?></div>
                  </a>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Team 2 -->
        <div class="character-team">
          <div class="character-team-name">Arlecchino/Raiden National Teams
            <div class="character-team-characters">
              <?php
              $T2 = [
                ["Arlecchino","pyro",5],
                ["Raiden","electro",5],
                ["Jean","anemo",5],
                ["Bennett","pyro",5],
              ];
              foreach($T2 as [$name,$elem,$rar]): ?>
                <div class="character-portrait show">
                  <a href="https://kaztokyo.sakura.ne.jp/genshin-impact-blog-<?php echo strtolower(str_replace(' ','',$name)); ?>-best-build">
                    <img class="character-icon rarity-<?php echo (int)$rar; ?>" src="<?php echo esc_url( get_template_directory_uri().'/images/genshin/'.$name.'.png'); ?>" width="70" height="70" alt="<?php echo esc_attr($name); ?>">
                    <img class="character-type" src="<?php echo esc_url( get_template_directory_uri().'/images/genshin/element_'.$elem.'.png'); ?>" width="24" height="24" alt="<?php echo esc_attr($elem); ?>">
                    <div class="character-name"><?php echo esc_html($name); ?></div>
                  </a>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Team 3 -->
        <div class="character-team">
          <div class="character-team-name">Arlecchino/blooming intensely Teams
            <div class="character-team-characters">
              <?php
              $T3 = [
                ["Arlecchino","pyro",5],
                ["Kuki Shinobu","electro",4],
                ["Yelan","hydro",5],
                ["Collei","dendro",4],
              ];
              foreach($T3 as [$name,$elem,$rar]): ?>
                <div class="character-portrait show">
                  <a href="https://kaztokyo.sakura.ne.jp/genshin-impact-blog-<?php echo strtolower(str_replace(' ','',$name)); ?>-best-build">
                    <img class="character-icon rarity-<?php echo (int)$rar; ?>" src="<?php echo esc_url( get_template_directory_uri().'/images/genshin/'.$name.'.png'); ?>" width="70" height="70" alt="<?php echo esc_attr($name); ?>">
                    <img class="character-type" src="<?php echo esc_url( get_template_directory_uri().'/images/genshin/element_'.$elem.'.png'); ?>" width="24" height="24" alt="<?php echo esc_attr($elem); ?>">
                    <div class="character-name"><?php echo esc_html($name); ?></div>
                  </a>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- ========== PASSIVES (same DOM) ========== -->
      <div class="character-skills" id="passives">
        <h2 class="character-category">Arlecchino Passives</h2>
        <?php
        $passives = [
          [
            'icon'=>get_template_directory_uri().'/images/genshin/Arlecchino/talent_4.png',
            'subtitle'=>'Ascension 1',
            'name'=>'Agony Alone May Be Repaid',
            'desc'=>'Blood-Debt Directives have the following characteristics:
Arlecchino will be granted a Bond of Life worth 130% of her Max HP when an opponent to which she herself applied a Directive is defeated.
5s after a Directive is applied, it will be upgraded to a Blood-Debt Due. When absorbed, it will instead grant Arlecchino a Bond of Life worth 130%.
A Bond of Life created in the aforementioned ways cannot exceed the original limit on the value of Bonds of Life obtained through All Is Ash.',
          ],
          [
            'icon'=>get_template_directory_uri().'/images/genshin/Arlecchino/talent_5.png',
            'subtitle'=>'Ascension 4',
            'name'=>'Strength Alone Can Defend',
            'desc'=>'Arlecchino gains 1% All Elemental and Physical RES for every 100 ATK she has in excess of 1,000. The maximum RES increase she can gain this way for each is 20%.',
          ],
          [
            'icon'=>get_template_directory_uri().'/images/genshin/Arlecchino/talent_6.png',
            'subtitle'=>'Passive',
            'name'=>'The Balemoon Alone May Know',
            'desc'=>'While in combat, Arlecchino gains a 40% Pyro DMG Bonus and can only be healed through Balemoon Rising.',
          ],
        ];
        foreach($passives as $p): ?>
          <div class="character-skill">
            <div class="character-skill-header">
              <img class="character-skill-icon" src="<?php echo esc_url($p['icon']); ?>" alt="<?php echo esc_attr($p['name']); ?>">
              <h2 class="character-skill-title"><?php echo esc_html($p['subtitle']); ?></h2>
            </div>
            <div class="character-skill-body">
              <h2 class="character-skill-name"><?php echo esc_html($p['name']); ?></h2>
              <div class="character-skill-description"><?php echo nl2br(esc_html($p['desc'])); ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- ========== CONSTELLATIONS (same DOM) ========== -->
      <div class="character-skills" id="constellations">
        <h2 class="character-category">Arlecchino Constellations</h2>
        <?php
        $consts = [
          ['constellation_1.png','Constellation 1','All Reprisals and Arrears, Mine to Bear...','Masque of the Red Death is further enhanced, the value of the increase is 100%. Additionally, Arlecchino\'s interruption resistance is increased when she performs Normal or Charged Attacks while affected by the Masque of the Red Death.'],
          ['constellation_2.png','Constellation 2','In Five Colors Dyed','For 10s after using Hiyoku: Twin Blades, a simplified automaton doll, "Kinu," will be summoned next to your active character every 3s. Kinu will attack nearby opponents, dealing AoE Geo DMG equivalent to 170% of Tamoto\'s DMG. DMG dealt this way is considered Elemental Skill DMG.'],
          ['constellation_3.png','Constellation 3','You Shall Become a New Member of Our Family...','Increases the Level of Normal Attack: Invitation to a Beheading by 3.Maximum upgrade level is 15.'],
          ['constellation_4.png','Constellation 4','You Shall Love and Protect Each Other Henceforth...','When Arlecchino successfully absorbs a Blood-Debt Directive, Balemoon Rising\'s CD will decrease by 2s and 15 Elemental Energy will be restored to her. This effect can occur once every 10s.'],
          ['constellation_5.png','Constellation 5','For Alone, We Are as Good as Dead...','Increases the Level of Balemoon Rising by 3.Maximum upgrade level is 15.'],
          ['constellation_6.png','Constellation 6','From This Day On, We Shall Delight in New Life Together.','The DMG of Balemoon Rising is increased by Arlecchino\'s ATK multiplied by 700% of Arlecchino\'s current Bond of Life percentage.
For 20s after Arlecchino uses All Is Ash, both her Normal Attacks and Elemental Burst gain 10% increased CRIT Rate and 70% increased CRIT DMG. This effect can be triggered up to once every 15s.'],
        ];
        foreach($consts as [$file,$sub,$name,$desc]): ?>
          <div class="character-skill">
            <div class="character-skill-header">
              <img class="character-skill-icon" src="<?php echo esc_url(get_template_directory_uri().'/images/genshin/Arlecchino/'.$file); ?>" alt="<?php echo esc_attr($name); ?>">
              <h2 class="character-skill-title"><?php echo esc_html($sub); ?></h2>
            </div>
            <div class="character-skill-body">
              <h2 class="character-skill-name"><?php echo esc_html($name); ?></h2>
              <div class="character-skill-description"><?php echo nl2br(esc_html($desc)); ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- ========== TALENTS (same DOM) ========== -->
      <div class="character-skills" id="talents">
        <h2 class="character-category">Arlecchino Talents</h2>
        <?php
          $talents = [
            [
              'icon'=>get_template_directory_uri().'/images/genshin/UI_GachaTypeIcon_Sword.png',
              'subtitle'=>'Normal Attack',
              'name'=>'Invitation to a Beheading',
              'desc'=>"Normal Attack\nPerforms up to 6 consecutive spear strikes.\n\nCharged Attack\nConsumes a fixed amount of Stamina, dashing toward a nearby opponent and cleaving once.\nContinuously holding this button will cause Arlecchino to consume Stamina and engage in up to 5s of high-speed movement.\n\nPlunging Attack\nPlunges from mid-air to strike the ground below, damaging opponents along the path and dealing AoE DMG upon impact.\n\nMasque of the Red Death state: Normal Attacks deal extra Pyro DMG based on ATK and current Bond of Life. Consumes 7.5% Bond of Life; All Is Ash CD decreases by 0.8s on consumption (0.03s CD).",
            ],
            [
              'icon'=>get_template_directory_uri().'/images/genshin/Arlecchino/talent_2.png',
              'subtitle'=>'Elemental Skill',
              'name'=>'All Is Ash',
              'desc'=>"Summons Balemoon Bloodfire, dealing Pyro DMG and applying Blood-Debt Directive.\nEvery 5s (max 2) the Directive deals Pyro DMG (Skill DMG).\nCharged Attack or Burst absorbs directives, each granting Bond of Life (65% Max HP). Within 35s after Skill use, max Bond of Life gained from directives is 145% Max HP (recasting resets duration and limit).",
            ],
            [
              'icon'=>get_template_directory_uri().'/images/genshin/Arlecchino/talent_3.png',
              'subtitle'=>'Elemental Burst',
              'name'=>'Balemoon Rising',
              'desc'=>"Absorbs and clears nearby Directives, deals AoE Pyro DMG, clears All Is Ash CD, and heals Arlecchino based on Bond of Life and ATK.",
            ],
          ];
          foreach($talents as $t): ?>
            <div class="character-skill">
              <div class="character-skill-header">
                <img class="character-skill-icon" src="<?php echo esc_url($t['icon']); ?>" alt="<?php echo esc_attr($t['name']); ?>">
                <h2 class="character-skill-title"><?php echo esc_html($t['subtitle']); ?></h2>
              </div>
              <div class="character-skill-body">
                <h2 class="character-skill-name"><?php echo esc_html($t['name']); ?></h2>
                <div class="character-skill-description"><?php echo nl2br(esc_html($t['desc'])); ?></div>
              </div>
            </div>
          <?php endforeach; ?>
      </div>

      <!-- ========== ASCENSION (same DOM as reference ReactTable) ========== -->
      <div id="ascension" class="character-ascension" style="display:contents;">
        <h2 class="character-category">Arlecchino Ascension Costs</h2>
        <div class="ReactTable table">
          <div class="rt-table" role="grid">
            <div class="rt-thead -header" style="min-width:1200px;">
              <div class="rt-tr" role="row">
                <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="text-align:center;flex:60 0 auto;width:60px;"><div>Rank</div></div>
                <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="text-align:center;flex:60 0 auto;width:60px;"><div>Lvl</div></div>
                <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="text-align:center;flex:80 0 auto;width:80px;"><div>Cost</div></div>
                <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="flex:150 0 auto;width:150px;"><div>Material</div></div>
                <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="flex:150 0 auto;width:150px;"><div>Material</div></div>
                <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="flex:150 0 auto;width:150px;"><div>Material</div></div>
                <div class="rt-th -cursor-pointer" role="columnheader" tabindex="-1" style="flex:150 0 auto;width:150px;"><div>Material</div></div>
              </div>
            </div>
            <div class="rt-tbody" style="min-width:1200px;">
              <?php
              $rows = [
                [1,20,20000,'Agnidus Agate Sliver',1,'','', 'Rainbow Rose',3,"Recruit's Insignia",3],
                [2,40,40000,'Agnidus Agate Fragment',3,'Fragment of a Golden Melody',2,'Rainbow Rose',10,"Recruit's Insignia",15],
                [3,50,60000,'Agnidus Agate Fragment',6,'Fragment of a Golden Melody',4,'Rainbow Rose',20,"Sergeant's Insignia",12],
                [4,60,80000,'Agnidus Agate Fragment',3,'Fragment of a Golden Melody',8,'Rainbow Rose',30,"Sergeant's Insignia",18],
                [5,70,100000,'Agnidus Agate Fragment',6,'Fragment of a Golden Melody',12,'Rainbow Rose',45,"Lieutenant's Insignia",12],
                [6,80,120000,'Agnidus Agate Gemstone',6,'Fragment of a Golden Melody',20,'Rainbow Rose',60,"Lieutenant's Insignia",24],
              ];
              foreach($rows as $r):
                [$rank,$lvl,$cost,$m1,$c1,$m2,$c2,$m3,$c3,$m4,$c4] = $r;
                $mat = [
                  [$m1,$c1],
                  [$m2,$c2],
                  [$m3,$c3],
                  [$m4,$c4],
                ];
              ?>
                <div class="rt-tr-group" role="rowgroup">
                  <div class="rt-tr -odd" role="row">
                    <div class="rt-td" role="gridcell" style="justify-content:center;text-align:center;flex:60 0 auto;width:60px;"><?php echo $rank; ?></div>
                    <div class="rt-td" role="gridcell" style="justify-content:center;text-align:center;flex:60 0 auto;width:60px;"><?php echo $lvl; ?></div>
                    <div class="rt-td" role="gridcell" style="justify-content:center;text-align:center;flex:80 0 auto;width:80px;"><?php echo number_format($cost); ?></div>

                    <?php for($i=0;$i<4;$i++):
                      [$mn,$cnt] = $mat[$i];
                      $img = 'https://gamewidth.net/wp-content/themes/Xiaoyu%20Tekken7/images/genshin/farming/'.rawurlencode(str_replace(' ','_', ucfirst($mn))).'.png';
                    ?>
                      <div class="rt-td" role="gridcell" style="flex:150 0 auto;width:150px;">
                        <?php if(!empty($mn)): ?>
                          <div class="table-image-wrapper">
                            <img class="table-image" src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($mn); ?>">
                            <span class="table-image-count"><?php echo (int)$cnt; ?></span>
                          </div>
                          <?php echo esc_html($mn); ?>
                        <?php endif; ?>
                      </div>
                    <?php endfor; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- ========== SHOWCASE (same DOM) ========== -->
      <h2 class="character-category">Arlecchino Showcase</h2>
      <div class="character-showcase" id="showcase">
        <lite-youtube videoid="wIJZPUbjv6Y" params="rel=0"></lite-youtube>
      </div>
    </div><!-- /.character -->

  </main>
</div>

<?php get_footer('home1'); ?>
