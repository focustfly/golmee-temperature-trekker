<?php
/**
 * Template for displaying single posts
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container mx-auto px-4 py-8">
        <?php
        while (have_posts()) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('max-w-4xl mx-auto'); ?>>
                <header class="entry-header mb-8 text-center">
                    <h1 class="entry-title text-4xl font-bold mb-4">
                        <?php the_title(); ?>
                    </h1>
                    
                    <div class="entry-meta text-gray-600 mb-6">
                        <time datetime="<?php echo get_the_date('c'); ?>" class="block mb-2">
                            <?php echo get_the_date(); ?>
                        </time>
                        
                        <?php if (has_category()): ?>
                            <div class="categories">
                                <?php the_category(', '); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (has_post_thumbnail()): ?>
                        <div class="featured-image mb-8">
                            <?php the_post_thumbnail('large', array('class' => 'w-full h-auto rounded-lg shadow-lg')); ?>
                        </div>
                    <?php endif; ?>
                </header>

                <div class="entry-content prose max-w-none">
                    <?php the_content(); ?>
                </div>

                <footer class="entry-footer mt-8 pt-8 border-t border-gray-200">
                    <?php if (has_tag()): ?>
                        <div class="tags mb-4">
                            <strong>Tags: </strong>
                            <?php the_tags('', ', ', ''); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="post-navigation">
                        <?php
                        the_post_navigation(array(
                            'prev_text' => '<span class="nav-subtitle">' . esc_html__('Previous:', 'golmee') . '</span> <span class="nav-title">%title</span>',
                            'next_text' => '<span class="nav-subtitle">' . esc_html__('Next:', 'golmee') . '</span> <span class="nav-title">%title</span>',
                        ));
                        ?>
                    </div>
                </footer>
            </article>

            <?php
            // If comments are open or we have at least one comment, load up the comment template.
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            ?>
            
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>