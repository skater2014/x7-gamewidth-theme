<?php
// Discord
$guild_id   = '1167148214365982831';
$invite_url = 'https://discord.gg/p4rfJPBg';
?>
<div id="comment-area" class="comment-area-tabs">

  <div class="tabs" role="tablist" aria-label="Comments / Discord">
    <button class="tab-btn is-active" role="tab" aria-selected="true"
            aria-controls="tab-comments" id="tabbtn-comments" data-tab="comments">Comments</button>
    <button class="tab-btn" role="tab" aria-selected="false"
            aria-controls="tab-discord" id="tabbtn-discord" data-tab="discord">Discord</button>
  </div>

  <section id="tab-comments" class="tab-panel is-active" role="tabpanel" aria-labelledby="tabbtn-comments">
    <?php if ( have_comments() ) : ?>
      <h3 id="comments">Comment</h3>

      <?php
      $list_args = array('type' => 'comment');
      if ( function_exists('my_comment_list_en') ) $list_args['callback'] = 'my_comment_list_en';
      ?>
      <ol class="comments-list" id="custom-comments">
        <?php wp_list_comments( $list_args ); ?>
      </ol>

      <?php if ( get_comment_pages_count() > 1 && get_option('page_comments') ) : ?>
        <div class="comment-page-link">
          <?php paginate_comments_links(array('prev_text'=>'&laquo; Prev','next_text'=>'Next &raquo;')); ?>
        </div>
      <?php endif; ?>

      <?php
      $trackbacks = get_comments(array(
        'post_id'=>get_the_ID(),'status'=>'approve','type'=>'pings',
      ));
      if ( ! empty($trackbacks) ) : ?>
        <h3 id="trackbacks">Trackback</h3>
        <ol class="trackback-list" id="custom-trackback">
          <?php foreach ( $trackbacks as $comment ) : ?>
            <li class="clearfix" id="comment-<?php echo (int)$comment->comment_ID; ?>">
              <div class="comment-author clearfix">
                <p class="comment-author-name">
                  <?php
                  $url = $comment->comment_author_url;
                  $name = $comment->comment_author;
                  echo $url ? '<a href="'.esc_url($url).'" target="_blank" title="'.esc_attr($name).'">'.esc_html($name).'</a>' : esc_html($name);
                  ?>
                  <span class="says">says:</span>
                </p>
                <p class="comment-meta">
                  <a href="<?php echo esc_url( get_comment_link($comment->comment_ID) ); ?>">
                    <?php echo get_comment_date('', $comment); ?>
                    <span><?php echo get_comment_time('', false, $comment); ?></span>
                  </a>
                  <?php if ( current_user_can('edit_comment', $comment->comment_ID) ) : ?>
                    <a class="edit" href="<?php echo esc_url( get_edit_comment_link($comment) ); ?>">（編集）</a>
                  <?php endif; ?>
                </p>
              </div>
              <div class="trackback-body">
                <?php if ( '0' === $comment->comment_approved ) : ?>
                  <p class="attention"><em>あなたのトラックバックは承認待ちです。</em></p>
                <?php endif; ?>
                <p><?php echo esc_html( get_comment_text($comment) ); ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    <?php endif; ?>

    <?php if ( comments_open() ) : ?>
      <div class="cbox cbox--form"><?php comment_form(); ?></div>
    <?php else : ?>
      <p>現在コメントは受け付けておりません。</p>
    <?php endif; ?>

    <?php if ( pings_open() ) : ?>
      <h3 id="trackback-url">Trackback URL</h3>
      <p>
        <input id="trackback_url" readonly="readonly"
               value="<?php echo esc_attr( function_exists('get_trackback_url') ? get_trackback_url() : '' ); ?>"
               type="text" onclick="this.select();" />
      </p>
    <?php else : ?>
      <p>現在トラックバックは受け付けておりません。</p>
    <?php endif; ?>
  </section>

  <section id="tab-discord" class="tab-panel" role="tabpanel" aria-labelledby="tabbtn-discord" hidden>
    <h3 class="discord-title">Discord</h3>
    <p class="discord-cta">
      <a class="btn-discord" href="<?php echo esc_url($invite_url); ?>" target="_blank" rel="noopener">Discordに参加</a>
    </p>
    <div class="discord-widget-wrap">
      <iframe
        src="https://discord.com/widget?id=<?php echo esc_attr(preg_replace('/\D/','',$guild_id)); ?>&theme=dark"
        width="100%" height="420" allowtransparency="true" frameborder="0"
        sandbox="allow-popups allow-popups-to-escape-sandbox allow-same-origin allow-scripts"></iframe>
    </div>
    <div class="discord-stats" id="discord-stats" hidden>
      <span id="discord-name"></span>
      <span id="discord-online"></span>
    </div>
  </section>
</div>

<script>
(function(){
  var root = document.querySelector('#comment-area.comment-area-tabs');
  if(!root) return;
  var btns = root.querySelectorAll('.tab-btn');
  var panels = { comments: root.querySelector('#tab-comments'), discord: root.querySelector('#tab-discord') };
  function show(tab){
    if(!panels[tab]) tab='comments';
    btns.forEach(function(b){ var on=(b.dataset.tab===tab); b.classList.toggle('is-active',on); b.setAttribute('aria-selected',on?'true':'false'); });
    Object.keys(panels).forEach(function(k){ var on=(k===tab); panels[k].classList.toggle('is-active',on); panels[k].toggleAttribute('hidden',!on); });
  }
  btns.forEach(function(b){ b.addEventListener('click', function(){ show(b.dataset.tab); }); });
  show( (location.hash.replace('#','')==='discord') ? 'discord' : 'comments' );
})();
</script>
