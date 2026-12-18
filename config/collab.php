<?php

/*
|--------------------------------------------------------------------------
| Collaboration Settings
|--------------------------------------------------------------------------
|
| Admin WhatsApp numbers jahan user ki collaboration request directly
| jayegi. Numbers international format mein likhein (digits only,
| country code ke sath, bina + ke).
|
| Example: ['923001234567', '923214567890']
|
| .env se override karne ke liye:
| COLLAB_WHATSAPP_NUMBERS=923001234567,923214567890
|
*/

return [
    'whatsapp_numbers' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('COLLAB_WHATSAPP_NUMBERS', '923001234567'))
    ))),
];
