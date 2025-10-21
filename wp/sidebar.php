<?php
$args = array(
  'taxonomy' => 'blog_tag',
);
$categories = get_categories($args);
?>
<aside class="side-nav">

  <div class="search">

    <form action="<?php echo home_url('/'); ?>" class="search__form">
      <input class="search__input" type="search" placeholder="キーワードを入力" name="s">
      <button class="search__btn" type="submit"><img src="<?php echo assets_path() ?>img/common/icon-search.svg" alt="" loading="lazy" decoding="async" width="" height=""></button>
      <input type="hidden" name="post_type" value="blog">
    </form>
  </div>

  <div class="blogList">
    <h3 class="ttl-sidebar">人気記事</h3>
    <?php
    // views post metaで記事のPV情報を取得する
    setPostViews(get_the_ID());


    $args = array(
      'post_type' => 'blog',
      'post_status' => 'publish',
      'meta_key' => 'post_views_count',
      'orderby' => 'meta_value_num',
      'order' => 'DESC',
      'posts_per_page' => 5 // ← 5件取得
    );

    // WP_Queryによるループ
    $query = new WP_Query($args);
    if ($query->have_posts()) :
      while ($query->have_posts()) :
        $query->the_post();
    ?>
        <a href="<?php the_permalink(); ?>" class="flex aiC inherit item">
          <div class="item__img"><?php the_post_thumbnail('thumbnail'); ?></div>
          <div class="item__ttl"><?php the_title(); ?></div>
        </a>
    <?php
      endwhile;
    endif;
    wp_reset_postdata();
    ?>
  </div>
  <?php if (!empty($categories)) : ?>
    <div class="tagSearch">
      <h3 class="ttl-sidebar">タグ</h3>
      <div class="flex fS gap10 tagSearch__list">
        <?php foreach ($categories as $category) : ?>
          <a href="<?php echo esc_url(get_term_link($category)); ?>"><?php echo esc_html($category->name); ?></a>
        <?php endforeach; ?>

      </div>
    </div>
  <?php endif; ?>
</aside>