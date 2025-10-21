<?php get_header(); ?>

<main class="profile">

  <section class="hero-lower core">
    <div class="containers">
      <h1 class="ttl-primary-lower">会社情報</h1>
    </div>
  </section>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
        <li>会社情報</li>
      </ul>
    </div>
  </section>

  <section>
    <div class="containers-s narrow">
      <div class="company" data-aos="fade-up">
        <h2 class="company__ttl">会社概要</h2>
        <dl class="flex fS inherit company__desc">
          <dt>会社名</dt>
          <dd>株式会社アセットメント（Assetment CORP.）</dd>
          <dt>所在地</dt>
          <dd class="flex map">
            <div class="map__txt">〒170-6054<br>東京都豊島区東池袋3-1-1<br>サンシャイン60 54F<br>TEL: 03-4455-7504（代表）</div>
            <div class="map__box">
              <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3964.5863474652683!2d139.7177776759395!3d35.72869079943316!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60188d6861258a09%3A0xe52e7d637720467!2z5qCq5byP5Lya56S-44Ki44K744OD44OI44Oh44Oz44OI!5e0!3m2!1sja!2sjp!4v1746679547016!5m2!1sja!2sjp" width="100%" height="260" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              <div class="map__box--txt"><a href="https://www.google.com/maps/place/%E6%A0%AA%E5%BC%8F%E4%BC%9A%E7%A4%BE%E3%82%A2%E3%82%BB%E3%83%83%E3%83%88%E3%83%A1%E3%83%B3%E3%83%88/@35.7289058,139.7180168,17.04z/data=!4m6!3m5!1s0x60188d6861258a09:0xe52e7d637720467!8m2!3d35.7293992!4d139.7181562!16s%2Fg%2F11b7q8h061?entry=ttu&g_ep=EgoyMDI1MDUwNS4wIKXMDSoASAFQAw%3D%3D" target="_blank">大きな地図で見る</a></div>
            </div>
          </dd>
          <dt>設立</dt>
          <dd>2013年8月27日</dd>
          <dt>代表取締役</dt>
          <dd>古畑 剛</dd>
          <dt>資本金</dt>
          <dd>2,000万円</dd>
          <dt>取引銀行</dt>
          <dd>りそな銀行　池袋支店</dd>
          <dt>取得認証</dt>
          <dd class="flex aiC pp">
            <div class="pp__txt">プライバシーマーク認定<br>ISO/IEC 27001 情報セキュリティマネジメントシステム<br>ISO/IEC 27017 クラウドサービスセキュリティ管理策</div>
            <figure class="pp__img"><img src="<?php echo assets_path() ?>img/profile/img-pp.webp" alt="プライバシーマーク認定" loading="lazy" decoding="async" width="188" height="45"></figure>
          </dd>
          <dt>事業内容</dt>
          <dd>クラウドサービスの開発、販売促進、サポート<br>クラウドサービス導入時の支援業務<br>クラウドサービスに関連するバーコードリーダーやRFIDなどの物品販売<br><a href="https://www.assetment.net/" target="_blank">サービスサイトはこちら</a></dd>
        </dl>
      </div>
      <div class="history" data-aos="fade-up">
        <h2 class="history__ttl">沿革</h2>
        <dl class="flex fS inherit history__desc">
          <dt>2013年10月</dt>
          <dd>株式会社アセットメント創業、<a href="https://www.assetment.net/" target="_blank">Assetment Neo</a>リリース</dd>
          <dt>2014年7月</dt>
          <dd>資本金2,000万円に増資</dd>
          <dt>2015年10月</dt>
          <dd>Assetment Neo V2リリース</dd>
          <dt>2016年6月</dt>
          <dd>プライバシーマーク取得</dd>
          <dt>2017年3月</dt>
          <dd>ISO27001取得、登録範囲は株式会社アセットメント</dd>
          <dt>2019年8月</dt>
          <dd>オフィス移転（サンシャイン60）</dd>
          <dt>2023年4月</dt>
          <dd>ISO27017取得、登録範囲はAssetment Neo</dd>
        </dl>
      </div>
    </div>
  </section>

  <section class="message">
    <div class="containers-s">
      <h2 class="message__ttl" data-aos="fade-up">代表挨拶</h2>
      <div class="message__txt" data-aos="fade-up">
        <p>昨今、社内資産の管理は、セキュリティ要件や内部統制から必須業務となりつつあります。<br>アセットメントは、2013年10月より会社を立ち上げ、社内資産管理というテーマだけで実績を重ねてまいりました。<br>その中で、多くのお客様において社内資産の管理が行われておらず、不正利用や無駄遣いの実態を把握できない問題点を聞きました。</p>
        <p>たとえば、利用していないスマホの基本使用料を延々と支払い続けていたり、A部門では棚が余っているのにB部門で新規購入を承認してしまっていたり、会社のちょっと古くなったPCを自宅用として持ち帰ってしまったりと、問題点が可視化できていない実態を目の当たりにしてきました。</p>
        <p>どのお客様も、社内資産の管理の必要性は漠然と感じておりますが、問題が隠れているため、重い腰を上げないのが現状のように見受けられます。</p>
        <p>そこで社内資産管理の専門性を追求し、お客様の「重い腰を軽くする」ご提案を行い、迅速かつキメ細やかな社内資産管理が運用されることを目的としたサービスを提供させていただきたく存じます。</p>
        <p>代表取締役 古畑 剛</p>
      </div>
      <div class="intro" data-aos="fade-up">
        <div class="flex gap40 card">
          <a href="<?php echo esc_url(home_url('/')); ?>mission/" class="card__box">
            <h3 class="card__box--ttl">ミッション</h3>
            <div class="card__box--txt">アセットメントが目指していることをご紹介しています。</div>
            <div class="more">詳しく見る</div>
          </a>
          <a href="<?php echo esc_url(home_url('/')); ?>company/" class="card__box">
            <h3 class="card__box--ttl">当社について</h3>
            <div class="card__box--txt">アセットメントとは、どのような会社なのかということをご紹介しています。</div>
            <div class="more">詳しく見る</div>
          </a>
        </div>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>