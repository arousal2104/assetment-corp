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

  <section class="intro">
    <div class="containers-s narrow">
      <h2 class="ttl-tertiary" data-aos="fade-up">お問い合わせ内容を下のボタンから<br class="sp-only">お選びください。</h2>
      <div class="flex gap40 card" data-aos="fade-up">
        <a href="https://www.assetment.net/contact/" target="_blank" class="card__box">
          <h3 class="card__box--ttl"><img src="<?php echo assets_path() ?>img/contact/img-assetment.svg" alt="AssetmentNeo" loading="lazy" decoding="async" width="183" height="25">に<br>関するお問い合わせ</h3>
          <div class="more">お問い合わせをする</div>
          <div class="note">※サービスサイトにリンクします</div>
        </a>
        <a href="<?php echo esc_url(home_url('/')); ?>contact/other/" class="card__box">
          <h3 class="card__box--ttl">アライアンスや採用、その他<br>お問い合わせ</h3>
          <div class="more">お問い合わせをする</div>
        </a>
      </div>
      <div class="brand" data-aos="fade-up">
        <h3 class="ttl-tertiary">Assetment Neoをご利用中のお客様</h3>
        <div class="brand__txt">現在Assetment Neoをご利用中のお客様は、<br class="sp-only">サポートサイトをご活用ください。<br>サポートサイトのログイン情報は、保守窓口として登録された責任者様、担当者様に通知しています。</div>
        <a href="https://support.assetmentneo.net/support/login" target="_blank" class="more bgW">サポートサイトはこちら</a>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>