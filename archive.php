<?php
/**
 * StarterPress archive
 *
 *
 * @package WordPress
 * @subpackage StarterPress
 * @since StarterPress 1.0
 */

// Get the post type
$post_type = get_post_type();

// Get the context
$context = Timber::context();

// Get the taxonomy name
$context['taxonomy'] = get_queried_object();

if ($post_type) {
  $context['title'] = "";
  Timber::render('@archives/archive-'.$post_type.'.twig', $context);
} else {
  Timber::render('@archives/archive.twig', $context);
}