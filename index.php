<?php
/** 
 * This is the primary template used for displaying all pages.
 * 
 * @package anargisweb_wp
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
        echo '<a href="' . get_permalink() . '">' . get_the_title() . '</a>';            
    }
} else {
    // Display a message if no posts are found
    esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'anargisweb_wp'); 
}

// Include the footer template part
get_footer();
?>
