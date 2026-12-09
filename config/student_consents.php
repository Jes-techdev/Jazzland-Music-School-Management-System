<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Consent Types
    |--------------------------------------------------------------------------
    */

    'types' => [

        'student_account' => [
            'label' => 'Student account creation and portal access',
            'description' => 'Permission for the student to have a personal login account and access the student portal.',
        ],

        'photo_video' => [
            'label' => 'Photography and video recording',
            'description' => 'Permission for the school to photograph or record the student during lessons, events and performances.',
        ],

        'media_publication' => [
            'label' => 'Publication and publicity',
            'description' => 'Permission for the school to publish approved student photographs, videos, performances or achievements.',
        ],

        'optional_communications' => [
            'label' => 'Optional electronic communications',
            'description' => 'Permission to receive optional school communications through selected electronic channels.',
        ],

        'external_platforms' => [
            'label' => 'Third-party learning platforms',
            'description' => 'Permission, where required, to use external digital platforms for learning activities.',
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Consent Decision Statuses
    |--------------------------------------------------------------------------
    */

    'statuses' => [
        'granted' => 'Granted',
        'declined' => 'Declined',
    ],

    /*
    |--------------------------------------------------------------------------
    | Consent Recording Methods
    |--------------------------------------------------------------------------
    */

    'methods' => [
        'parent_portal' => 'Parent Portal',
        'student_portal' => 'Student Portal',
        'paper_form' => 'Paper Form',
        'in_person' => 'In Person',
    ],

];