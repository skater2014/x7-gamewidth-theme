/* ===== gw-gantt-admin.js v7.1 =====
 * - Add / Duplicate(値込み+新UID) / Delete
 * - Sortable(grid)
 * - Project & Item は input[list]（自由入力）
 * - WPメディアでサムネ選択OK（wp_enqueue_media 必須）
 */
(function($){
  function tmplCard(){ return $($('#gw-card-template').html()); }
  function genUID(){ return 'gw' + Math.random().toString(36).slice(2,10) + Date.now().toString(36).slice(-4); }

  function setThumb($card, url){
    $card.find('.gw-thumb-url').val(url||'');
    $card.find('.gw-thumb-preview').html(url?('<img src="'+url+'" alt="">'):'');
  }
  function pickMedia($card){
    if (!window.wp || !wp.media) { alert('Media library is not available.'); return; }
    const frame = wp.media({title:'Select Thumbnail', library:{type:'image'}, multiple:false, button:{text:'Select'}});
    frame.on('select', function(){
      const f = frame.state().get('selection').first().toJSON();
      setThumb($card, f.url||'');
    });
    frame.open();
  }

  function initSortable(){
    const $grid = $('.gw-card-grid');
    if ($grid.length===0) return;
    if ($grid.data('ui-sortable')) $grid.sortable('destroy');
    $grid.sortable({
      handle: '.gw-card__handle',
      items:  '> .gw-card',
      placeholder: 'gw-placeholder',
      tolerance: 'pointer',
      forcePlaceholderSize: true,
      helper: 'clone'
    });
  }

  function syncTitle($el){
    const t = ($el.val()||'').trim() || 'Event';
    $el.closest('.gw-card').find('.gw-card__title').text(t);
  }

  function defaultProjectIfScoped($card){
    const cur = $('.gw-card-grid').attr('data-current-project') || '';
    if (cur!==''){
      const $inp = $card.find('input[name="gw_project[]"]');
      if (($inp.val()||'')==='') $inp.val(cur);
    }
  }

  // 値込み複製（UIDは新規採番）
  function cloneWithValues($src){
    const $clone = $src.clone(false, false);
    // input, textarea を順序対応でコピー
    const $srcInputs   = $src.find('input, textarea');
    const $cloneInputs = $clone.find('input, textarea');
    $srcInputs.each(function(i){
      const $from = $(this);
      const $to   = $cloneInputs.eq(i);
      if ($to.is('[name="gw_uid[]"]')) return; // UIDは後で上書き
      if ($to.is(':checkbox,:radio')) $to.prop('checked', $from.prop('checked'));
      else $to.val($from.val());
    });
    $clone.find('input[name="gw_uid[]"]').val(genUID());
    syncTitle($clone.find('input[name="gw_title[]"]'));
    setThumb($clone, $clone.find('.gw-thumb-url').val());
    defaultProjectIfScoped($clone);
    return $clone;
  }

  function bind(){
    // タイトル→ヘッダ
    $(document).on('input','input[name="gw_title[]"]', function(){ syncTitle($(this)); });

    // メディア
    $(document).on('click', '.gw-thumb-pick',  function(){ pickMedia($(this).closest('.gw-card')); });
    $(document).on('click', '.gw-thumb-clear', function(){ setThumb($(this).closest('.gw-card'), ''); });

    // 追加
    $(document).on('click', '#gw-add-card', function(){
      const $new = tmplCard();
      $new.find('input[name="gw_uid[]"]').val(genUID());
      defaultProjectIfScoped($new);
      $('.gw-card-grid').append($new);
      initSortable(); $('.gw-card-grid').sortable('refresh');
      $new.find('input[name="gw_title[]"]').focus();
    });

    // 複製
    $(document).on('click', '.gw-dup', function(){
      const $src   = $(this).closest('.gw-card');
      const $clone = cloneWithValues($src);
      $('.gw-card-grid').append($clone);
      initSortable(); $('.gw-card-grid').sortable('refresh');
      $clone.find('input[name="gw_title[]"]').focus();
    });

    // 削除
    $(document).on('click','.gw-del', function(){
      if(confirm('Delete this card?')){
        $(this).closest('.gw-card').remove();
        $('.gw-card-grid').sortable('refresh');
      }
    });

    // 多重送信ガード
    $(document).on('submit', 'form', function(){
      const $btns = $(this).find('button[type="submit"], .button-primary');
      $btns.prop('disabled', true);
      setTimeout(()=> $btns.prop('disabled', false), 3000);
    });
  }

  $(function(){ initSortable(); bind(); });
})(jQuery);
