<?php

$post_type = get_post_type();

$context = Timber::context();

if ($post_type === 'post') {

    $blog_is_active = get_option('starterpress_blog_active');

    if ($blog_is_active) {

        $posts   = Timber::get_posts([
            'post_type' => 'post',
            'posts_per_page' => 12,
            'paged' => get_query_var('paged') ? get_query_var('paged') : 1
        ]);
        $context['posts'] = $posts;

        Timber::render('@modules/blog/views/blog.twig', $context);
    } else {
        wp_redirect(home_url());
    }

} else {
    Timber::render('@pages/index.twig', $context);
}
