<?php
/** 
 * Template for displaying the front page.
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
        // Display the post title with a link to the post
        echo '<a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a>';
        echo '<br>';
        // Display the excerpt
        the_excerpt();
        echo '<br>';
        // Display the post date
        echo esc_html(get_the_date());
        echo '<br>';
        // Display the post author
        echo esc_html(get_the_author());
        echo '<br>';
        // Display the post categories
        the_category();
        echo '<br>';
        // Display the post tags
        the_tags();
        echo '<br>';
        // Display the post thumbnail
        the_post_thumbnail();
        echo '<br>';            
    }
} else {
    // Display a message if no posts are found
    esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'anargisweb_wp'); 
}

// Include the footer template part
get_footer();
?>
