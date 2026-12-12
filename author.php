<?php
/** 
 * Template for displaying the author page.
 * 
 * @package anargisweb_wp
 */

// Include the header template part
get_header(); 

// Check if there are any posts by the author to display
if (have_posts()) {
    // Loop through the posts by the author
    while (have_posts()) {
        // Set up the post data
        the_post();
        // Display the post title with a link to the post
        echo '<a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a>';            
    }
} else {
    // Display a message if no posts are found
    esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'anargisweb_wp'); 
}

// Include the footer template part
get_footer();
?>
