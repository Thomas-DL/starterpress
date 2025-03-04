<?php
/**
 * Template Name: Contact
 * Template Path: theme/templates/contact.php
 *
 * @package StarterPress
 */

$context = Timber::context();
$context['nonce_field'] = wp_nonce_field('submit_contact_form', 'contact_form_nonce', true, false);

// Check if $_GET['status'] is set
if ( isset($_GET['status']) )
{
  // Check if the status is success
  if ( $_GET['status'] == 'success' )
  {
    // Set the success message
    $context['status'] = 'success';
  }
}

Timber::render('@pages/contact.twig', $context);