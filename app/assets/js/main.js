$(document).ready(function() {
  //---------------------------------
  // SP時横スクロール UI
  //---------------------------------

  new ScrollHint('.scroll', {
    i18n: {
      scrollable: '横スクロールできます'
    }
  });

  
  //---------------------------------
  // Smooth Scrolling
  //---------------------------------

  // $('a[href^="#"]').click(function(){

  //   var the_id = $(this).attr("href");

  //   $('html, body').animate({
  //     scrollTop:$(the_id).offset().top-50
  //   }, 'slow');

  //   return false;
  // });

});


//---------------------------------
// totopアニメーション
//---------------------------------

// var originalSrc = themeData.imgPath + 'totop.svg';
// var hoverSrc = themeData.imgPath + 'totop-h.svg';

// $('.totop').on('click', function (e) {
//   e.preventDefault();

//   var $img = $(this).find('img');

//   $img.attr('src', hoverSrc);

//   $('html, body').animate({ scrollTop: 0 }, 800, function () {
//     $img.attr('src', originalSrc);
//   });
// });

// jQuery(function ($) {
//   var originalSrc = themeData.imgPath + 'totop.svg';
//   var hoverSrc = themeData.imgPath + 'totop-h.svg';
//   var fadeDuration = 500; // フェードの速度（ミリ秒）

//   // スクロール時にクラスを付け外し
//   $(window).on('scroll', function () {
//     if ($(this).scrollTop() > 500) {
//       $('.totop').fadeIn(fadeDuration);
//     } else {
//       $('.totop').fadeOut(fadeDuration);
//     }
//   });

//   // トップへ戻る処理
//   $('.totop').on('click', function (e) {
//     e.preventDefault();

//     var $img = $(this).find('img');
//     $img.attr('src', hoverSrc);

//     $('html, body').animate({ scrollTop: 0 }, 800, function () {
//       $img.attr('src', originalSrc);
//     });
//   });
// });

jQuery(function ($) {
  var $totop = $('.totop');
  var originalSrc = $totop.data('src');
  var hoverSrc = $totop.data('hover');

  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 500) {
      $totop.addClass('is-show');
    } else {
      $totop.removeClass('is-show');
    }
  });

  $totop.on('click', function (e) {
    e.preventDefault();
    var $img = $(this).find('img');
    $img.attr('src', hoverSrc);
    $('html, body').animate({ scrollTop: 0 }, 800, function () {
      $img.attr('src', originalSrc);
    });
  });
});


//--------------------------------------
//　header　演出
//--------------------------------------

$(function(){
  var pos = 0;
  var header = $('header');

  $(window).on('scroll', function(){
    var scrollTop = $(this).scrollTop();

    // hide クラス制御
    if (scrollTop < pos || scrollTop < 400) {
      header.removeClass('hide');
    } else {
      header.addClass('hide');
    }

    // scrolled クラス制御（背景付与用）
    if (scrollTop > 400) {
      header.addClass('scrolled');
    } else {
      header.removeClass('scrolled');
    }

    pos = scrollTop;
  });
});


//--------------------------------------
//　アコーディオンメニュー
//--------------------------------------

(function ($) {
  $(function () {
    $('#nav-toggle').on('click', function () {
      $('header').toggleClass('open');
      $('#gloval-nav').slideToggle();
    });

    $(document).on('click', function (e) {
      var $target = $(e.target);
      if (!$target.closest('header').length) {
        if ($('header').hasClass('open')) {
          $('header').removeClass('open');
          $('#gloval-nav').slideUp();
        }
      }
    });
  });
})(jQuery);


//--------------------------------------
//　メガメニュー時、黒いマスク
//--------------------------------------

$(document).ready(function () {
  $('header .parent').hover(
    function () {
      $('body').addClass('overlay');
    },
    function () {
      $('body').removeClass('overlay');
    }
  );
});


$(window).on('load', function(){
  //---------------------------------
  // AOS
  //---------------------------------
  AOS.init({
    offset: 120, //初期値
    delay: 0, //初期値
    anchor: 'top-bottom', //初期値
    duration: 1000, //初期値　400
    easing: 'ease', //初期値
    once: true, //初期値　false
  });
});