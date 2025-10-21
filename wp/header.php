<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <!-- Google Tag Manager -->
  <script>
    (function(w, d, s, l, i) {
      w[l] = w[l] || [];
      w[l].push({
        'gtm.start': new Date().getTime(),
        event: 'gtm.js'
      });
      var f = d.getElementsByTagName(s)[0],
        j = d.createElement(s),
        dl = l != 'dataLayer' ? '&l=' + l : '';
      j.async = true;
      j.src =
        'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
      f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-W4M8FTFS');
  </script>
  <!-- End Google Tag Manager -->
  <meta charset="<?php esc_html(bloginfo('charset')); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="keywords" content="">
  <meta name="author" content="">
  <title><?php wp_title('|', true, 'right'); ?></title>
  <meta name="format-detection" content="telephone=no">

  <!-- Schema.org markup for Google+ -->
  <meta itemprop="name" content="">
  <meta itemprop="image" content="">

  <!-- Web font -->
  <script>
    (function(d) {
      var config = {
          kitId: 'etp1lla',
          scriptTimeout: 3000,
          async: true
        },
        h = d.documentElement,
        t = setTimeout(function() {
          h.className = h.className.replace(/\bwf-loading\b/g, "") + " wf-inactive";
        }, config.scriptTimeout),
        tk = d.createElement("script"),
        f = false,
        s = d.getElementsByTagName("script")[0],
        a;
      h.className += " wf-loading";
      tk.src = 'https://use.typekit.net/' + config.kitId + '.js';
      tk.async = true;
      tk.onload = tk.onreadystatechange = function() {
        a = this.readyState;
        if (f || a && a != "complete" && a != "loaded") return;
        f = true;
        clearTimeout(t);
        try {
          Typekit.load(config)
        } catch (e) {}
      };
      s.parentNode.insertBefore(tk, s)
    })(document);
  </script>
  <!-- Jost -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

  <!-- Style sheet -->
  <link rel="stylesheet" href="<?php echo assets_path() ?>css/main.css">
  <link rel="stylesheet" href="<?php echo assets_path() ?>css/style.css">
  <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W4M8FTFS"
      height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  <header>
    <div class="in">
      <aside class="flex aiC inherit">
        <div class="in__logo"><a href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo assets_path() ?>img/common/logo.svg" alt="Assetment" loading="lazy" decoding="async" width="125" height="55"></a></div>
        <nav class="nav-list flex aiC jcE hpc-only">
          <ul class="flex jcE nav-list-box">
            <li><a href="<?php echo esc_url(home_url('/')); ?>company/" class="link">当社について</a></li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>mission/" class="link">ミッション</a></li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>profile/" class="link">会社情報</a></li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>recruit/" class="link">採用情報</a></li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>blog/" class="link">社内ブログ</a></li>
          </ul>
          <div class="flex jcE gap10 nav-list__btn"><a href="<?php echo esc_url(home_url('/')); ?>contact/">お問い合わせ</a></div>
        </nav>
        <div id="nav-toggle" class="hsp-only">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </aside>
    </div>

    <div class="hsp-only">
      <div id="gloval-nav">
        <ul class="list">
          <li><a href="<?php echo esc_url(home_url('/')); ?>company/">当社について</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>mission/">ミッション</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>profile/">会社情報</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>recruit/">採用情報</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>blog/">社内ブログ</a></li>
        </ul>
        <ul class="aside">
          <li><a href="<?php echo esc_url(home_url('/')); ?>contact/">お問い合わせ</a></li>
        </ul>
      </div>
    </div>

  </header>