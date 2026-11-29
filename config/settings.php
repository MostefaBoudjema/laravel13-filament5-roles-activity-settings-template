<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Module Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure the various settings used by the module system.
    | These values serve as defaults and can be overridden from the settings
    | table at runtime (see AppServiceProvider).
    |
    */

    'manager' => env('MODULE_MANAGER', 'Le Directeur'), 
    'manager_ar' => env('MODULE_MANAGER_AR', 'المسير'),

    'manager_title' => 'LE DIRECTEUR',

    'ministry_header' => [
        'country' => 'الجمهورية الجزائرية الديمقراطية الشعبية',
        'ministry' => 'وزارة التربية الوطنية',
        'country_fr' => 'RÉPUBLIQUE ALGÉRIENNE DEMOCRATIQUE ET POPULAIRE',
        'ministry_fr' => "MINISTÈRE DE L'EDUCATION NATIONALE",
    ],



];
