<?php get_header(); ?>

<main class="blog arc">

  <section class="hero-lower core">
    <div class="containers">
      <h1 class="ttl-primary-lower">社内ブログ</h1>
      <div class="hero-lower__txt">アセットメントという会社について少しでも知っていただきたく、<br class="pc-only">企業活動や社内のことについて書いています。<br class="sp-only">是非ご覧ください。</div>
    </div>
  </section>

  <section class="breadcrumb">
    <div class="containers">
      <ul class="flex fS">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
        <li>社内ブログTOP</li>
      </ul>
    </div>
  </section>

  <section class="">
    <div class="containers-m narrow flex">

      <section class="main-conts article">

        <h1 class="article__ttl">やってみた</h1>
        <?php
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $args = array(
          'post_type' => 'blog',
          'posts_per_page' => 10,
          'paged' => $paged,
          'order' => 'DESC',
          'orderby' => 'post_date',
        );
        $the_query = new WP_Query($args);
        if ($the_query->have_posts()) :
        ?>
          <div class="article__wrap">
            <?php
            while ($the_query->have_posts()) : $the_query->the_post();
              $post_id = get_the_ID();
              $lead = get_post_meta($post_id, "lead", true);
              $post_terms = get_the_terms($post_id, 'blog_tag');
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
                  <h2 class="item__box--ttl"><?php the_title(); ?><?php echo get_field('know_more_view'); ?></h2>
                </summary>
              </a>

            <?php endwhile; ?>


          </div>
        <?php endif; ?>
        <?php
        $GLOBALS['wp_query']->max_num_pages = $the_query->max_num_pages;
        the_posts_pagination(array(
          'mid_size' => 1,
          'prev_text' => '<span></span>',
          'next_text' => '<span></span>'
        ));
        wp_reset_postdata();
        ?>
        <!-- <nav class="pagination">
          <div class="nav-links">
            <a class="prev page-numbers" href="#"><span></span></a>
            <a class="page-numbers" href="#">1</a>
            <span class="page-numbers current">2</span>
            <a class="page-numbers" href="#">3</a>
            <a class="page-numbers" href="#">4</a>
            <a class="page-numbers" href="#">5</a>
            <a class="next page-numbers" href="#"><span></span></a>
          </div>
        </nav> -->

      </section>

      <?php get_sidebar(); ?>

    </div>
  </section>

</main>

<?php get_footer(); ?>