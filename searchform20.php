<form role="search" method="get" class="search-form-20" action="<?php echo esc_url(home_url('/')); ?>">
  <input type="text" placeholder="Search..." name="s" class="search-input" />
  <select name="post_type" class="search-type-select">
    <option value="any">All</option>
    <option value="post-genshin">Genshin Impact</option>
    <option value="genshin_updated">Genshin Update</option>
    <option value="post-tekken">Tekken 7</option>
  </select>
  <button type="submit" class="search-submit-btn" aria-label="Search"></button>
</form>


<style>
  /* ===== Base: wrapper ===== */
  .search-form-20 {
    display: flex;
    align-items: center;
    border: 2px solid #2589d0;
    border-radius: 8px;
    max-width: 100%;
    overflow: hidden;
    /* 角丸からのハミ出し防止 */
    box-sizing: border-box;
    background: #ffffff;
    /* 背景の基準色 */
  }

  /* ===== Common for children ===== */
  .search-form-20 input,
  .search-form-20 select,
  .search-form-20 button {
    height: 38px;
    font-size: 14px;
    line-height: 1.2;
    box-sizing: border-box;
    border: none;
    /* 外枠は親が持つ */
    transition: background-color .15s ease, box-shadow .15s ease, filter .15s ease, transform .05s ease;
  }

  /* ===== Input ===== */
  .search-form-20 .search-input {
    flex: 1 1 auto;
    min-width: 120px;
    padding: 0 12px;
    background: #fff;
    color: #333;
    outline: none;
  }

  .search-form-20 .search-input::placeholder {
    color: #777;
  }

  /* ホバー/フォーカス時に淡い青 */
  .search-form-20 .search-input:hover {
    background: #eaf5ff;
  }

  .search-form-20 .search-input:focus {
    background: #f0f8ff;
    /* さらに明るい青 */
    box-shadow: inset 0 0 0 2px rgba(37, 137, 208, .25);
  }

  /* ===== Select ===== */
  .search-form-20 .search-type-select {
    flex: 0 0 auto;
    padding: 0 10px;
    background: #fff;
    color: #333;
    -webkit-appearance: none;
    appearance: none;
  }

  /* セレクトも青のホバー/フォーカス */
  .search-form-20 .search-type-select:hover {
    background: #eaf5ff;
  }

  .search-form-20 .search-type-select:focus {
    background: #f0f8ff;
    box-shadow: inset 0 0 0 2px rgba(37, 137, 208, .25);
  }

  /* ===== Button (search icon) ===== */
  .search-form-20 .search-submit-btn {
    width: 38px;
    background-color: #2589d0;
    /* 通常はブランド色 */
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .search-form-20 .search-submit-btn::after {
    content: '';
    width: 20px;
    height: 20px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' stroke='white' stroke-width='2' fill='none' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cline x1='16.65' y1='16.65' x2='21' y2='21'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-size: 20px 20px;
  }

  /* ボタンはホバーで濃い青系に切替、押下で軽く沈む */
  .search-form-20 .search-submit-btn:hover {
    background-color: #5aaaff;
  }

  .search-form-20 .search-submit-btn:active {
    transform: translateY(1px);
    filter: brightness(.98);
  }

  /* ===== 全体ホバー効果（任意・薄く） ===== */
  .search-form-20:hover {
    box-shadow: 0 0 0 2px rgba(37, 137, 208, .08) inset;
  }

  /* ===== モバイル微調整 ===== */
  @media (max-width: 480px) {
    .search-form-20 .search-type-select {
      min-width: 44vw;
    }
  }
</style>