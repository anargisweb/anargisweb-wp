<?php
/** 
 * Template for displaying the category page.
 * 
 * @package anargisweb_wp
 */

// Include the header template part
get_header(); 

// Display the category title
printf( esc_html__('Category Archives: %s', 'anargisweb_wp'), single_cat_title('', false));

// Display the category description
echo category_description();

// Check if there are any posts in the category to display
if (have_posts()) {
    // Loop through the posts in the category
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
