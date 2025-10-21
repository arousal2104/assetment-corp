<?php get_header(); ?>

<main class="mission">

  <section class="hero-lower core">
    <div class="containers">
      <div class="hero-lower__sub">ミッション</div>
      <h1 class="ttl-primary-lower tiny">お客様に<b>社内資産が紛失しない会社</b>に<br class="sp-only">なってほしいと<br class="pc-only">本気で考えています。</h1>
    </div>
  </section>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
        <li>ミッション</li>
      </ul>
    </div>
  </section>

  <section class="intro">
    <div class="containers-s narrow">
      <div class="intro__box" data-aos="fade-up">
        <p>パソコンの入ったバックを電車の吊り棚に忘れた場合、多くの会社では上司への報告・顛末書の提出など、その個人にペナルティ的な対応が課せられます。<br>しかし、棚卸で見つからなかった資産が出た場合、ペナルティを課す会社はあまりありません。<br>どちらの行為も会社の大事な資産を、管理不備で紛失させたことは変わらないのに、棚卸のときに発覚した紛失は、何故か許容されているのが現実です。<br>これは電車の吊り棚に忘れた事象は個人が特定できるのに対して、棚卸時に発覚した紛失は、誰の責任で紛失したか不明確なのでペナルティがないのでしょう。</p>
        <p><b>でも、本当に誰の責任所在がわからない・・・としていいのでしょうか？</b></p>
        <p>そもそも内部統制的な考え方からすれば、個人が特定出来なくても、利用部門内で起きたずさんな管理は、その組織の部門長が管理責任を取るべきです。<br>部門長にペナルティが課されるべきではないでしょうか。<br>もし罰せされた部門長はきっと部下に対し、今後は管理指示を強く命じると思います。</p>
        <p>当社ではこの考え方に基づき、責任所在を明確にするための「棚卸完了申請」、管理実態を数値化してみせるために「部門別棚卸結果一覧表」などの機能を実装しました。</p>
        <p>前回紛失した資産があって管理責任を問われた経緯があったとしたら、再度棚卸時に紛失資産が出てきたとき、「もっとちゃんと探せ」「誰が使っていた物なんだ」と部門長は騒ぎ出しすかもしれません。<br>騒ぎ出したら"これこそが統制管理"！<br>これにより社内資産管理が浸透し、ちゃんと管理しなければならない会社文化となり、結果的に紛失資産がなくる会社に変わってくるはずです。</p>
        <p>当社は、お客様の社内資産が”紛失しない会社”になってほしいと本気で考えています。</p>
      </div>
      <div class="flex gap40 card" data-aos="fade-up">
        <a href="<?php echo esc_url(home_url('/')); ?>company/" class="card__box">
          <h3 class="card__box--ttl">当社について</h3>
          <div class="card__box--txt">アセットメントとは、どのような会社なのかということをご紹介しています。</div>
          <div class="more">詳しく見る</div>
        </a>
        <a href="<?php echo esc_url(home_url('/')); ?>profile/" class="card__box">
          <h3 class="card__box--ttl">会社情報</h3>
          <div class="card__box--txt">アセットメントの会社概要や沿革をご紹介しています。</div>
          <div class="more">詳しく見る</div>
        </a>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>