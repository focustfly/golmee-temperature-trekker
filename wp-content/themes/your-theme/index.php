<?php
/**
 * Main template file
 */

get_header(); ?>

<main id="main" class="site-main">
    <?php if (is_front_page()): ?>
        <!-- React App Mount Point for Homepage -->
        <div id="root"></div>
    <?php else: ?>
        <!-- Standard WordPress content for other pages -->
        <div class="container mx-auto px-4 py-8">
            <?php
            if (have_posts()) :
                while (have_posts()) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('mb-8'); ?>>
                        <header class="entry-header mb-4">
                            <h1 class="entry-title text-3xl font-bold">
                                <?php the_title(); ?>
                            </h1>
                            <?php if (!is_page()): ?>
                                <div class="entry-meta text-gray-600 text-sm">
                                    <time datetime="<?php echo get_the_date('c'); ?>">
                                        <?php echo get_the_date(); ?>
                                    </time>
                                </div>
                            <?php endif; ?>
                        </header>

                        <div class="entry-content prose max-w-none">
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail('large', array('class' => 'w-full h-auto mb-4 rounded-lg'));
                            }
                            the_content();
                            ?>
                        </div>
                    </article>
                    <?php
                endwhile;
            else :
                ?>
                <p class="text-gray-600">No content found.</p>
                <?php
            endif;
            ?>
        </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>