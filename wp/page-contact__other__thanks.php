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

  <section class="thanks">
    <div class="containers-s narrow">
      <h1 class="ttl-primary-lower">お問い合わせの受付が完了しました。</h1>
      <div class="thanks__txt">
        <p>お問い合わせいただきまして誠にありがとうございます。<br>ご入力いただいたメールアドレス宛に自動返信メールを送信しておりますので、内容をご確認ください。</p>
        <p>のちほど担当者より改めてご連絡させていただきます。</p>
        <p>当社より何も連絡がない場合は、大変恐れ入りますが再度フォームよりお問い合わせいただくか、<br>下記のメールアドレスにお問い合わせください。</p>
        <p><small>Email／<a href="mailto:contactus@assetmentneo.info">contactus@assetmentneo.info</a></small></p>
      </div>
      <a href="<?php echo esc_url(home_url('/')); ?>" class="more red">トップページに戻る</a>
    </div>
  </section>

</main>

<?php get_footer(); ?>