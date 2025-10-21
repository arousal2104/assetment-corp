<?php get_header(); ?>

<main class="contact">

  <section class="hero-lower core">
    <div class="containers">
      <h1 class="ttl-primary-lower">お問い合わせ</h1>
    </div>
  </section>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
        <li>お問い合わせ</li>
      </ul>
    </div>
  </section>

  <section class="form">
    <div class="containers-s narrow">
      <div class="form__note">
        <p>当社に関するお問い合わせや<br class="sp-only">採用に関するお問い合わせは、<br>下記フォームよりお問い合わせください。</p>
        <p><b>Assetment Neoに関するお問い合わせについては<br class="sp-only"><a href="https://www.assetment.net/" target="_blank">サービスサイト</a>より承っております。</b></p>
      </div>
      <form action="">
        <div class="form__table">
          <table>
            <colgroup>
              <col>
              <col>
            </colgroup>
            <tbody>
              <tr>
                <th class="flex aiC"><span class="item required">ご用件</span></th>
                <td>
                  <select type="select" name="" id="">
                    <option value="0" disabled selected hidden>選択してください</option>
                    <option value="1">アライアンスについて</option>
                    <option value="2">採用について</option>
                    <option value="3">個人情報について</option>
                    <option value="4">当WEBサイトについて</option>
                    <option value="5">その他</option>
                  </select>
                </td>
              </tr>
              <tr>
                <th class="flex aiC"><span class="item required">お名前</span></th>
                <td><input type="text" placeholder="例）山田　太郎"></td>
              </tr>
              <tr>
                <th class="flex aiC"><span class="item">会社名</span></th>
                <td><input type="text" placeholder="例）株式会社〇〇〇〇"></td>
              </tr>
              <tr>
                <th class="flex aiC"><span class="item">部門名</span></th>
                <td><input type="text" placeholder="例）〇〇〇部"></td>
              </tr>
              <tr>
                <th class="flex aiC"><span class="item required">電話番号</span></th>
                <td><input type="tel" placeholder="例）03-4455-7504"></td>
              </tr>
              <tr>
                <th class="flex aiC"><span class="item required">メールアドレス</span></th>
                <td><input type="email" placeholder="例）assetment@co.jp"></td>
              </tr>
              <tr>
                <th class="flex aiC"><span class="item required">お問い合わせ内容</span></th>
                <td><textarea name="" id="" placeholder="ご自由にご記入ください。"></textarea></td>
              </tr>
            </tbody>
          </table>
          <div class="agree">
            <div class="agree__txt">入力された個人情報に関する保護方針については、<br class="sp-only">以下の内容をご確認ください。</div>
            <div class="agree__box">
              <div>
                <h2>● 個人情報の取扱いについて</h2>
                <h3>1.個人情報の利用目的</h3>
                <p>お問い合わせ等で頂戴したお客様の情報は、次の利用目的の範囲で取り扱うものとします。</p>
                <ul>
                  <li>1.お客様からの資料請求、お問い合わせ、製品購入申し込み等に対する当社からの返信・送付</li>
                  <li>2.サービスと製品開発のための統計用データとしての利用</li>
                  <li>3.製品情報（新製品やバージョンアップ等）、キャンペーン情報、セミナー情報等のダイレクトメール（電子メールを含む）による案内<br>個人情報を同意なく上記以外の目的で利用しません。</li>
                </ul>
                <h3>2.個人情報の委託・提供</h3>
                <p>当社は、前記2の利用目的達成のために必要な範囲内で、当社が信頼に足ると判断した協力会社（情報処理の業務委託先等）に委託することが必要な場合を除き、本人の同意なく個人情報を第三者に委託しません。また、個人情報を第三者に提供しません。</p>
                <h3>3.個人情報の提供の任意性</h3>
                <p>個人情報の提供は任意です。ご提供いただけない場合は、ご本人様に対して、その個人情報の利用目的に係る業務をご提供できません。</p>
                <h3>4.照会・訂正・追加・削除・利用または提供の拒否等</h3>
                <p>個人情報について照会（個人情報の開示、利用目的の通知等）・訂正・追加・削除・利用または提供の拒否等を希望される場合はご連絡ください。</p>
                <h3>5.個人情報保護管理者の職名</h3>
                <p>個人情報保護管理者　経営企画部 情報システムグループ マネージャー</p>
                <h2>● 個人情報の取り扱いに関するお問い合わせ</h2>
                <h3>1.個人情報の利用目的</h3>
                <p>当社の個人情報の取り扱いに関するお問い合わせにつきましては、下記までお願いいたします。</p>
                <p>【個人情報保護方針についてのお問い合わせ】</p>
                <p>株式会社アセットメント　個人情報相談受付窓口</p>
                <address>〒170-6054 東京都豊島区東池袋3-1-1 サンシャイン60 54F<br>　TEL: 03-4455-7504</address>
              </div>
            </div>
            <div class="flex jcC aiC inherit">
              <figure class="agree__img"><img src="<?php echo assets_path() ?>img/contact/img-pp.png" alt="" loading="lazy" decoding="async" width="105" height="100"></figure>
              <div class="agree__txt">また、当社としての個人情報に関する取り扱いについては<br class="pc-only"><a href="<?php echo esc_url(home_url('/')); ?>privacy/">プライバシーポリシー</a>をご参照ください。</div>
            </div>
            <div class="agree__input"><label><input type="checkbox">個人情報に関する保護方針や取り扱いについて<br class="sp-only">同意する</label></div>
          </div>
          <button type="submit" class="more">送信する</button>
        </div>
      </form>
      <!-- <div class="pp flex gap15 jcC aiC">
        <figure class="pp__img"><img src="<?php echo assets_path() ?>img/common/img-pp.png" alt="" loading="lazy" decoding="async" width="70" height="72"></figure>
        <div class="pp__txt">本フォームから送信できない場合は、<br class="sp-only">下記のメールアドレスにお問い合わせください。<br>Email／recruit@assetsment.net</div>
      </div> -->
    </div>
  </section>

</main>

<?php get_footer(); ?>