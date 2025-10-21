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
        <p>当社に関するお問い合わせや採用に関するお問い合わせは、<br>下記フォームよりお問い合わせください。</p>
        <p><b>Assetment Neoに関するお問い合わせについては<a href="https://www.assetment.net/" target="_blank">サービスサイト</a>より承っております。</b></p>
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
                <td>ご用件1</td>
              </tr>
              <tr>
                <th class="flex aiC"><span class="item required">お名前</span></th>
                <td>山田　太郎</td>
              </tr>
              <tr>
                <th class="flex aiC"><span class="item">会社名</span></th>
                <td>株式会社〇〇〇〇</td>
              </tr>
              <tr>
                <th class="flex aiC"><span class="item">部門名</span></th>
                <td>〇〇〇部門</td>
              </tr>
              <tr>
                <th class="flex aiC"><span class="item required">電話番号</span></th>
                <td>03-4455-7504</td>
              </tr>
              <tr>
                <th class="flex aiC"><span class="item required">メールアドレス</span></th>
                <td>assetment@co.jp</td>
              </tr>
              <tr>
                <th class="flex aiC"><span class="item required">お問い合わせ内容</span></th>
                <td>お問い合わせ内容が入ります。お問い合わせ内容が入ります。お問い合わせ内容が入ります。お問い合わせ内容が入ります。お問い合わせ内容が入ります。お問い合わせ内容が入ります。お問い合わせ内容が入ります。お問い合わせ内容が入ります。</td>
              </tr>
            </tbody>
          </table>
          <button type="submit" class="more">送信する</button>
        </div>
      </form>
      <div class="pp flex gap15 jcC aiC">
        <figure class="pp__img"><img src="<?php echo assets_path() ?>img/common/img-pp.webp" alt="" loading="lazy" decoding="async" width="70" height="72"></figure>
        <!-- <div class="pp__txt">本フォームから送信できない場合は、<br class="sp-only">下記のメールアドレスにお問い合わせください。<br>Email／recruit@assetsment.net</div> -->
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>