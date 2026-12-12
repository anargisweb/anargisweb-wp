<?php
/** 
 * Template for displaying the 404 not found page.
 * 
 * @package anargisweb_wp
 */

// Include the header template part
get_header();

// Display the 404 not found message
esc_html_e('Page Not Found', 'anargisweb_wp');

// Include the footer template part
get_footer();
?>
