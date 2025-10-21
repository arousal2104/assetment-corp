<?php get_header(); ?>

<main class="top">

  <section class="hero">
    <div class="containers">
      <div class="ttl-primary">LEADING COMPANY<small>of Asset Management</small></div>
      <h1 class="hero__sub">資産管理のプロフェッショナル集団</h1>
      <?php
      $paged = get_query_var('paged') ? get_query_var('paged') : 1;
      $args = array(
        'post_type' => 'news',
        'posts_per_page' => 1,
        'paged' => $paged,
        'order' => 'desc'
      );
      $the_query = new WP_Query($args);
      if ($the_query->have_posts()) :
      ?>
        <div>
          <?php
          while ($the_query->have_posts()) : $the_query->the_post();
            $news_url = get_field('url');
          ?>
            <?php if (!empty($news_url)) : ?>
              <a href="<?php esc_url(the_field('url')); ?>" target="_blank" class="hero__news">
              <?php else : ?>
                <span class="hero__news none">
                <?php endif; ?>
                <dl>
                  <dd class="flex fS aiC">
                    <span>お知らせ</span>
                    <time><?php echo get_the_date('Y.m.d'); ?></time>
                  </dd>
                  <dt><?php the_title(); ?></dt>
                </dl>
                <?php if (!empty($news_url)) : ?>
              </a>
            <?php else : ?>
              </span>
            <?php endif; ?>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="about">
    <div class="containers flex">
      <div class="about__ttl" data-aos="fade-up">
        <h2 class="ttl-top">ABOUT<small>アセットメントとは</small></h2>
        <div class="lead taL">アセットメントは、日々資産管理のことばかり考えているマニアック集団です。システムの提供だけでなく、システムを活用するための業務支援も行うことで、お客様の問題解決を多方面からサポートします。</div>
      </div>
      <div class="about__box" data-aos="fade-up">
        <a href="<?php echo esc_url(home_url('/')); ?>company/" class="about__box--link"><b>当社について</b>資産管理のプロフェッショナル集団</a>
        <a href="<?php echo esc_url(home_url('/')); ?>mission/" class="about__box--link v2"><b>ミッション</b>モノが紛失しない会社へ</a>
      </div>
    </div>
  </section>

  <section class="service">
    <div class="containers">
      <div class="flex aiE item" data-aos="fade-up">
        <div class="item__box">
          <h2 class="ttl-top">SERVICE<small>サービス</small></h2>
          <figure class="item__img sp-only"><img src="<?php echo assets_path() ?>img/top/img-service.webp" alt="管理業務の効率化をサポート" loading="lazy" decoding="async" width="617" height="422"></figure>
          <div class="lead taL">さまざまな業務に対応した専門的な機能が集まった「クラウド型社内資産管理システム」を開発・提供しています。<br>バーコードやQRコード、RFIDを活用した物品管理で、社内資産における管理業務の効率化をサポートいたします。</div>
          <ul class="item__box--list">
            <li>社内のあらゆる資産台帳を一元管理！</li>
            <li>ラベルを活用した棚卸を実現！</li>
            <li>資産管理に必要な機能が豊富！</li>
          </ul>
        </div>
        <figure class="item__img pc-only"><img src="<?php echo assets_path() ?>img/top/img-service.webp" alt="管理業務の効率化をサポート" loading="lazy" decoding="async" width="617" height="422"></figure>
      </div>
      <div class="card" data-aos="fade-up">
        <h3 class="card__ttl"><span>各部門のニーズと業務に合わせた<br class="sp-only">ラインナップ</span></h3>
        <div class="flex gap40">
          <a href="https://www.assetment.net/is/" target="_blank" class="card__box">
            <div class="card__box--sub">情報システム部門に</div>
            <h4 class="card__box--ttl">Assetment Neo<br>for 情シス</h4>
            <div class="card__box--lead">セキュリティ対策につながる<br>物品管理と棚卸を実現</div>
            <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/top/img-card01.svg" alt="" loading="lazy" decoding="async" width="150" height="76"></figure>
            <div class="card__box--link"><span>詳しく見る</span></div>
          </a>
          <a href="https://www.assetment.net/ac/" target="_blank" class="card__box">
            <div class="card__box--sub">経理部門に</div>
            <h4 class="card__box--ttl">Assetment Neo<br>for 経理</h4>
            <div class="card__box--lead">正確で効率的な<br>固定資産の棚卸を実現</div>
            <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/top/img-card02.svg" alt="" loading="lazy" decoding="async" width="150" height="76"></figure>
            <div class="card__box--link"><span>詳しく見る</span></div>
          </a>
          <a href="https://www.assetment.net/lending/" target="_blank" class="card__box">
            <div class="card__box--sub">貸出管理部門に</div>
            <h4 class="card__box--ttl">Assetment Neo<br>for 貸出</h4>
            <div class="card__box--lead">社内・社外問わず、<br>場所が移動する資産の管理に</div>
            <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/top/img-card03.svg" alt="" loading="lazy" decoding="async" width="150" height="76"></figure>
            <div class="card__box--link"><span>詳しく見る</span></div>
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="achievements">
    <div class="containers">
      <h2 class="ttl-top taC" data-aos="fade-up">ACHIEVEMENT<small>実績・事例</small></h2>
      <div class="lead" data-aos="fade-up">実績 <b>700</b><span> 社超</span> ! 現在 <b>80</b><span> 万人</span>のお客様に<br class="sp-only">ご利用いただいています。</div>
      <div class="achievements__list" data-aos="fade-up">
        <ul class="flex">
          <li>味の素AGF</li>
          <li>石屋製菓</li>
          <li>AGC</li>
          <li>エプソン販売</li>
          <li>オムロンヘルスケア</li>
          <li>神奈川県庁</li>
          <li>キッコーマンビジネスサービス</li>
          <li>京セラ</li>
          <li>銀座コージーコーナー</li>
          <li>サイバーエージェント</li>
          <li>サイバートラスト</li>
          <li>島村楽器</li>
          <li>白百合女子大学</li>
          <li>住友重機械工業</li>
          <li>セコムトラストシステムズ</li>
          <li>ダイエー</li>
          <li>大正製薬</li>
          <li>大日本印刷</li>
          <li>タニタヘルスリンク</li>
          <li>千葉西総合病院</li>
          <li>東急百貨店</li>
          <li>トヨタシステムズ</li>
          <li>トライグループ</li>
          <li>ニコン</li>
          <li>日鉄ソリューションズ</li>
          <li>日本気象協会</li>
          <li>日本自動車連盟（JAF）</li>
          <li>日本たばこ産業</li>
          <li>日本電子計算</li>
          <li>バッファロー</li>
          <li>パナソニックホールディングス</li>
          <li>富士通クラウドテクノロジーズ</li>
          <li>フジテレビジョン</li>
          <li>ブックオフコーポレーション</li>
          <li>PayPay銀行</li>
          <li>ボストンコンサルティンググループ</li>
          <li>三井住友信託銀行</li>
          <li>三菱電機</li>
          <li>武蔵野美術大学</li>
          <li>メガネトップ</li>
          <li>ヤマト運輸</li>
          <li>ヤンマーホールディングス</li>
          <li>リコー</li>
          <li>レノボ・エンタープライズ・ソリューションズ</li>
        </ul>
        <div class="achievements__list--note">※取引先企業様名称の他所への引用はご遠慮ください</div>
      </div>
      <a href="https://www.assetment.net/casestudy/" target="_blank" class="more bgW">実績・事例の一覧を見る</a>
    </div>
  </section>
  <?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
    'post_type' => 'blog',
    'posts_per_page' => 3,
    'paged' => $paged,
    'order' => 'DESC',
    'orderby' => 'post_date',
  );
  $the_query = new WP_Query($args);
  if ($the_query->have_posts()) :
  ?>
    <section class="sec-blog">
      <div class="containers">
        <h2 class="ttl-top" data-aos="fade-up">BLOG<small>社内ブログ</small></h2>
        <div class="lead taL" data-aos="fade-up">アセットメントの社内ブログです。<br>アセットメントという会社について少しでも知っていただきたく、企業活動や社内のことについて書いています。<br>是非ご覧ください。</div>
        <ul class="flex gap40 pic" data-aos="fade-up">
          <?php
          while ($the_query->have_posts()) : $the_query->the_post();
          ?>
            <li class="pic__box">
              <figure class="pic__box--img"><?php the_post_thumbnail(); ?></figure>
              <div class="pic__box--txt"><?php the_title(); ?></div>
            </li>
          <?php endwhile; ?>
        </ul>
        <a href="<?php echo esc_url(home_url('/')); ?>blog/" class="more">一覧を見る</a>
      </div>
    </section>
  <?php endif; ?>
</main>

<?php get_footer(); ?>