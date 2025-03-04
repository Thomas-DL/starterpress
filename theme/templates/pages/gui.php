<?php
/**
 * Template Name: GUI
 * Template Path: theme/templates/gui.php
 *
 * @package StarterPress
 */

// Get the only last post from the blog
$blog_post = Timber::get_post(
    array(
        'post_type' => 'post',
        'posts_per_page' => 1,
        'orderby' => 'date',
        'order' => 'DESC'
    )
);

$context = Timber::context();
$context['blog_post'] = $blog_post;
Timber::render('@pages/gui.twig', $context);