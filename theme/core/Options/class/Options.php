<?php

namespace Theme\Core\Options\Class;

abstract class Options
{
    protected $options;
    private $json;

    public function __construct()
    {
        $this->options = $this->load_options();
        $this->register_hooks();
    }

    /**
     * Charger les options depuis un fichier JSON.
     */
    protected function load_options()
    {
        $json_path = get_template_directory() . '/theme/core/Options/json/options-pages.json';

        if (!file_exists($json_path)) {
            error_log('Fichier JSON introuvable : ' . $json_path);
            return [];
        }

        $this->json = file_get_contents($json_path);
        $options = json_decode($this->json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log('Erreur de parsing JSON : ' . json_last_error_msg());
            return [];
        }

        return $options;
    }

    /**
     * Méthode que les classes enfants doivent implémenter
     */
    abstract protected function register_hooks();
}