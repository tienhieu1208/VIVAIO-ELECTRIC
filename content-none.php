<section class="content-none">
    <header class="page-header">
        <h1 class="page-title"><?php _e('Nothing Found', 'VIVAIO - Template: NOVA'); ?></h1>
    </header>
    <div class="page-content-none">
        <?php if (is_search()) : ?>
            <p><?php _e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'VIVAIO - Template: NOVA'); ?></p>
            <?php get_search_form(); ?>
            <?php else : ?>
            <p> <?php _e('It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'VIVAIO - Template: NOVA'); ?></p>
            <?php get_search_form(); ?>
        <?php endif; ?>
    </div>
</section>