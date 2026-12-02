<?php

return [
    'title'       => config('app.name') . ' – Boutique Stay in Kintamani, Bali',
    'description' => 'Stay at ' . config('app.name') . ' in Kintamani, Bali. Comfortable rooms, on-site dining, cool mountain air, and easy access to Mount Batur and Lake Batur. Book direct for the best rate.',
    'keyword'     => 'hima by menzel, hima by menzel kintamani, hotel kintamani, kintamani accommodation, hotel near mount batur, hotel di kintamani',

    'og-title'        => config('app.name') . ' – Kintamani, Bali',
    'og-description'  => 'Boutique stay in Kintamani, Bali with comfortable rooms and an on-site restaurant, close to Mount Batur and Lake Batur. Book direct for the best rate.',
    'og-site-name'    => config('app.site_name') ?: config('app.name'),
    'og-type'         => 'website',
    'og-latitude'     => '',
    'og-longitude'    => '',
    'og-locality'     => 'Kintamani',
    'og-region'       => 'Bali',
    'og-postal-code'  => '',
    'og-country-name' => 'Indonesia',

    'google_site_verification' => '',

    'pages' => [
        'home' => [
            'title'       => ':site – Boutique Stay in Kintamani, Bali',
            'description' => 'Stay at :site in Kintamani, Bali. Comfortable rooms, on-site dining, and a cool highland setting near Mount Batur and Lake Batur. Book direct for the best rate.',
            'keyword'     => 'hima by menzel, hima by menzel kintamani, hotel kintamani, hotel near mount batur, hotel di kintamani',
        ],
        'about-us' => [
            'title'       => 'About Us',
            'description' => 'Get to know :site, a boutique stay in Kintamani, Bali. Discover our story, our approach to hospitality, and what makes a stay in the Batur highlands special.',
            'keyword'     => 'about hima by menzel, hima by menzel kintamani, boutique hotel kintamani',
        ],
        'accommodation' => [
            'title'       => 'Rooms & Accommodation',
            'description' => 'Explore the rooms at :site in Kintamani, Bali. Find the room that suits your stay and book direct for the best rate.',
            'keyword'     => 'rooms kintamani, accommodation kintamani, hima by menzel rooms, where to stay in kintamani',
        ],
        'restaurant' => [
            'title'       => 'Restaurant',
            'description' => 'Dine at :site in Kintamani, Bali. Enjoy fresh, thoughtfully prepared dishes in a relaxed highland setting for breakfast, lunch, and dinner.',
            'keyword'     => 'restaurant kintamani, hotel restaurant kintamani, hima by menzel restaurant, dining kintamani',
        ],
        'experience' => [
            'title'       => 'Experiences',
            'description' => 'Discover experiences near :site in Kintamani, Bali. From Mount Batur sunrise treks to Lake Batur and local village culture, make the most of your stay.',
            'keyword'     => 'things to do kintamani, mount batur sunrise trek, lake batur, kintamani activities, hima by menzel experience',
        ],
        'gallery' => [
            'title'       => 'Photo Gallery',
            'description' => 'Browse photos of rooms, dining, and surroundings at :site in Kintamani, Bali.',
            'keyword'     => 'hima by menzel gallery, hotel kintamani photos, kintamani hotel gallery',
        ],
        'contact-us' => [
            'title'       => 'Contact Us',
            'description' => 'Contact :site in Kintamani, Bali for reservations and enquiries. Call, WhatsApp, email, or send us a message.',
            'keyword'     => 'contact hima by menzel, hotel kintamani contact, book hotel kintamani',
        ],
    ],
];