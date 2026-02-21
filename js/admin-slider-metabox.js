// /js/admin-slider-metabox.js
jQuery(function ($) {
  const $box = $('.gw-slider-metabox[data-gw-slider-metabox="1"]');
  if (!$box.length) return;

  const $hidden = $box.find('[data-gw-hidden="1"]'); // name="slider_items"（JSON保険）
  const $list   = $box.find('[data-gw-list="1"]');
  const $status = $box.find('[data-gw-yt-status="1"]');

  function escHtml(s) {
    return String(s ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;");
  }

  function parseYouTubeId(raw) {
    raw = (raw || "").trim();
    if (!raw) return "";
    if (/^[a-zA-Z0-9_-]{11}$/.test(raw)) return raw;

    const m1 = raw.match(/[?&]v=([a-zA-Z0-9_-]{11})/);
    if (m1) return m1[1];
    const m2 = raw.match(/youtu\.be\/([a-zA-Z0-9_-]{11})/);
    if (m2) return m2[1];
    const m3 = raw.match(/\/shorts\/([a-zA-Z0-9_-]{11})/);
    if (m3) return m3[1];
    const m4 = raw.match(/\/embed\/([a-zA-Z0-9_-]{11})/);
    if (m4) return m4[1];

    return "";
  }

  // ===== JSON hidden（保険） =====
  function getItemsFromJson() {
    const raw = $hidden.val() || "[]";
    try {
      const v = JSON.parse(raw);
      return Array.isArray(v) ? v : [];
    } catch {
      return [];
    }
  }

  function setItemsToJson(items) {
    $hidden.val(JSON.stringify(items));
  }

  // ===== DOM（配列input）から items を再構築（保存の本体と同期）=====
  function buildItemsFromDom() {
    const items = [];
    $list.find("li.gw-slider-item").each(function () {
      const $li = $(this);
      const type = $li.find('input[name="gw_slider_item_type[]"]').val();
      const val  = $li.find('input[name="gw_slider_item_value[]"]').val();

      if (type === "youtube") {
        const id = parseYouTubeId(val);
        if (id) items.push({ type: "youtube", id });
      } else if (type === "image") {
        const url = (val || "").trim();
        if (url) items.push({ type: "image", url });
      }
    });
    return items;
  }

  function syncJsonFromDom() {
    setItemsToJson(buildItemsFromDom());
  }

  function renderImage(url) {
    return `
      <li class="gw-slider-item" style="list-style:none; margin:0 0 10px;">
        <img src="${escHtml(url)}" alt="" style="max-width:160px;height:auto;display:block;">
        <div style="margin-top:4px;">
          <a href="#" data-gw-action="remove">Remove</a>
        </div>

        <!-- ✅ 保存の本体（配列でPOST） -->
        <input type="hidden" name="gw_slider_item_type[]" value="image">
        <input type="hidden" name="gw_slider_item_value[]" value="${escHtml(url)}">
      </li>
    `;
  }

  function renderYoutube(id) {
    const thumb = `https://img.youtube.com/vi/${id}/mqdefault.jpg`;
    return `
      <li class="gw-slider-item" style="list-style:none; margin:0 0 10px;">
        <img src="${escHtml(thumb)}" alt="" style="max-width:160px;height:auto;display:block;">
        <div style="margin-top:4px;">
          <code style="font-size:12px;">YT: ${escHtml(id)}</code>
          <a href="#" data-gw-action="remove">Remove</a>
        </div>

        <!-- ✅ 保存の本体（配列でPOST） -->
        <input type="hidden" name="gw_slider_item_type[]" value="youtube">
        <input type="hidden" name="gw_slider_item_value[]" value="${escHtml(id)}">
      </li>
    `;
  }

  // 初回：DOM→JSON同期（編集画面を開いた直後の状態を正規化）
  syncJsonFromDom();

  // ✅ 画像追加（data-gw-action="select-images"）
  $box.on("click", '[data-gw-action="select-images"]', function () {
    const frame = wp.media({ title: "Select Images", multiple: true });

    frame.on("select", function () {
      const attachments = frame.state().get("selection").toJSON();
      attachments.forEach((a) => {
        if (!a || !a.url) return;
        $list.append(renderImage(a.url));
      });

      syncJsonFromDom(); // ✅ 追加後に同期（保存＆状態）
      $status.html(`<span style="color:#1d2327;">画像を追加しました</span>`);
    });

    frame.open();
  });

  // ✅ YouTube追加（入力は消さない／追加内容を表示／重複防止）
  $box.on("click", '[data-gw-action="add-youtube"]', function () {
    const $input = $box.find('[data-gw-yt-input="1"]');
    const raw = String($input.val() || ""); // ←入力は残す
    const id = parseYouTubeId(raw);

    if (!id) {
      $status.html('<span style="color:#b32d2e;">YouTube URL または 11文字ID を入れてください</span>');
      return;
    }

    // 重複防止（DOM基準）
    const current = buildItemsFromDom();
    const already = current.some((x) => x.type === "youtube" && x.id === id);
    if (already) {
      $status.html(`<span style="color:#b32d2e;">すでに追加済み：</span><code>${escHtml(id)}</code>（入力：${escHtml(raw)}）`);
      return;
    }

    $list.append(renderYoutube(id));
    syncJsonFromDom(); // ✅ 追加後に同期

    // ✅ 入力欄は消さない（ここ重要）
    // $input.val("");

    $status.html(`追加：<code>${escHtml(id)}</code>（入力：<span style="opacity:.8">${escHtml(raw)}</span>）`);
  });

  // ✅ 削除（liごと消える＝配列inputも消える）
  $box.on("click", '[data-gw-action="remove"]', function (e) {
    e.preventDefault();
    $(this).closest("li.gw-slider-item").remove();
    syncJsonFromDom();
    $status.html('<span style="color:#1d2327;">削除しました</span>');
  });
});
