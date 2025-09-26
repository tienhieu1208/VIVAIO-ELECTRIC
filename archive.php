<?php get_header(); ?>
<main class="main">
  <!-- Hàm kiểm tra tiêu đề -->
  <?php
  if (is_category()) {
    $archive_title = single_cat_title('', false);
  } elseif (is_tag()) {
    $archive_title = single_tag_title('', false);
  } elseif (is_author()) {
    $archive_title = get_the_author();
  } elseif (is_date()) {
    if (is_day()) {
      $archive_title = get_the_date();
    } elseif (is_month()) {
      $archive_title = get_the_date('F Y');
    } elseif (is_year()) {
      $archive_title = get_the_date('Y');
    }
  } elseif (is_post_type_archive()) {
    $archive_title = post_type_archive_title('', false);
  } elseif (is_tax()) {
    $archive_title = single_term_title('', false);
  } else {
    $archive_title = __('Archives', 'VIVAIO - Template: NOVA');
  }
  ?>

  <!-- Page Title -->
  <!-- Truyền tham số vào cho tiêu đề và breadcrumbs -->
  <div class="page-title dark-background" data-aos="fade"
    style="background-image: url(<?php echo VIVAIO_THEME_ASSETS; ?>/img/blog-page-title-bg.jpg);">
    <div class="container">
      <h1><?php echo esc_html($archive_title); ?></h1>
      <nav class="breadcrumbs">
        <ol>
          <li><a href="index.html">Home</a></li>
          <li class="current"><?php echo esc_html($archive_title); ?></li>
        </ol>
      </nav>
    </div>
  </div><!-- End Page Title -->


  <div class="container">
    <div class="row">

      <div class="col-lg-8">

        <!-- Category/ Tag Posts Section -->
<?php if (have_posts()): ?>

          <section id="blog-posts" class="blog-posts section">

            <div class="container">
              <div class="row gy-4">
                <!-- Lặp qua các bài viết -->
                <!-- Kiểm tra xem có bài viết nào không -->
                <?php while (have_posts()):
                  the_post(); ?>

                  <div class="col-lg-6">
                    <article>
                      <!-- Kiểm tra xem có ảnh đại diện bài viết không -->
                      <?php if (has_post_thumbnail()): ?>
                        <div class="post-img">
                          <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>"
                            alt="<?php the_title_attribute(); ?>" class="img-fluid"
                            style="width: 100%; height: 220px; object-fit: cover;">
                        </div>
                      <?php endif; ?>

                      <h2 class="title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                      </h2>

                      <div class="d-flex align-items-center">
                        <div class="post-meta">
                          <p class="post-date">
                            <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
                          </p>
                        </div>
                      </div>

                    </article>

                  </div><!-- End post list item -->
                <?php endwhile; ?>
              </div>
            </div><!-- End container -->
          </section><!-- /Blog Posts Section -->
        <?php else: ?>
          <p>Không có bài viết nào.</p>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>


        <!-- Blog Pagination Section -->
        <!-- Kiểm tra xem có trang hiện tại không -->
        <?php if ($wp_query->max_num_pages > 1): ?>

          <!-- Chỉ hiển thị phân trang nếu có nhiều hơn 1 trang -->
          <section id="blog-pagination" class="blog-pagination section">

            <div class="container">
              <div class="d-flex justify-content-center">
                <ul>
                  <?php
                  $paginate_links = paginate_links(array(
                    'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                    'format' => '?paged=%#%',
                    'current' => max(1, get_query_var('paged')),
                    'total' => $wp_query->max_num_pages,
                    'type' => 'array',
                    'prev_text' => '<i class="bi bi-chevron-left"></i>',
                    'next_text' => '<i class="bi bi-chevron-right"></i>',
                  ));

                  if (is_array($paginate_links)):
                    foreach ($paginate_links as $link) {

                      // Nếu là trang hiện tại: thay span thành <a class="active">
                      if (strpos($link, 'aria-current="page"') !== false) {
                        $link = preg_replace(
                          '/<span[^>]*aria-current="page"[^>]*>(.*?)<\/span>/i',
                          '<a class="active">$1</a>',
                          $link
                        );
                      }

                      // (Tuỳ chọn) Xoá class page-numbers nếu bạn không cần
                      $link = str_replace('page-numbers', '', $link);

                      echo '<li>' . $link . '</li>';
                    }
                  endif;
                  ?>
                </ul>
              </div>
            </div>

          </section><!-- /Blog Pagination Section -->
        <?php endif; ?>
      </div>



      <!-- Sidebar -->
      <div class="col-lg-4 sidebar">

        <div class="widgets-container">

          <!-- Categories Widget -->
          <div class="categories-widget widget-item">

            <h3 class="widget-title">Categories</h3>
            <ul class="mt-3">
              <?php
              $categories = get_categories(array(
                'orderby' => 'name',
                'order' => 'ASC'
              ));

              foreach ($categories as $category):
                $category_link = get_category_link($category->term_id);
                ?>
                <li>
                  <a href="<?php echo esc_url($category_link); ?>">
                    <?php echo esc_html($category->name); ?>
                    <span>(<?php echo intval($category->count); ?>)</span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>

          </div><!--/Categories Widget -->

          <!-- Recent Posts Widget -->
          <div class="recent-posts-widget widget-item">

            <h3 class="widget-title">Recent Posts</h3>


            <!-- Truy vấn để lấy 5 bài viết gần nhất -->
            <?php
            $recent_posts = new WP_Query(array(
              'post_type' => 'post',
              'posts_per_page' => 5,
              'post_status' => 'publish'
            ));

            if ($recent_posts->have_posts()):
              while ($recent_posts->have_posts()):
                $recent_posts->the_post();
                ?>

                <div class="post-item">
                  <!-- Kiểm tra xem có ảnh đại diện bài viết không? -->
                  <?php if (has_post_thumbnail()): ?>
                    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'thumbnail'); ?>"
                      alt="<?php the_title_attribute(); ?>" class="flex-shrink-0"
                      style="width: 80px; height: 60px; object-fit: cover;">
                  <?php endif; ?>

                  <div>
                    <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                    <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
                  </div>
                </div><!-- End recent post item-->

                <?php
              endwhile;
              wp_reset_postdata();
            endif;
            ?>


          </div><!--/Recent Posts Widget -->

          <!-- Tags Widget -->
          <div class="tags-widget widget-item">

            <h3 class="widget-title">Tags</h3>
            <ul>
              <?php
              $tags = get_tags();

              if ($tags):
                foreach ($tags as $tag):
                  $tag_link = get_tag_link($tag->term_id);
                  ?>
                  <li>
                    <a href="<?php echo esc_url($tag_link); ?>">
                      <?php echo esc_html($tag->name); ?>
                    </a>
                  </li>
                <?php endforeach; endif; ?>
            </ul>


          </div><!--/Tags Widget -->

        </div>

      </div>
      <!-- End Sidebar -->

    </div>
  </div>


</main><!-- #main -->

<?php get_footer(); ?>