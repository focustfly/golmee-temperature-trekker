<?php
/**
 * Template for displaying pages
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container mx-auto px-4 py-8">
        <?php
        while (have_posts()) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('max-w-4xl mx-auto'); ?>>
                <header class="entry-header mb-8">
                    <h1 class="entry-title text-4xl font-bold">
                        <?php the_title(); ?>
                    </h1>
                    
                    <?php if (has_post_thumbnail()): ?>
                        <div class="featured-image mt-6">
                            <?php the_post_thumbnail('large', array('class' => 'w-full h-auto rounded-lg')); ?>
                        </div>
                    <?php endif; ?>
                </header>

                <div class="entry-content prose max-w-none">
                    <?php the_content(); ?>
                    
                    <?php
                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . esc_html__('Pages:', 'golmee'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>