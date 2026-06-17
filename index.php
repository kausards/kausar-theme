<?php
/**
 * Main template file.
 *
 * @package MotoGear
 */

get_header();

if (have_posts()) {
    while (have_posts()) {
        the_post();
        // Fallback generic rendering.
        the_content();
    }
} else {
    // Escaped text for no content.
    echo '<p>' . esc_html__('No content found.', 'motogear') . '</p>';
}

get_footer();
