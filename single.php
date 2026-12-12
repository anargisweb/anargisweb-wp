<?php
/** 
 * Template for displaying the single post.
 * 
 */

// Include the header template part
get_header();

// Check if there are any posts to display
if (have_posts()) {
    // Loop through the posts
    while (have_posts()) {
        // Set up the post data
        the_post();
        // Display the post title
        the_title();
        // Display the post content
        the_content();
        // Display the post date with a link to the date archive
        echo '<a href="' . esc_url(get_day_link(get_post_time('Y'), get_post_time('m'), get_post_time('j'))) . '">' . esc_html(get_the_date()) . '</a>';
        echo '<br>';
        // Display the post author
        the_author();
        echo '<br>';
        // Display the post categories
        the_category();
    }
} else { 
    // Display a message if no posts are found
    esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'anargisweb_wp'); 
}

// Include the footer template part
get_footer();
?>
