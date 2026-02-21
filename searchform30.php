<form role="search" method="get" class="search-form-30" action="<?php echo esc_url(home_url('/')); ?>">
    <input type="text" placeholder="Search" name="s">
    <button type="submit" aria-label="Search"></button>
</form>

<style>
    .search-form-30 {
        display: flex;
        align-items: center;
        border: 2px solid #2589d0;
        border-radius: 4px;
        overflow: hidden;
        /* はみ出し防止 */
        max-width: 200px;
        transition: background-color 0.15s ease;
        /* 背景色のアニメ */
    }

    /* 入力欄 */
    .search-form-30 input {
        flex: 1;
        /* 残り幅いっぱい */
        height: 40px;
        padding: 0 12px;
        border: none;
        font-size: 14px;
        outline: none;
        box-sizing: border-box;
        background: #fff;
        transition: background-color 0.15s ease;
    }

    .search-form-30 input::placeholder {
        color: #777;
    }

    /* 検索ボタン */
    .search-form-30 button {
        width: 45px;
        height: 40px;
        border: none;
        background-color: #2589d0;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.15s ease;
    }

    /* ボタンのアイコン */
    .search-form-30 button::after {
        content: '';
        width: 20px;
        height: 20px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' stroke='white' stroke-width='2' fill='none' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cline x1='16.65' y1='16.65' x2='21' y2='21'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-size: contain;
    }

    /* ===== ホバー時のピンク効果 ===== */

    /* 入力欄にカーソルを置いた時 */
    .search-form-30 input:hover {
        background-color: #eaf5ff;
        /* 薄い水色 */
    }

    /* 入力欄がフォーカスされた時（クリックして文字入力中） */
    .search-form-30 input:focus {
        background-color: #f0f8ff;
        /* さらに明るい水色 */
    }

    /* ボタンにホバーした時（ボタンだけ色変更） */
    .search-form-30 button:hover {
        background-color: #5aaaff;
        /* 濃いめの青 */
    }
</style>