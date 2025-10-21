<?php get_header(); ?>

<main class="sitemap">

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
        <li>サイトマップ</li>
      </ul>
    </div>
  </section>

  <section class="sitemap__box">
    <div class="containers">
      <h1 class="ttl-primary-lower" data-aos="fade-up">サイトマップ</h1>
      <div class="group" data-aos="fade-up">
        <nav class="group__nav">
          <div class="group__nav--list">
            <nav><h3><a href="<?php echo esc_url(home_url('/')); ?>">トップページ</a></h3></nav>
            <nav><h3><a href="<?php echo esc_url(home_url('/')); ?>company/">当社について</a></h3></nav>
            <nav><h3><a href="<?php echo esc_url(home_url('/')); ?>mission/">ミッション</a></h3></nav>
            <nav><h3><a href="<?php echo esc_url(home_url('/')); ?>profile/">会社情報</a></h3></nav>
            <nav><h3><a href="<?php echo esc_url(home_url('/')); ?>recruit/">採用情報</a></h3></nav>
            <nav><h3><a href="<?php echo esc_url(home_url('/')); ?>blog/">社内ブログ</a></h3></nav>
            <nav><h3><a href="<?php echo esc_url(home_url('/')); ?>privacy/">プライバシーポリシー</a></h3></nav>
            <nav><h3><a href="<?php echo esc_url(home_url('/')); ?>security/">情報セキュリティ基本方針</a></h3></nav>
            <nav><h3><a href="<?php echo esc_url(home_url('/')); ?>csr/">CSR方針</a></h3></nav>
            <nav><h3><a href="https://www.assetment.net/content/" target="_blank">コンテンツの引用・転載について</a></h3></nav>
            <nav><h3><a href="<?php echo esc_url(home_url('/')); ?>contact/">お問い合わせ</a></h3></nav>
          </div>
        </nav>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>