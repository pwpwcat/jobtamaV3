<div class="form__contents">
    <ul>
        <li>
            <label>お名前<span class="icon">*</span></label>
            [mwform_text name="name" class="name" size="60" placeholder="お名前"]
        </li>
        <li>
            <label>ふりがな<span class="icon">*</span></label>
            [mwform_text name="name_kana" class="name_kana" size="60" placeholder="お名前（フリガナ）"]
        </li>
        <li>
            <label>メールアドレス<span class="icon">*</span></label>
            [mwform_email name="mail" class="mail" size="60" placeholder="メールアドレス"]
        </li>
        <li>
            <label>お電話番号<span class="icon">*</span></label>
            [mwform_tel name="tel" class="tel"]
        </li>
        <li class="ch">
            <label>ご利用希望者はご本人様ですか？<span class="icon">*</span></label>
            [mwform_radio name="check" class="check" children="ご本人,ご親族,その他" value="ご本人"]
        </li>
        <li class="ch">
            <label>障がい者手帳の有無<span class="icon">*</span></label>
            [mwform_radio name="check2" class="check2" children="あり,なし" value="あり"]
        </li>
        <li>
            <label>メッセージ（最大1000字）<span class="icon">*</span></label>
            [mwform_textarea name="message" class="message" maxlength="1000" cols="40" rows="10"]
        </li>
        <li class="policy">
            <a href="/policy/">プライバシーポリシーを読む</a>
            [mwform_checkbox name="agree_privacy" class="agree" children="プライバシーポリシーを確認の上同意します。" separator=","]
        </li>
    </ul>
</div>
<div class="form__sub">
    [mwform_bconfirm value="confirm" class="confirm button"]確認画面へ[/mwform_bconfirm]
    [mwform_bback class="back button" value="back"]戻る[/mwform_bback]
    [mwform_bsubmit name="send" value="send" class="send button"]送信する[/mwform_bsubmit]
</div>