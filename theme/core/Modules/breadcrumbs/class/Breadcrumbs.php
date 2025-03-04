<?php
/**
 * Class BreadCrumbs
 */

namespace Theme\Core\Modules\Breadcrumbs\Class;

use Timber\Timber;

class Breadcrumbs {
    private $items = [];

    public function __construct() {
        $this->generate();
    }

    private function generate() {
        // Ajouter l'accueil
        $this->items[] = [
            'title' => 'Accueil',
            'url' => home_url('/'),
            'active' => false
        ];

        if (is_404()) {
            $this->items[] = [
                'title' => 'Page non trouvée',
                'url' => '',
                'active' => true
            ];
            return;
        }

        if (is_home()) {
            $this->items[] = [
                'title' => 'Blog',
                'url' => '',
                'active' => true
            ];
            return;
        }

        if (is_search()) {
            $this->items[] = [
                'title' => 'Recherche : ' . get_search_query(),
                'url' => '',
                'active' => true
            ];
            return;
        }

        if (is_archive()) {
            $this->handle_archive();
            return;
        }

        if (is_singular()) {
            $this->handle_singular();
            return;
        }
    }

    private function handle_archive() {
        if (is_post_type_archive()) {
            $post_type = get_post_type_object(get_post_type());
            $this->items[] = [
                'title' => $post_type->labels->name,
                'url' => '',
                'active' => true
            ];
        } elseif (is_category()) {
            $category = get_queried_object();

            // Ajouter les catégories parentes
            if ($category->parent) {
                $ancestors = get_ancestors($category->term_id, 'category');
                foreach (array_reverse($ancestors) as $ancestor_id) {
                    $ancestor = get_term($ancestor_id, 'category');
                    $this->items[] = [
                        'title' => $ancestor->name,
                        'url' => get_term_link($ancestor),
                        'active' => false
                    ];
                }
            }

            $this->items[] = [
                'title' => $category->name,
                'url' => '',
                'active' => true
            ];
        }
    }

    private function handle_singular() {
        $post = get_queried_object();

        // Ajouter le type de post si ce n'est pas un post standard
        if ($post->post_type !== 'post' && $post->post_type !== 'page') {
            $post_type = get_post_type_object($post->post_type);
            $this->items[] = [
                'title' => $post_type->labels->name,
                'url' => get_post_type_archive_link($post->post_type),
                'active' => false
            ];
        }

        // Ajouter la catégorie principale pour les posts
        if ($post->post_type === 'post') {
            $categories = get_the_category($post->ID);
            if (!empty($categories)) {
                $category = $categories[0];
                if ($category->parent) {
                    $ancestors = get_ancestors($category->term_id, 'category');
                    foreach (array_reverse($ancestors) as $ancestor_id) {
                        $ancestor = get_term($ancestor_id, 'category');
                        $this->items[] = [
                            'title' => $ancestor->name,
                            'url' => get_term_link($ancestor),
                            'active' => false
                        ];
                    }
                }
                $this->items[] = [
                    'title' => $category->name,
                    'url' => get_term_link($category),
                    'active' => false
                ];
            }
        }

        // Ajouter le post actuel
        $this->items[] = [
            'title' => get_the_title($post),
            'url' => '',
            'active' => true
        ];
    }

    public function get_items() {
        return $this->items;
    }
}