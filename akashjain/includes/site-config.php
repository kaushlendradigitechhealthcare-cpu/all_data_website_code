<?php
/**
 * Central site settings used by the SEO <head>, the schema markup,
 * the sitemap and the floating chat widget.
 * EDIT THE VALUES BELOW ONCE - every page picks them up automatically.
 */
return [
    'site_url'      => 'https://YOURDOMAIN.com',      // no trailing slash
    'brand'         => 'NephroCare',
    'doctor'        => 'Dr. Akash Jain',
    'specialty'     => 'Nephrology',
    'city'          => '',                             // e.g. 'Ghaziabad' (used in schema only)
    'region'        => '',                             // e.g. 'Uttar Pradesh'
    'address'       => '',                             // full clinic address
    'phone'         => '+91 12345 6789',               // shown to visitors
    'phone_tel'     => '+911234567890',                // digits only, with country code
    'whatsapp'      => '911234567890',                 // country code + number, no + or spaces
    'email'         => 'info@domainname.com',
    'hours'         => 'Mon-Sat, 10:00 AM - 6:00 PM',
    'default_title' => 'Kidney Specialist | Dr. Akash Jain - NephroCare',
    'default_desc'  => 'NephroCare offers expert kidney care by nephrologist Dr. Akash Jain. Book your appointment today.',
    'social'        => [                               // full profile URLs (optional)
        // 'https://www.facebook.com/yourpage',
        // 'https://www.instagram.com/yourpage',
    ],
];
