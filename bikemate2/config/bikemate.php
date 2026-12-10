<?php
// Site-wide details and image paths (relative to /public). Edit here, not in the views.
return [
    'name'     => 'BikeMate',
    'tagline'  => 'Buy, sell and rent motorcycles with confidence across Bangladesh.',
    'phone'    => '+880 1729836059',
    'whatsapp' => '8801766053081',   // digits only, with country code
    'email'    => 'hello@bikemate.test',
    'address'  => 'Zindabazar, Sylhet, Bangladesh',
    'social'   => ['facebook' => '#', 'instagram' => '#', 'youtube' => '#'],
    'socials' => [
        ['label' => 'Facebook', 'url' => '#'],
        ['label' => 'Instagram', 'url' => '#'],
        ['label' => 'YouTube', 'url' => '#'],
    ],
    'contact' => [
        'address' => 'Zindabazar, Sylhet, Bangladesh',
        'phone' => '+880 1729836059',
        'email' => 'hello@bikemate.test',
        'hours' => 'Daily, 8:00 AM - 10:00 PM',
        'whatsapp' => '8801766053081', // digits only, with country code
    ],

    // Task 4: new listings need admin approval. Set to false to publish them instantly.
    'moderation' => true,
    'max_images' => 5,

    'brands' => [
        'Royal Enfield',
        'Yamaha',
        'Honda',
        'Suzuki',
        'Kawasaki',
        'Bajaj',
        'TVS',
    ],

    'steps' => [
        ['icon' => 'search', 'title' => 'Choose a Bike', 'text' => 'Browse available motorcycles and compare options.'],
        ['icon' => 'calendar', 'title' => 'Select Dates', 'text' => 'Choose the pickup and return dates that suit you.'],
        ['icon' => 'clipboard', 'title' => 'Verify Details', 'text' => 'Confirm the bike, pricing and rental requirements.'],
        ['icon' => 'bike', 'title' => 'Start Riding', 'text' => 'Collect your inspected bike and enjoy the ride.'],
    ],

    'slides' => [
        ['kicker' => 'Premium Rentals', 'title' => 'Explore inspected bikes for every ride.', 'cta' => 'Rent a Bike', 'route' => 'rent', 'image' => 'images/rental.png'],
        ['kicker' => 'Trusted Marketplace', 'title' => 'Find your next motorcycle with confidence.', 'cta' => 'Buy a Bike', 'route' => 'buy', 'image' => 'images/showroom.png'],
        ['kicker' => 'Sell with Ease', 'title' => 'Reach riders looking for their next bike.', 'cta' => 'Sell a Bike', 'route' => 'sell', 'image' => 'images/ease.png'],
    ],

    'faqs' => [
        ['q' => 'What documents are required to rent?', 'a' => 'A valid driving licence and government-issued identification are normally required.'],
        ['q' => 'Are the bikes inspected?', 'a' => 'Listings marked as premium are reviewed and inspected before they are made available.'],
        ['q' => 'Can I buy a bike through BikeMate?', 'a' => 'Yes. Browse active sale listings and contact the seller through the listing page.'],
    ],

    // Downloaded images. If a file is missing the section shows a plain coffee-colored background.
    'images' => [
        'hero'  => 'images/hero-bg.jpg',   // dark background with the bike on the right
        'promo' => 'images/promo-bg.jpg',  // optional: banner background (falls back to the hero image)
        'app'   => 'images/app-promo.jpg', // optional: "coming soon" banner on the right
    ],
];
