<?php
/**
 * StarterPress 404
 *
 *
 * @package WordPress
 * @subpackage StarterPress
 * @since StarterPress 1.0
 */


$context = Timber::context();
$context['user'] = Timber::get_user();

Timber::render('@pages/404.twig', $context);