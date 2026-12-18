<?php

return [

    'name' => 'JDJ 27',
    'diocese' => 'Archidiocèse de Gagnoa',

    // Préfixe du numéro de pèlerin : JDJ27-00001
    'pilgrim_prefix' => 'JDJ27-',

    // Montants en FCFA
    'registration_fee' => (int) env('JDJ_REGISTRATION_FEE', 0),
    'tshirt_price' => (int) env('JDJ_TSHIRT_PRICE', 0),

    // Tailles de T-shirt proposées
    'tshirt_sizes' => ['S', 'M', 'L', 'XL', 'XXL'],

    // Moyens de paiement (paiement mobile manuel avec preuve)
    'payment_methods' => [
        'orange_money' => [
            'label' => 'Orange Money',
            'number' => env('JDJ_ORANGE_MONEY_NUMBER'),
        ],
        'wave' => [
            'label' => 'Wave',
            'number' => env('JDJ_WAVE_NUMBER'),
        ],
        'mtn_money' => [
            'label' => 'MTN Money',
            'number' => env('JDJ_MTN_MONEY_NUMBER'),
        ],
    ],

    // WhatsApp Cloud API
    'whatsapp' => [
        'token' => env('WHATSAPP_TOKEN'),
        'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
    ],
];