<?php

namespace Theme\Core\Controllers\Class;

class HandleContactForm
{

    private $admin_email;
    private $template_path;

    public function __construct()
    {
        $this->admin_email = get_option('admin_email');
        $this->template_path = get_template_directory() . '/theme/templates/mails/';
        add_action( 'admin_post_nopriv_contact_form', [$this, 'handle_contact_form'] );
        add_action( 'admin_post_contact_form', [$this, 'handle_contact_form'] );
    }

    private function get_email_template($data)
    {
        // Assurez-vous que le fichier template existe
        $template_file = $this->template_path . 'contact.php';
        error_log('Template path: ' . $template_file);
        error_log('File exists: ' . (file_exists($template_file) ? 'yes' : 'no'));
        if (!file_exists($template_file)) {
            throw new \Exception('Email template not found');
        }

        error_log('Data received: ' . print_r($data, true));
        error_log('Template directory readable: ' . (is_readable($this->template_path) ? 'yes' : 'no'));

        // Extrait les variables pour les rendre disponibles dans le template
        extract($data);
        // Démarre la mise en mémoire tampon
        ob_start();
        // Inclut le template
        include $template_file;
        // Récupère le contenu et nettoie la mémoire tampon
        $template = ob_get_clean();
        return $template;
    }

    public function handle_contact_form()
    {
        // Vérifie si le formulaire a été soumis
        if (!isset($_POST['action']) || $_POST['action'] !== 'contact_form') {
            return;
        }

        // Vérifie le nonce
        if (!isset($_POST['contact_form_nonce']) || !wp_verify_nonce($_POST['contact_form_nonce'], 'submit_contact_form')) {
            return;
        }

        // Sanitize les données
        $data = [
            'fname' => sanitize_text_field($_POST['first-name']),
            'lname' => sanitize_text_field($_POST['last-name']),
            'email' => sanitize_email($_POST['email']),
            'phone' => sanitize_text_field($_POST['phone-number']),
            'message' => esc_textarea($_POST['message'])
        ];

        // Vérifie les champs requis
        if (empty($data['fname']) || empty($data['lname']) || empty($data['email']) || empty($data['phone']) || empty($data['message'])) {
            wp_redirect(home_url('/contact/?status=error'));
            exit;
        }

        try {
            // Prépare les en-têtes
            $headers = [
                'Content-Type: text/html; charset=UTF-8',
                'From: ' . $data['fname'] . ' ' . $data['lname'] . ' <' . $data['email'] . '>',
                'Reply-To: ' . $data['email']
            ];

            // Récupère le template HTML avec les données
            $body = $this->get_email_template($data);

            // Envoie l'email
            $sent = wp_mail(
                $this->admin_email,
                'Contact Form Submission',
                $body,
                $headers
            );

            if (!$sent) {
                throw new \Exception('Failed to send email');
            }

            wp_redirect(home_url('/contact/?status=success'));
            exit;

        } catch (\Exception $e) {
            error_log('Contact form error: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            wp_redirect(home_url('/contact/?status=error'));
            exit;
        }
    }
}