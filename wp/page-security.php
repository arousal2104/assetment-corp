<?php get_header(); ?>

<main class="security">

  <section class="hero-lower core">
    <div class="containers">
      <h1 class="ttl-primary-lower">情報セキュリティ基本方針</h1>
    </div>
  </section>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
        <li>情報セキュリティ基本方針</li>
      </ul>
    </div>
  </section>

  <section class="security__box">
    <div class="containers-s">

      <div class="group">
        <div class="group__box taR">制定日　2017年1月15日<br>最終改定日　2024年10月2日<br><br>株式会社アセットメント<br>代表取締役　古畑 剛</div>
        <h2 class="group__ttl">情報セキュリティ基本方針について</h2>
        <div class="group__box">
          <p>株式会社アセットメント（以下「当社」）にとって、情報資産（情報および情報システム等）は、Assetment事業およびそれに付帯する当社のビジネス活動において、利益を生み出していくための源泉であり、かつ最も重要な資産でもあります。また、情報セキュリティ事故を未然に防止することは、社会的な責務です。</p>
          <p>当社は、情報セキュリティ上の脅威から情報資産を保護するために、情報資産を正確かつ安全に取り扱い、経営戦略に沿った情報セキュリティを実現するとともに、お客様の信頼に応えていくものといたします。</p>
        </div>
        <div class="group__box">
          <ol>
            <li>当社は、以下のセキュリティ目的を設定し、この目的を達成するための諸施策を確実に実施します。
              <h3>【セキュリティ目的】</h3>
              <ul>
                <li>お客様からお預かりした情報の秘密を守る</li>
                <li>最新の情報セキュリティ対策に配慮したサービスを提供する</li>
                <li>電子管理による予防措置によりお客様の信頼を確実にする</li>
              </ul>
            </li>
            <li>当社は、情報セキュリティに対する当社の取り組みに関する経営陣の意思を表明し、それに基づく主な行動指針を明確にすることにより、情報セキュリティマネジメントシステム（ISMS）を適切に構築・運用し、重要な情報資産の機密性、完全性、可用性の確保に努め、その有効性を継続的に確保します。</li>
            <li>当社は、当社を取り巻く環境の変化を踏まえ、ISMSを適時・適切に見直して、その改善を継続的に推進します。</li>
            <li>当社は、ISMSの運営のために情報セキュリティ管理責任者と情報セキュリティ委員会を設置し、運用するために必要な組織体制を整備します。</li>
            <li>当社は、取り扱うすべての重要な情報資産のリスクを受容可能な水準に保つため、リスクアセスメントに関する体系的な手順と評価基準を定め、リスクアセスメントに基づく適切なリスク対策を講じます。</li>
            <li>当社は、ISMSの維持向上のため、全社員に対して定期的に教育を実施し、効果を測定します。</li>
          </ol>
        </div>
        <dl class="group__card">
          <dt>当社は、情報セキュリティマネジメントシステム（ISMS）の国際規格である「ISO27001」およびその国内規格である「JIS Q 27001」の認証を受けております。</dt>
          <dd class="flex inherit">
            <figure><img src="<?php echo assets_path() ?>img/security/img-security01.webp" alt="ISMS" loading="lazy" decoding="async" width="112" height="75"></figure>
            <div>適用規格　ISO/IEC 27001:2013 / JIS Q 27001:2014<br>認証番号　IS 667148<br>認定機関　情報マネジメントシステム認定センター（ISMS-AC）</div>
          </dd>
        </dl>
        <dl class="group__card">
          <dt>当社は、クラウドサービス『Assetment Neo』の開発および運用において、ISMSクラウドセキュリティに関する国際標準規格である「ISO27017」の認証を受けております。</dt>
          <dd class="flex inherit">
            <figure><img src="<?php echo assets_path() ?>img/security/img-security02.webp" alt="ISMS" loading="lazy" decoding="async" width="112" height="75"></figure>
            <div>適用規格　ISO/IEC 27017:2015<br>認証番号　CLOUD 774243<br>認定機関　情報マネジメントシステム認定センター（ISMS-AC）</div>
          </dd>
        </dl>
      </div>

    </div>
  </section>

</main>

<?php get_footer(); ?>