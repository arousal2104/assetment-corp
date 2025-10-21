<?php get_header(); ?>

<main class="recruit">

  <section class="hero-lower core">
    <div class="containers">
      <h1 class="ttl-primary-lower">採用情報</h1>
    </div>
  </section>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
        <li>採用情報</li>
      </ul>
    </div>
  </section>

  <section class="intro">
    <div class="containers-s">
      <h2 class="ttl-primary-lower tiny" data-aos="fade-up">資産管理クラウドの<br class="sp-only">リーディングカンパニーで働きませんか？</h2>
      <div class="intro__box" data-aos="fade-up">
        <p>アセットメントの採用情報ページをご覧いただきありがとうございます。<br>当社は、 「Assetment Neo（アセットメントネオ）」という法人向けの社内資産管理システムをクラウドで提供している会社です。</p>
        <p>社内資産管理という業務は一般にはあまり知られていませんが、すべての企業に発生する業務です。<br>言い換えれば、社内資産管理のニーズがなくなることはないということ。<br>さらに最近では内部統制の必要性やセキュリティ脅威の増加に伴い、社内資産管理は年々重要度が高まっています。</p>
        <p>当社はまだ小さなベンチャー企業ですが、大手企業のお客様を中心に700社以上の導入実績を持つリーディングカンパニーです。</p>
        <p>このような将来性のある市場で、やりがいを持って仕事に取り組んでくれる仲間を私たちは常に求めています。</p>
        <p>ただし募集概要や募集時期は部門によって異なり、求人掲載先の媒体も時期によってさまざまです。<br>本サイトでは応募を受け付けていないため、もし当社に興味をお持ちいただけましたら、どの媒体で募集を行っているかなどを別途お問い合わせください。</p>
      </div>
      <div class="flex gap40 card" data-aos="fade-up">
        <a href="<?php echo esc_url(home_url('/')); ?>company/" class="card__box">
          <div class="card__box--sub">当社について</div>
          <h3 class="card__box--ttl">資産管理の<br>プロフェッショナル集団</h3>
          <div class="more">詳しく見る</div>
        </a>
        <a href="<?php echo esc_url(home_url('/')); ?>mission/" class="card__box">
          <div class="card__box--sub">ミッション</div>
          <h3 class="card__box--ttl">モノが紛失しない会社へ</h3>
          <div class="more">詳しく見る</div>
        </a>
      </div>
    </div>
  </section>
  <?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
    'post_type' => 'company_atmosphere',
    'posts_per_page' => 3,
    'paged' => $paged,
    'order' => 'desc'
  );
  $the_query = new WP_Query($args);
  if ($the_query->have_posts()) :
  ?>
    <section class="atmosphere">
      <div class="containers">
        <div class="flex fS ttl-row" data-aos="fade-up">
          <h2 class="ttl-primary-lower">会社の雰囲気</h2>
          <div class="lead">会社は年齢もさまざまで、圧のある上下関係や社員同士でのギスギスした感じは全くなく、<br>比較的落ち着いた雰囲気で、真面目な会社です。<br>（<a href="<?php echo esc_url(home_url('/')); ?>blog/">社内ブログ</a>で社内情報も掲載しているのでご覧ください。）</div>
        </div>
        <ul class="flex gap40 pic" data-aos="fade-up">
          <?php
          while ($the_query->have_posts()) : $the_query->the_post();
          ?>
            <li class="pic__box">
              <figure class="pic__box--img"><?php the_post_thumbnail(); ?></figure>
            </li>
          <?php endwhile; ?>

        </ul>
      </div>
    </section>
  <?php endif; ?>
  <?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
    'post_type' => 'office_environment',
    'posts_per_page' => 6,
    'paged' => $paged,
    'order' => 'desc'
  );
  $the_query = new WP_Query($args);
  if ($the_query->have_posts()) :
  ?>
    <section class="office">
      <div class="containers">
        <div class="flex fS aiC ttl-row" data-aos="fade-up">
          <h2 class="ttl-primary-lower">オフィス環境</h2>
          <div class="lead">働くオフィス環境をご紹介します。</div>
        </div>
        <ul class="flex gap40 pic" data-aos="fade-up">
          <?php
          while ($the_query->have_posts()) : $the_query->the_post();
          ?>
            <li class="pic__box">
              <figure class="pic__box--img"><?php the_post_thumbnail(); ?></figure>
              <div class="pic__box--txt"><?php the_content(); ?></div>
            </li>
          <?php endwhile; ?>

        </ul>
      </div>
    </section>
  <?php endif; ?>
  <?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
    'posts_per_page'   => 6,
    'post_type'    => 'blog',
    'post_status' => 'publish',
    'paged' => $paged,
    'meta_key' => 'know_more_view',
    'meta_value' => '1',
  );
  $the_query = new WP_Query($args);
  if ($the_query->have_posts()) :
  ?>
    <section class="know">
      <div class="containers">
        <h2 class="ttl-primary-lower" data-aos="fade-up">アセットメントをもっと知る</h2>
        <div class="lead" data-aos="fade-up">アセットメントという会社について少しでも知っていただきたく、社内ブログからいくつかご紹介します。</div>
        <div class="flex gap40 pic" data-aos="fade-up">
          <?php
          while ($the_query->have_posts()) : $the_query->the_post();
          ?>
            <a href="<?php the_permalink(); ?>" class="pic__box">
              <h3 class="pic__box--ttl"><?php echo get_field('know_more_title'); ?></h3>
              <figure class="pic__box--img"><?php the_post_thumbnail(); ?></figure>
              <div class="pic__box--txt"><?php echo get_field('know_more_lead'); ?></div>
            </a>
          <?php
          endwhile;
          ?>
        </div>
        <a href="<?php echo esc_url(home_url('/')); ?>blog/" class="more">社内ブログをもっと見る</a>
      </div>
    </section>
  <?php endif; ?>
</main>

<?php get_footer(); ?>