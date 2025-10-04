<?php
/**
 * Template part for displaying posts
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('blog-post'); ?>>
    
    <?php if (has_post_thumbnail()) : ?>
        <div class="post-thumbnail">
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('large'); ?>
            </a>
        </div>
    <?php endif; ?>
    
    <div class="post-content">
        <header class="entry-header">
            <div class="entry-meta">
                <span class="post-date">
                    <i class="fas fa-calendar-alt"></i>
                    <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
                </span>
                
                <span class="post-author">
                    <i class="fas fa-user"></i>
                    <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>">
                        <?php echo get_the_author(); ?>
                    </a>
                </span>
                
                <span class="post-category">
                    <i class="fas fa-folder"></i>
                    <?php echo get_the_category_list(', '); ?>
                </span>
                
                <?php if (comments_open()) : ?>
                    <span class="post-comments">
                        <i class="fas fa-comment"></i>
                        <a href="<?php comments_link(); ?>">
                            <?php comments_number('0 Comments', '1 Comment', '% Comments'); ?>
                        </a>
                    </span>
                <?php endif; ?>
            </div>
            
            <?php
            if (is_singular()) :
                the_title('<h1 class="entry-title">', '</h1>');
            else :
                the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
            endif;
            ?>
        </header><!-- .entry-header -->

        <div class="entry-content">
            <?php
            if (is_singular()) :
                the_content();
                
                wp_link_pages(array(
                    'before' => '<div class="page-links">' . esc_html__('Pages:', 'meditation-theme'),
                    'after'  => '</div>',
                ));
            else :
                the_excerpt();
                ?>
                <div class="read-more">
                    <a href="<?php the_permalink(); ?>" class="btn btn-outline btn-sm">
                        <?php _e('Continue Reading', 'meditation-theme'); ?>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <?php
            endif;
            ?>
        </div><!-- .entry-content -->

        <?php if (is_singular() && has_tag()) : ?>
            <footer class="entry-footer">
                <div class="post-tags">
                    <i class="fas fa-tags"></i>
                    <?php the_tags('', ', ', ''); ?>
                </div>
            </footer><!-- .entry-footer -->
        <?php endif; ?>
    </div>
    
</article><!-- #post-<?php the_ID(); ?> -->