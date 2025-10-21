<?php
global $rec_wp;
$post_id = $post->ID;
$post_terms = get_the_terms($post_id, 'blog_tag');
// print_r($post_terms);
$post_cate = "";
if (!empty($post_terms)) {
  $post_cate = $post_terms[0]->slug;
}
$taxonomy_tag = get_the_terms($post_id, "blog_tag");
$args = array(
  'taxonomy' => 'blog_tag',
);
$taxonomy = get_categories($args);
?>
<?php get_header(); ?>

<main class="blog sng">

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
        <li><a href="<?php echo esc_url(home_url('/')); ?>blog/">社内ブログTOP</a></li>
        <li><?php echo strip_tags(get_the_title()); ?></li>
      </ul>
    </div>
  </section>

  <section class="">
    <div class="containers-m narrow flex">

      <article class="main-conts single">

        <h1 class="single__h1"><?php the_title(); ?></h1>

        <div class="flex fS aiC gap10 single__time">
          <span class="time public"><?php echo get_the_date('Y.m.d'); ?></span>
          
          <?php
            $published_date = get_the_date('Y.m.d');
            $modified_date = get_the_modified_date('Y.m.d');

            // 公開日と更新日が異なる場合のみ表示
            if ($published_date !== $modified_date) :
          ?>
            <span class="time update"><?php echo $modified_date; ?></span>
          <?php endif; ?>
        </div>

        <!-- <div class="flex fS aiC gap10 single__time">
          <span class="time public"><?php echo get_the_date('Y.m.d'); ?></span>
          <span class="time update"><?php echo get_the_modified_date('Y.m.d'); ?></span>
          <?php if ($post_terms) : ?>
            <?php foreach ($post_terms as $post_term) :
              $relation[] = $post_term->term_id;
            ?>
              <span class="cat"><?php echo esc_html($post_term->name); ?></span>
            <?php endforeach; ?>
          <?php endif; ?>
        </div> -->

        <?php get_template_part('template-parts/sns'); ?>

        <div class="single__img">
          <?php the_post_thumbnail(); ?>
        </div>

        <?php the_content(); ?>

        <div class="flex fS aiC gap10 single__time mt50">
          <?php if ($post_terms) : ?>
            <?php foreach ($post_terms as $post_term) :
              $relation[] = $post_term->term_id;
            ?>
              <a href="<?php echo get_category_link($post_term->term_id); ?>" class="cat"><?php echo esc_html($post_term->name); ?></a>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <!-- <div class="single__lead">リード文が入ります〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇</div>

        <div class="single__toc">
          <div class="single__toc--ttl">目次</div>
          <dl>
            <dt><a href="#">見出し①</a></dt>
            <dt><a href="#">見出し②</a></dt>
            <dd>
              <ul>
                <li><a href="#">小見出し</a></li>
                <li><a href="#">小見出し</a></li>
              </ul>
            </dd>
            <dt><a href="#">見出し③</a></dt>
            <dd>
              <ul>
                <li><a href="#">小見出し</a></li>
                <li><a href="#">小見出し</a></li>
              </ul>
            </dd>
            <dt><a href="#">まとめ</a></dt>
          </dl>
        </div>

        <h2 class="single__h2">見出し①</h2>

        <div class="single__txt">
          <p>本文が入ります〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇</p>
          <p>本文が入ります〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇</p>
          <p>本文が入ります〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇</p>
        </div>

        <h3 class="single__h3">見出し②</h3>

        <div class="single__txt">
          <p>本文が入ります〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇</p>
          <p>本文が入ります〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇</p>
          <p>本文が入ります〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇</p>
        </div>

        <h4 class="single__h4">小見出し</h4>

        <div class="single__txt">
          <p>本文が入ります〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇</p>
          <p>本文が入ります〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇</p>
          <p>本文が入ります〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇</p>
          <p>関連ブログ : <a href="#">ブログタイトルを記載します。</a></p>
        </div>

        <h4 class="single__h4">小見出し</h4>

        <div class="single__txt">
          <p>本文が入ります〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇</p>
          <p>本文が入ります〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇〇</p>
        </div> -->
        <?php if (!empty($relation)) :
          $paged = get_query_var('paged') ? get_query_var('paged') : 1;
          $args = array(
            'post_type' => 'blog',
            'posts_per_page' => 3,
            'paged' => $paged,
            'order' => 'DESC',
            'orderby' => 'post_date',
            'post__not_in' => array($post_id),
            'tax_query'  => array(
              'relation'  => 'AND',
              array(
                'taxonomy' => 'blog_tag',
                'field' => 'term_id',
                'terms' => $relation,
                'operator' => 'IN',
              ),
            ),
          );
          $the_query = new WP_Query($args);
          if ($the_query->have_posts()) :
        ?>
            <div class="relation">
              <h4 class="relation__ttl">関連ブログ</h4>
              <section class="main-conts article">

                <h1 class="article__ttl">やってみた</h1>

                <div class="article__wrap">
                  <?php
                  while ($the_query->have_posts()) : $the_query->the_post();
                    $post_id_r = get_the_ID();
                    $lead = get_post_meta($post_id_r, "lead", true);
                    $post_terms = get_the_terms($post_id_r, 'blog_tag');
                  ?>
                    <a href="<?php the_permalink(); ?>" class="flex aiC item">
                      <figure class="item__img"><?php the_post_thumbnail(); ?></figure>
                      <summary class="item__box">
                        <div class="flex fS aiC gap10 item__box--row">
                          <span class="time"><?php echo get_the_date(); ?></span>
                          <?php if ($post_terms) : ?>
                            <?php foreach ($post_terms as $post_term) : ?>
                              <span class="cat"><?php echo esc_html($post_term->name); ?></span>
                            <?php endforeach; ?>
                          <?php endif; ?>
                        </div>
                        <h2 class="item__box--ttl"><?php the_title(); ?></h2>
                      </summary>
                    </a>
                  <?php endwhile; ?>

                </div>


              </section>
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </article>

      <?php get_sidebar(); ?>

    </div>
  </section>

</main>

<?php get_footer(); ?>