<?php
/**
 * Single
 *
 * @package WordPress
 * @subpackage Starter_Press
 * @since 1.0
 */

// Si le post type est un article
if (is_single() && 'post' === get_post_type()) {
    $context = Timber::context();
    $context['user'] = Timber::get_user();

    // Récupérer la page courante
    $cpage = get_query_var('cpage') ? get_query_var('cpage') : 1;
    $comments_per_page = 10;

    // Compter uniquement les commentaires parents pour la pagination
    $total_parent_comments = get_comments([
        'post_id' => $post->ID,
        'status' => 'approve',
        'parent' => 0,
        'count' => true
    ]);

    $context['comments_pagination'] = [
        'total_pages' => ceil($total_parent_comments / $comments_per_page),
        'current_page' => $cpage
    ];

    Timber::render('@posts/single-post.twig', $context);
} else {
    // Si le post type est une page
    $context = Timber::context();
    $context['post'] = new Timber\Post();
    Timber::render('@posts/single.twig', $context);
}