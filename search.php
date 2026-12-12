<?php
/** 
 * Template for displaying the search results page.
 * 
 * @package anargisweb_wp
 */

// Include the header template part
get_header(); 

// Check if there are any search results to display
if (have_posts()) { 
    // Display the search query
    printf( esc_html__('Search Results for: %s', 'anargisweb_wp'), '<span>' . esc_html(get_search_query()) . '</span>' ); 

    // Loop through the search results
    while (have_posts()) {
        // Set up the post data
        the_post();
        // Display the post title with a link to the post
        echo '<a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a>';
    }
} else {
    // Display a message if no search results are found
    esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'anargisweb_wp');
}

// Include the footer template part
get_footer();
?>
