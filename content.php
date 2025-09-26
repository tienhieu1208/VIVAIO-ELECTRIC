<?php get_header(); ?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade"
        style="background-image: url(<?php echo VIVAIO_THEME_ASSETS; ?>/img/blog-page-title-bg.jpg);">
        <div class="container">
            <h1>Blog Details</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="index.html">Home</a></li>
                    <li class="current">Blog Details</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->

    <div class="container">
        <div class="row">

            <div class="col-lg-8">

                <!-- Blog Details Section -->
                <section id="blog-details" class="blog-details section">
                    <div class="container">

                        <article class="article">

                            <div class="post-img">
                                <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>"
                                    alt="<?php the_title_attribute(); ?>" class="img-fluid"
                                    style="width: 832px; height: 624px; object-fit: cover;">
                            </div>

                            <h2 class="title"><?php the_title(); ?></h2>

                            <div class="meta-top">
                                <ul>
                                    <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <a
                                            href="blog-details.html"><time
                                                datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time></a>
                                    </li>
                                </ul>
                            </div><!-- End meta top -->

                            <div class="content" id="content-<?php the_ID(); ?>" <?php post_class(); ?>>
                                <?php the_content(); ?>

                            </div><!-- End post content -->

                            <div class="meta-bottom">
                                <i class="bi bi-folder"></i>
                                <ul class="cats">
                                    <li><a href="#">Business</a></li>
                                </ul>

                                <i class="bi bi-tags"></i>
                                <ul class="tags">
                                    <li><a href="#">Creative</a></li>
                                    <li><a href="#">Tips</a></li>
                                    <li><a href="#">Marketing</a></li>
                                </ul>
                            </div><!-- End meta bottom -->

                        </article>

                    </div>
                </section><!-- /Blog Details Section -->

            </div>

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

        </div>
    </div>

</main>


<?php get_footer(); ?>