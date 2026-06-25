<?php

return [
    'name' => 'Saraswati Hospital',

    // Contact Info
    'phone' => env('WEBSITE_PHONE', '8950177592'),
    'phone_link' => env('WEBSITE_PHONE_LINK', '+918950177592'),
    // WhatsApp number in international format, digits only (no +, spaces or dashes)
    'whatsapp' => env('WEBSITE_WHATSAPP', '917827596020'),
    'whatsapp_message' => env('WEBSITE_WHATSAPP_MESSAGE', 'Hello, I would like to book an appointment at Saraswati Hospital.'),
    'emergency_phone' => env('WEBSITE_PHONE', '8950177592'),
    'email' => 'hello@saraswatihospital.com',

    // Address
    'address_1' => env('WEBSITE_ADDRESS_1', 'Bypass Road,Near Kamani chowk'),
    'address_2' => env('WEBSITE_ADDRESS_2', 'Yamuna nagar (HR)-135001'),

    // Header Hours
    'hours_weekday' => env('WEBSITE_HOURS_WEEKDAY', '24 X 7'),
    'hours_weekend' => env('WEBSITE_HOURS_WEEKEND', 'Open All Days'),

    // Detailed Footer Hours
    'hours_mon_wed' => env('WEBSITE_HOURS_MON_WED', '9:00 AM - 8:00 PM'),
    'hours_thu' => env('WEBSITE_HOURS_THU', '9:00 AM - 8:00 PM'),
    'hours_fri' => env('WEBSITE_HOURS_FRI', '9:00 AM - 8:00 PM'),
    'hours_lunch' => env('WEBSITE_HOURS_LUNCH', '2:30 PM - 4:30 PM'),
    'hours_sat_sun' => env('WEBSITE_HOURS_SAT_SUN', 'Closed'),

    // Email
    'email' => env('WEBSITE_EMAIL', 'hello@saraswatihospitalynr.com'),

    // Social Media
    'facebook' => env('WEBSITE_FACEBOOK', '#'),
    'twitter' => env('WEBSITE_TWITTER', '#'),
    'instagram' => env('WEBSITE_INSTAGRAM', '#'),
    'linkedin' => env('WEBSITE_LINKEDIN', '#'),

];
