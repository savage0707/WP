<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Demo_Theme
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container">
        <div class="content-area">
            <div class="primary-content">
                <section class="error-404 not-found">
                    <header class="page-header">
                        <h1 class="page-title"><?php _e( 'Oops! That page can&rsquo;t be found.', 'demo-theme' ); ?></h1>
                    </header>

                    <div class="page-content">
                        <p><?php _e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'demo-theme' ); ?></p>

                        <?php get_search_form(); ?>

                        <div class="error-404-widgets">
                            <div class="widget">
                                <h2 class="widget-title"><?php _e( 'Recent Posts', 'demo-theme' ); ?></h2>
                                <ul>
                                    <?php
                                    $recent_posts = wp_get_recent_posts( array(
                                        'numberposts' => 5,
                                        'post_status' => 'publish'
                                    ) );
                                    
                                    foreach( $recent_posts as $post_item ) :
                                        ?>
                                        <li>
                                            <a href="<?php echo get_permalink( $post_item['ID'] ); ?>">
                                                <?php echo $post_item['post_title']; ?>
                                            </a>
                                        </li>
                                        <?php
                                    endforeach;
                                    ?>
                                </ul>
                            </div>

                            <div class="widget">
                                <h2 class="widget-title"><?php _e( 'Most Used Categories', 'demo-theme' ); ?></h2>
                                <ul>
                                    <?php
                                    wp_list_categories( array(
                                        'orderby'    => 'count',
                                        'order'      => 'DESC',
                                        'show_count' => 1,
                                        'title_li'   => '',
                                        'number'     => 10,
                                    ) );
                                    ?>
                                </ul>
                            </div>

                            <div class="widget">
                                <h2 class="widget-title"><?php _e( 'Archives', 'demo-theme' ); ?></h2>
                                <ul>
                                    <?php
                                    wp_get_archives( array(
                                        'type'  => 'monthly',
                                        'limit' => 12,
                                    ) );
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <?php get_sidebar(); ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
