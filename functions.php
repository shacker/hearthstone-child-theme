<?php
add_action( 'wp_enqueue_scripts', 'g5plus_child_theme_enqueue_styles', 1000 );
function g5plus_child_theme_enqueue_styles() {
    // Version by mtime so browsers refetch whenever style.css changes
    // (the default ?ver= is the WordPress version, which doesn't).
    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array( 'g5plus_style' ),
        filemtime( get_stylesheet_directory() . '/style.css' ) );
}

add_action( 'after_setup_theme', 'g5plus_child_theme_setup');
function g5plus_child_theme_setup(){
    $language_path = get_stylesheet_directory() .'/languages';
    if(is_dir($language_path)){
        load_child_theme_textdomain('g5plus-hearthstone', $language_path );
    }
}
// if you want to add some custom function
add_filter( 'auto_update_plugin', '__return_true' );

/**
 * Close comments on pages and blog posts.
 *
 * Neither artist pages (children of "Our Artists") nor exhibition posts are
 * places for discussion, but Hearthstone loads its comment area on any page
 * or post whose comments are open. That shows a "Leave a Reply" form, a
 * log-in prompt and an Akismet notice - clutter with no purpose here.
 *
 * Returning false makes the guards in the parent theme's
 * templates/content-page.php and templates/single/content.php skip
 * comments_template() entirely, so the whole comment area disappears.
 * WordPress also calls comments_open() when a comment is submitted, so this
 * blocks stray POSTs to wp-comments-post.php as well.
 *
 * @param bool $open    Whether comments are open for this post.
 * @param int  $post_id ID of the post being checked.
 * @return bool False for pages and posts, otherwise the original value.
 */
function gms_close_comments( bool $open, int $post_id ): bool {
    return in_array( get_post_type( $post_id ), array( 'page', 'post' ), true ) ? false : $open;
}
add_filter( 'comments_open', 'gms_close_comments', 10, 2 );

/**
 * Remove the Previous/Next Post links and the "You May Also Like"
 * related-posts carousel from the bottom of single posts.
 *
 * Exhibition posts mostly have no featured image, so the carousel is a row
 * of "No Image" placeholders, and chronological prev/next navigation between
 * unrelated exhibitions isn't useful. The parent framework hooks both onto
 * g5plus_after_single_post in g5plus-framework/core/blog.php. The parent's
 * functions.php loads after this file, so unhook on after_setup_theme, by
 * which point the actions have been added.
 */
function gms_trim_single_post_footer() {
    remove_action( 'g5plus_after_single_post', 'g5plus_post_nav', 20 );
    remove_action( 'g5plus_after_single_post', 'g5plus_post_related', 30 );
}
add_action( 'after_setup_theme', 'gms_trim_single_post_footer', 20 );
