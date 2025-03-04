<?php
/**
 * Class BlogPost
 */

namespace Theme\Core\Modules\Blog\Class;

class BlogPost extends \Timber\Post
{
    /**
     * Estimates time required to read a post.
     *
     * The words per minute are based on the English language, which e.g. is much
     * faster than German or French.
     *
     * @link https://www.irisreading.com/average-reading-speed-in-various-languages/
     *
     * @return string
     */
    public function reading_time()
    {
        $words_per_minute = 228;

        $words = str_word_count(wp_strip_all_tags($this->content()));
        $minutes = round($words / $words_per_minute);

        /* translators: %s: Time duration in minute or minutes. */
        return sprintf(_n('%s minute', '%s minutes', $minutes), (int) $minutes);
    }

    public function call_to_actions()
    {
        // get terms of the post
        $cta = get_the_terms($this->ID, 'call-to-action');

        return $cta;

    }

    public function featured_posts()
    {
        $featured_posts = \Timber::get_posts([
            'post_type' => 'post',
            'posts_per_page' => 3,
            'post__not_in' => [$this->ID],
            'category__in' => wp_get_post_categories($this->ID),
            'orderby' => 'rand'
        ]);
        return $featured_posts;
    }

    function custom_comment_form() {
        $author_cookie = isset($_COOKIE['comment_author_' . COOKIEHASH]) ? $_COOKIE['comment_author_' . COOKIEHASH] : '';
        $email_cookie = isset($_COOKIE['comment_author_email_' . COOKIEHASH]) ? $_COOKIE['comment_author_email_' . COOKIEHASH] : '';
        return comment_form([
            'title_reply' => '',
            'comment_notes_before' => '',
            'fields' => [
                'author' => '
                    <div class="mt-4">
                        <label for="author" class="block text-sm/6 font-medium text-gray-900">Prénom</label>
                        <div class="mt-2">
                            <input type="text" name="author" id="author" value="' . esc_attr($author_cookie) . '" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-primary-600 sm:text-sm/6" placeholder="John Doe">
                        </div>
                    </div>',
                'email' => '
                    <div class="mt-4">
                        <label for="email" class="block text-sm/6 font-medium text-gray-900">Email</label>
                        <div class="mt-2">
                            <input type="email" name="email" id="email" value="' . esc_attr($email_cookie) . '" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-primary-600 sm:text-sm/6" placeholder="you@example.com">
                        </div>
                    </div>',
                'url' => '',
                'cookies' => '
                    <div class="flex gap-3 mt-4">
                        <div class="flex h-6 shrink-0 items-center">
                            <div class="group grid size-4 grid-cols-1">
                            <input id="wp-comment-cookies-consent" aria-describedby="wp-comment-cookies-consent-description" name="wp-comment-cookies-consent" type="checkbox" checked class="col-start-1 row-start-1 appearance-none rounded border border-gray-300 bg-white checked:border-primary-600 checked:bg-primary-600 indeterminate:border-primary-600 indeterminate:bg-primary-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 disabled:border-gray-300 disabled:bg-gray-100 disabled:checked:bg-gray-100 forced-colors:appearance-auto">
                            <svg class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white group-has-[:disabled]:stroke-gray-950/25" viewBox="0 0 14 14" fill="none">
                                <path class="opacity-0 group-has-[:checked]:opacity-100" d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path class="opacity-0 group-has-[:indeterminate]:opacity-100" d="M3 7H11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            </div>
                        </div>
                        <div class="text-sm/6">
                            <label for="wp-comment-cookies-consent" class="font-medium text-gray-900">Se souvenir de moi</label>
                            <span id="wp-comment-cookies-consent-description" class="text-gray-500">
                                <span class="sr-only">Se souvenir de moi </span>
                                - enregistrer mon prénom et mon email pour le prochain commentaire
                            </span>
                        </div>
                    </div>',
            ],
            'comment_field' => '
                <div class="rounded-lg bg-white outline outline-1 -outline-offset-1 outline-gray-300 focus-within:outline focus-within:outline-2 focus-within:-outline-offset-2 focus-within:outline-primary-600">
                    <label for="comment" class="sr-only">Add your comment</label>
                    <textarea rows="3" name="comment" id="comment" style="resize: none" class="block w-full bg-transparent p-4 text-base text-gray-900 placeholder:text-gray-400 focus:outline-none focus:outline-0 sm:text-sm/6" placeholder="Écrivez votre commentaire ici..."></textarea>

                    <div class="py-2" aria-hidden="true">
                    <div class="py-px">
                        <div class="h-9"></div>
                    </div>
                    </div>
                    <div class="flex justify-end shrink-0 p-4">
                        <button type="submit" id="submit" class="inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">Commenter</button>
                    </div>
                </div>',
            'id_form' => 'respond',
            'submit_button' => '',
            'logged_in_as' => '',
            'cancel_reply_link' => '<span class="ml-2 text-sm/6 text-primary-600 hover:text-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">Annuler</span>',
        ]);
    }
}