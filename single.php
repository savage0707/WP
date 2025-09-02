<?php
/**
 * The template for displaying all single posts
 *
 * @package Demo_Theme
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container">
        <div class="content-area">
            <div class="primary-content">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post single-post'); ?>>
                        
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="post-thumbnail">
                                <?php the_post_thumbnail('large'); ?>
                            </div>
                        <?php endif; ?>

                        <div class="post-content">
                            <header class="entry-header">
                                <h1 class="post-title"><?php the_title(); ?></h1>
                                
                                <div class="post-meta">
                                    <span class="posted-on">
                                        <time class="entry-date published" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                            <?php echo get_the_date(); ?>
                                        </time>
                                    </span>
                                    
                                    <span class="byline">
                                        by <span class="author vcard">
                                            <a class="url fn n" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
                                                <?php echo get_the_author(); ?>
                                            </a>
                                        </span>
                                    </span>
                                    
                                    <?php if ( has_category() ) : ?>
                                        <span class="cat-links">
                                            in <?php the_category( ', ' ); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </header>

                            <div class="entry-content">
                                <?php
                                the_content();

                                wp_link_pages( array(
                                    'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'demo-theme' ),
                                    'after'  => '</div>',
                                ) );
                                ?>
                            </div>

                            <footer class="entry-footer">
                                <?php
                                if ( has_tag() ) :
                                    ?>
                                    <div class="tags-links">
                                        <?php
                                        /* translators: used between list items, there is a space after the comma */
                                        $tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'demo-theme' ) );
                                        if ( $tags_list ) {
                                            /* translators: 1: list of tags. */
                                            printf( '<span class="tags-title">' . esc_html__( 'Tags: %1$s', 'demo-theme' ) . '</span>', $tags_list ); // WPCS: XSS OK.
                                        }
                                        ?>
                                    </div>
                                    <?php
                                endif;

                                // Author bio
                                if ( get_the_author_meta( 'description' ) ) :
                                    ?>
                                    <div class="author-bio">
                                        <div class="author-avatar">
                                            <?php echo get_avatar( get_the_author_meta( 'ID' ), 60 ); ?>
                                        </div>
                                        <div class="author-info">
                                            <h3 class="author-name">
                                                <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
                                                    <?php echo get_the_author(); ?>
                                                </a>
                                            </h3>
                                            <p class="author-description">
                                                <?php echo get_the_author_meta( 'description' ); ?>
                                            </p>
                                        </div>
                                    </div>
                                    <?php
                                endif;
                                ?>
                            </footer>
                        </div>
                    </article>

                    <?php
                    // If comments are open or we have at least one comment, load up the comment template.
                    if ( comments_open() || get_comments_number() ) :
                        comments_template();
                    endif;
                    ?>

                <?php endwhile; ?>
            </div>

            <?php get_sidebar(); ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
