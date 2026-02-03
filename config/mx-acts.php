<?php

/**
 * MX-Acts Configuration
 *
 * @package   b-ambitions/mx-acts
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

return [
    /*
    |--------------------------------------------------------------------------
    | PDF Settings
    |--------------------------------------------------------------------------
    */
    'pdf' => [
        'paper' => 'a4',
        'orientation' => 'portrait',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Keeper Organization
    |--------------------------------------------------------------------------
    */
    'default_keeper' => [
        'name' => env('MX_ACTS_KEEPER_NAME'),
        'inn' => env('MX_ACTS_KEEPER_INN'),
        'kpp' => env('MX_ACTS_KEEPER_KPP'),
        'address' => env('MX_ACTS_KEEPER_ADDRESS'),
        'okpo' => env('MX_ACTS_KEEPER_OKPO'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Storage Path
    |--------------------------------------------------------------------------
    */
    'storage_path' => storage_path('app/mx-acts'),

    /*
    |--------------------------------------------------------------------------
    | Date Format
    |--------------------------------------------------------------------------
    */
    'date_format' => 'd.m.Y',
];