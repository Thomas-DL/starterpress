<?php

namespace Theme\Core\Controllers;

use Theme\Core\Controllers\Class\HandleContactForm;

class Controllers
{
    public function __construct()
    {
        new HandleContactForm();
    }
}