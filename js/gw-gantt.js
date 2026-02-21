/* ===== GW Gantt v6.7 =====
 * 修正点:
 * - 縦スクロールはページ、横スクロールはガントのみ（方向ロック強化）
 * - トラックパッド横スクロール( deltaX )もガントに吸収
 * - Shift+ホイールで横送りも維持
 * - モバイル全画面モーダルの背景ロック/解除を堅牢化（visibilitychange/pagehide対応）
 * - スライダー: 横のみスライド、縦はページに委譲。pointer capture の確実な解除
 */

(function(){
  const DAY = 24*60*60*1000;
  const DOW_EN = ["Sun","Mon","Tue","Wed","Thu","Fri","Sat"];

  const gantt = document.getElementById('gw-gantt');
  const scale = document.getElementById('gw-scale');
  const rows  = document.getElementById('gw-rows');
  const modal = document.getElementById('eventModal');
  if(!gantt || !scale || !rows || !modal) return;

  // モーダルを body 直下へ（1回だけ）
  if (modal.parentNode !== document.body) document.body.appendChild(modal);

  // 内部シート
  const sheet = document.createElement('div');
  sheet.className = 'gw-sheet';
  gantt.insertBefore(sheet, scale);
  sheet.appendChild(scale);
  sheet.appendChild(rows);

  const ajaxURL = (window.gwGanttAjax) || (window.ajaxurl) || '/wp-admin/admin-ajax.php';
  const isMobile = ()=> window.matchMedia('(max-width: 640px)').matches;

  let state = { allEvents:[], months:[], monthIdx:0, days:0, monthStartTs:0, monthEndTs:0, todayIdx:-1 };

  const floorDay = (ts)=>{ const d=new Date(ts); d.setHours(0,0,0,0); return d.getTime(); };
  const ceilDay  = (ts)=>{ const d=new Date(ts); d.setHours(23,59,59,999); return d.getTime(); };
  const clamp = (n,min,max)=> Math.max(min, Math.min(max,n));
  const getVarPx = (el, name, fallback)=>{ const v=parseFloat(getComputedStyle(el).getPropertyValue(name)); return isNaN(v)?fallback:v; };

  /* ==== データ取得 ==== */
  async function load(){
    const url = ajaxURL + (ajaxURL.includes('?')?'&':'?') + 'action=gw_events';
    const res = await fetch(url, {credentials:'same-origin'});
    if(!res.ok) throw new Error('Failed to load events');
    const data = await res.json();

    const seen=new Set(), events=[];
    for(const ev of data){
      const key = (ev.title||'')+'|'+(ev.item||'')+'|'+(ev.group||'')+'|'+(ev.start_ts||'')+'|'+(ev.end_ts||'');
      if(seen.has(key)) continue; seen.add(key);
      ev.start_ts=Number(ev.start_ts); ev.end_ts=Number(ev.end_ts);
      events.push(ev);
    }
    events.sort((a,b)=> a.start_ts - b.start_ts || a.end_ts - b.end_ts);
    state.allEvents = events;

    // 月配列（前後+1ヶ月）
    const minTs = events.length ? floorDay(events.reduce((m,e)=>Math.min(m,e.start_ts), 9e15)) : floorDay(Date.now());
    const maxTs = events.length ? ceilDay (events.reduce((m,e)=>Math.max(m,e.end_ts ), 0    )) : ceilDay(Date.now());

    const months=[]; let cur=new Date(minTs); cur.setDate(1); cur.setHours(0,0,0,0); cur.setMonth(cur.getMonth()-1);
    const end=new Date(maxTs); end.setDate(1); end.setHours(0,0,0,0); end.setMonth(end.getMonth()+1);
    while(cur<=end){
      const startTs=cur.getTime(); const endOf=new Date(cur); endOf.setMonth(cur.getMonth()+1,0); endOf.setHours(23,59,59,999);
      months.push({startTs,endTs:endOf.getTime(),label:`${cur.getFullYear()}/${String(cur.getMonth()+1).padStart(2,'0')}`});
      cur.setMonth(cur.getMonth()+1,1);
    }
    state.months=months;

    const today=Date.now();
    const idxToday=months.findIndex(m=> today>=m.startTs && today<=m.endTs);
    state.monthIdx= idxToday>=0 ? idxToday : 1;

    installMonthPicker();
    setMonth(state.monthIdx);
  }

  function installMonthPicker(){
    const toolbar = document.querySelector('.gw-toolbar');
    if(!toolbar) return;
    let sel = toolbar.querySelector('select.gw-month-select');
    if(!sel){ sel=document.createElement('select'); sel.className='gw-month-select'; toolbar.appendChild(sel); }
    sel.replaceChildren();
    state.months.forEach((m,i)=>{
      const opt=document.createElement('option'); opt.value=String(i); opt.textContent=m.label;
      if(i===state.monthIdx) opt.selected=true; sel.appendChild(opt);
    });
    sel.addEventListener('change', ()=> setMonth(parseInt(sel.value,10)));
  }

  function autoFitCells(){
    const labelW = getVarPx(gantt, '--gw-label', 200);
    const viewport = gantt.clientWidth || 0;
    const target   = Math.max(0, viewport - labelW);
    if(!target || state.days<=0) return;
    const raw = Math.floor(target / state.days);
    const cell = clamp(raw, 44, 80);
    sheet.style.setProperty('--gw-cell', cell + 'px');
  }

  function setMonth(idx){
    idx = clamp(idx, 0, state.months.length-1);
    state.monthIdx = idx;

    const m = state.months[idx];
    state.monthStartTs = m.startTs;
    state.monthEndTs   = m.endTs;
    state.days = Math.round((floorDay(m.endTs) - floorDay(m.startTs))/DAY) + 1;

    const tIdx = Math.round((floorDay(Date.now()) - state.monthStartTs)/DAY);
    state.todayIdx = (tIdx>=0 && tIdx<state.days) ? tIdx : -1;

    sheet.style.setProperty('--gw-days', String(state.days));

    autoFitCells();
    renderScale(m);
    renderRows();

    if(state.todayIdx >= 0){
      const cell = getVarPx(sheet, '--gw-cell', 52);
      const x = (getVarPx(gantt, '--gw-label', 200)) + (state.todayIdx * cell) - (cell*3);
      gantt.scrollTo({left: Math.max(0,x), behavior:'auto'});
    }

    const sel = document.querySelector('.gw-toolbar select.gw-month-select');
    if(sel && Number(sel.value)!==idx) sel.value=String(idx);
  }

  /* ==== スケール（曜↑・日↓） ==== */
  function renderScale(month){
    const monthbar=document.createElement('div'); monthbar.className='gw-scale-monthbar';
    const left1=document.createElement('div'); left1.className='gw-scale-left';
    const mlabel=document.createElement('div'); mlabel.className='gw-month'; mlabel.textContent=month.label;
    monthbar.append(left1, mlabel);

    const daybar=document.createElement('div'); daybar.className='gw-scale-daybar';
    const left2=document.createElement('div'); left2.className='gw-scale-left';
    daybar.append(left2);

    const todayYMD = new Date().toISOString().slice(0,10);

    for(let i=0;i<state.days;i++){
      const ts=state.monthStartTs + i*DAY;
      const d=new Date(ts);
      const dow = d.getDay();
      const dd  = String(d.getDate()).padStart(2,'0');

      const el=document.createElement('div'); el.className='gw-day';
      if (dow===1) el.classList.add('is-week');       // Mon=太線
      if (d.toISOString().slice(0,10) === todayYMD) el.classList.add('is-today');

      el.innerHTML = `<span class="w">${DOW_EN[dow]}</span><span class="d">${dd}</span>`;
      daybar.appendChild(el);
    }
    scale.replaceChildren(monthbar, daybar);
  }

  /* ==== Rows（当月のみ） ==== */
  function renderRows(){
    const rowsFrag=document.createDocumentFragment();
    const monthS=state.monthStartTs, monthE=state.monthEndTs;

    const evsInMonth=state.allEvents.filter(ev=> !(ev.end_ts<monthS || ev.start_ts>monthE));
    const groups=new Map();
    for(const ev of evsInMonth){
      const g=(ev.group||'Unspecified').trim()||'Unspecified';
      if(!groups.has(g)) groups.set(g, []);
      groups.get(g).push(ev);
    }
    const ordered=Array.from(groups.entries()).sort((a,b)=>{
      const aMin=Math.min(...a[1].map(e=> Math.max(monthS,e.start_ts)));
      const bMin=Math.min(...b[1].map(e=> Math.max(monthS,e.start_ts)));
      return aMin-bMin;
    });

    const makeColumnLines=()=>{
      const frag=document.createDocumentFragment();
      const d0 = new Date(state.monthStartTs);
      for(let i=0;i<state.days;i++){
        const el = document.createElement('i');
        const weekday = (d0.getDay() + i) % 7;
        if(weekday===1) el.className='is-week'; // Monday
        frag.appendChild(el);
      }
      return frag;
    };

    for(const [gname, evs] of ordered){
      const gEl=document.createElement('div'); gEl.className='gw-group';

      const head=document.createElement('div'); head.className='gw-group__title';
      const headLabel=document.createElement('div'); headLabel.className='label'; headLabel.textContent=gname;
      const headGrid=document.createElement('div'); headGrid.className='grid'; headGrid.appendChild(makeColumnLines());
      head.append(headLabel, headGrid);
      gEl.appendChild(head);

      for(const ev of evs){
        const row=document.createElement('div'); row.className='gw-row';

        const label=document.createElement('div'); label.className='gw-label';
        const ttl=document.createElement('span'); ttl.className='title'; ttl.textContent=ev.title||'(no title)';
        const meta=document.createElement('span'); meta.className='meta'; meta.textContent=`${ev.item||'other'} • ${ev.start} – ${ev.end}`;
        label.append(ttl, meta);

        const grid=document.createElement('div'); grid.className='gw-grid'; grid.appendChild(makeColumnLines());

        const startIdx=Math.max(0, Math.floor((floorDay(ev.start_ts)-monthS)/DAY));
        const endIdx=Math.min(state.days-1, Math.floor((ceilDay(ev.end_ts)-monthS)/DAY));
        if(endIdx<0 || startIdx>state.days-1) continue;

        const bar=document.createElement('div');
        bar.className='gw-bar'; bar.dataset.item=ev.item||'other'; bar.title=ev.title;
        bar.style.gridColumn=`${startIdx+1} / span ${Math.max(endIdx-startIdx+1,1)}`;
        bar.textContent=ev.title;

        bar.tabIndex=0; bar.setAttribute('role','button');
        bar.addEventListener('click', ()=> openModal(ev));
        label.addEventListener('click', ()=> openModal(ev));
        bar.addEventListener('keydown', (e)=>{ if(e.key==='Enter'||e.key===' ') { e.preventDefault(); openModal(ev);} });

        grid.appendChild(bar);
        row.append(label, grid);
        gEl.appendChild(row);
      }
      rowsFrag.appendChild(gEl);
    }
    rows.replaceChildren(rowsFrag);
  }

  /* ==== モーダル ==== */
  const modalTitle=document.getElementById('eventModalLabel');
  const mediaGrid =document.getElementById('gw-media');
  const slider    =document.getElementById('gw-media-slider');
  const track     =document.getElementById('gw-media-track');
  const dots      =document.getElementById('gw-media-dots');
  const dateRange =document.getElementById('eventDateRange');
  const statusEl  =document.getElementById('eventStatus');
  const remainEl  =document.getElementById('eventRemain');
  const detailsEl =document.getElementById('eventDetails');

  function lockBody(){
    const y = window.scrollY || document.documentElement.scrollTop;
    document.body.dataset.gwLockScrollY = String(y);
    document.body.style.top = `-${y}px`;
    document.body.classList.add('gw--lock');
  }
  function unlockBody(){
    const y = parseInt(document.body.dataset.gwLockScrollY || '0', 10);
    document.body.classList.remove('gw--lock');
    document.body.style.top = '';
    window.scrollTo(0, y);
  }

  function openModal(ev){
    modalTitle.textContent=ev.title||'';
    dateRange.textContent =`${ev.start} – ${ev.end}`;
    detailsEl.textContent =ev.content||'';

    const now=Date.now(), s0=floorDay(ev.start_ts), e0=ceilDay(ev.end_ts);
    let status='ongoing', remain=0;
    if(now<s0){ status='upcoming'; remain=Math.ceil((s0-now)/DAY); }
    else if(now>e0){ status='finished'; remain=Math.ceil((now-e0)/DAY); }
    else{ remain=Math.ceil((e0-now)/DAY); }
    statusEl.textContent=status;
    remainEl.textContent = status==='ongoing' ? `${remain} day(s) left`
                        : status==='upcoming' ? `in ${remain} day(s)` : `${remain} day(s) ago`;

    buildModalMedia(ev);

    updateClocks(); if(!clockTimer) clockTimer=setInterval(updateClocks,1000);

    lockBody();
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden','false');
  }
  function closeModal(){
    modal.classList.remove('is-open','is-onecol','is-twocol');
    modal.setAttribute('aria-hidden','true');
    unlockBody();
  }
  modal.addEventListener('click', (e)=>{ if(e.target.closest('[data-close-modal]')) return closeModal(); if(e.target.classList.contains('gw-modal__overlay')) return closeModal(); });
  document.addEventListener('keydown', (e)=>{ if(e.key==='Escape' && modal.classList.contains('is-open')) closeModal(); });

  // 背景ロック取り逃し対策（タブ切替・ページ一時非表示）
  document.addEventListener('visibilitychange', ()=>{ if(document.visibilityState==='hidden') unlockBody(); });
  window.addEventListener('pagehide', unlockBody);
  // iOS のラバーバンドを抑える（オーバーレイ上のタッチを止める）
  modal.addEventListener('touchmove', (e)=>{ if(!e.target.closest('.gw-modal__dialog')) e.preventDefault(); }, {passive:false});

  function makeMediaBoxImg(src, alt=''){
    const box=document.createElement('div'); box.className='media-box';
    const img=document.createElement('img'); img.src=src; img.alt=alt;
    box.appendChild(img); return box;
  }
  function makeMediaBoxLiteYT(videoId){
    const box=document.createElement('div'); box.className='media-box';
    const lite=document.createElement('lite-youtube'); lite.setAttribute('videoid', String(videoId));
    box.appendChild(lite); return box;
  }

  function buildModalMedia(ev){
    mediaGrid.replaceChildren();
    track.replaceChildren(); dots.replaceChildren();

    const items=[];
    if(ev.thumb && String(ev.thumb).trim()) items.push(makeMediaBoxImg(ev.thumb, ev.title||''));
    if(ev.video && String(ev.video).trim()) items.push(makeMediaBoxLiteYT(ev.video));

    if(isMobile()){
      // モバイル: スライダーON、グリッドOFF
      slider.hidden = false;
      modal.classList.remove('is-twocol'); modal.classList.add('is-onecol');

      const slides=[];
      for(const el of items){
        const s=document.createElement('div'); s.className='gw-media-slide';
        s.appendChild(el); track.appendChild(s); slides.push(s);
      }
      initSlider(slides);
    }else{
      // PC/タブ: グリッドON、スライダーOFF
      slider.hidden = true;
      if(items.length>=2){ modal.classList.remove('is-onecol'); modal.classList.add('is-twocol'); for(const el of items) mediaGrid.appendChild(el); }
      else{ modal.classList.remove('is-twocol'); modal.classList.add('is-onecol'); if(items[0]) mediaGrid.appendChild(items[0]); }
    }
  }

  /* ==== モバイルスライダー ==== */
  function initSlider(slides){
    let index=0, capturedId=null;
    function pages(){ return Math.max(1, slides.length); }
    function update(){
      const w=slider.clientWidth;
      track.style.transform=`translate3d(${-index*w}px,0,0)`;
      dots.replaceChildren();
      for(let i=0;i<pages();i++){
        const b=document.createElement('button'); if(i===index) b.classList.add('is-active');
        b.addEventListener('click', ()=>{ index=i; update(); }); dots.appendChild(b);
      }
    }
    const prev = slider.querySelector('.gw-media-prev');
    const next = slider.querySelector('.gw-media-next');
    prev.onclick = ()=>{ index=Math.max(0,index-1); update(); };
    next.onclick = ()=>{ index=Math.min(pages()-1,index+1); update(); };

    // スワイプ（横方向のみ。縦はページへ）
    let dragging=false, startX=0, startY=0, mode=null;
    slider.addEventListener('pointerdown', (e)=>{
      dragging=true; startX=e.clientX; startY=e.clientY; mode=null;
      capturedId=e.pointerId; try{ slider.setPointerCapture(capturedId); }catch(_){}
    });
    slider.addEventListener('pointermove', (e)=>{
      if(!dragging) return;
      const w=slider.clientWidth; const dx=e.clientX-startX; const dy=e.clientY-startY;
      if(!mode){
        if(Math.abs(dx) > 8 && Math.abs(dx) > Math.abs(dy)*1.2) mode='x';
        else if(Math.abs(dy) > 8) { dragging=false; // 縦はページへ
          try{ slider.releasePointerCapture(capturedId); }catch(_){}
          return;
        }
      }
      if(mode==='x'){ track.style.transform=`translate3d(${-index*w + (-dx)}px,0,0)`; }
    });
    function endDrag(e){
      if(!dragging) return; dragging=false;
      const w=slider.clientWidth; const dx=e.clientX-startX;
      if(mode==='x' && Math.abs(dx)>w*0.2){ index += (dx>0?-1:1); index=clamp(index,0,pages()-1); }
      try{ slider.releasePointerCapture(capturedId); }catch(_){}
      update();
    }
    slider.addEventListener('pointerup', endDrag);
    slider.addEventListener('pointercancel', endDrag);
    slider.addEventListener('pointerleave', endDrag);

    window.addEventListener('resize', update, {passive:true});
    update();
  }

  /* ==== 時計 ==== */
  let clockTimer=null;
  function pad(n){ return (n<10?'0':'')+n; }
  function updateClocks(){ const d=new Date(); const local=`${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())} ${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`; const utc=d.toISOString().slice(11,19); const lc=document.getElementById('gw-clock-local'); const uc=document.getElementById('gw-clock-utc'); if(lc) lc.textContent=local; if(uc) uc.textContent=`(UTC ${utc})`; }

  /* ==== ツールバー ==== */
  document.querySelectorAll('.gw-toolbar .gw-nav').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      const act=btn.dataset.nav;
      if(act==='prev') setMonth(state.monthIdx-1);
      else if(act==='next') setMonth(state.monthIdx+1);
      else if(act==='today'){
        const t=Date.now(); const idx=state.months.findIndex(m=> t>=m.startTs && t<=m.endTs);
        setMonth(idx>=0?idx:state.monthIdx);
      }
    });
  });

  /* ==== ホイール補助（px換算） ==== */
  function wheelPixels(e){
    // deltaMode: 0=px, 1=行, 2=ページ
    if (e.deltaMode === 0) return {x:e.deltaX, y:e.deltaY};
    if (e.deltaMode === 1) { const f=16; return {x:e.deltaX*f, y:e.deltaY*f}; }
    const page = window.innerHeight || 800;
    return {x:e.deltaX*page, y:e.deltaY*page};
  }

  /* ==== 横ドラッグスクロール（方向ロック + トラックパッド対応） ==== */
  (function enableSafeDrag(el){
    let dragging=false, startX=0, startY=0, startLeft=0, mode=null;
    const isInteractive=(target)=> !!target.closest('.gw-bar, .gw-label, a, button, input, textarea, select, lite-youtube, lite-youtube-embed');

    el.addEventListener('pointerdown', (e)=>{
      if(e.button !== undefined && e.button !== 0) return;
      if(isInteractive(e.target)) return;
      dragging=true; startX=e.clientX; startY=e.clientY; startLeft=el.scrollLeft; mode=null;
      el.classList.add('is-dragging');
    }, {passive:true});

    el.addEventListener('pointermove', (e)=>{
      if(!dragging) return;
      const dx=e.clientX - startX, dy=e.clientY - startY;
      if(!mode){
        if(Math.abs(dx) > 8 && Math.abs(dx) > Math.abs(dy)*1.2) mode='x';
        else if(Math.abs(dy) > 8) { // 縦方向を優先 → ページスクロールに委ねる
          dragging=false; el.classList.remove('is-dragging'); return;
        }
      }
      if(mode==='x'){ el.scrollLeft = startLeft - dx; }
    }, {passive:true});

    const end=()=>{ dragging=false; el.classList.remove('is-dragging'); };
    el.addEventListener('pointerup', end, {passive:true});
    el.addEventListener('pointercancel', end, {passive:true});
    el.addEventListener('pointerleave', end, {passive:true});

    // ホイール：
    // 1) Shift 押下時は横送り（従来）
    // 2) トラックパッド等で deltaX が優位な場合も、横として扱い preventDefault
    el.addEventListener('wheel', (e)=>{
      const d = wheelPixels(e);
      const horizontalIntent = Math.abs(d.x) > Math.abs(d.y) * 1.2;
      if (e.shiftKey || horizontalIntent) {
        el.scrollLeft += horizontalIntent ? d.x : d.y; // Shift時はYを横へ
        e.preventDefault();
      }
      // 縦意図時はスルー → ページに委譲
    }, {passive:false});
  })(gantt);

  /* ==== リサイズで再フィット ==== */
  let rAf=0;
  window.addEventListener('resize', ()=>{ if(rAf) cancelAnimationFrame(rAf); rAf = requestAnimationFrame(()=> autoFitCells()); }, {passive:true});
  // コンテナサイズ変化（サイドバー開閉など）にも追従
  if ('ResizeObserver' in window){
    const ro = new ResizeObserver(()=> autoFitCells());
    ro.observe(gantt);
  }

  // 起動
  load().catch(err=> console.error('[GW Gantt] load error:', err));
})();
