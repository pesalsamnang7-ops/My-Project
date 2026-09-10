<?php

/*
|--------------------------------------------------------------------------
| Portfolio content
|--------------------------------------------------------------------------
|
| EVERYTHING you see on the site is edited here. No HTML knowledge needed.
| Anything still marked  // TODO  needs a decision from you.
| After editing, just refresh the page.
|
| Content below is taken from your CV (Sept 2026).
|
*/

return [

    /*
    | -------------------------------------------------------------
    | Basic identity
    | -------------------------------------------------------------
    */
    'name'       => 'Pesal Samnang',
    'first_name' => 'Samnang',                     // used for the "Hi, I'm ..." greeting
    'initials'   => 'PS',                          // shown if the profile photo is missing
    'role'       => 'Flutter Mobile Developer',
    'company'    => 'Soft Creative',
    'tagline'    => 'I build and ship mobile apps in Flutter — delivery platforms, payment flows and school management systems, live on Google Play and the App Store.',
    'location'   => 'Phnom Penh, Cambodia',
    'available'  => true,                          // shows the green "Available for work" pill
    'photo'      => 'images/myprofile.jpg',

    /*
    | The line that types itself out under your name in the hero.
    */
    'typed' => [
        'Flutter Mobile Developer',
        'Flutter & Dart',
        'REST API integration',
        'Live on Google Play & the App Store',
    ],

    /*
    | Short paragraphs for the About section. Add or remove freely.
    */
    'about' => [
        'I am a Flutter Mobile Developer at Soft Creative, where I started as an intern and was promoted to full-time. I build and maintain mobile applications using Flutter and Dart.',
        'My work covers delivery applications with booking, tracking and barcode scanning, payment integration with ABA PayWay, and school management apps used daily by students, parents and staff.',
        'I am comfortable integrating REST APIs and third-party services, working through testing with a team, and taking a release all the way to Google Play and the App Store.',
        'Alongside this I am a fourth-year Information Technology student at the University of Cambodia.',
    ],

    /*
    | Quick stats strip under the hero. Keep to 3 or 4 items.
    */
    'stats' => [
        ['value' => '6',   'label' => 'Apps delivered'],
        ['value' => '2',   'label' => 'App stores'],
        ['value' => '2+',  'label' => 'Years with Flutter'],
        ['value' => '4th', 'label' => 'Year IT student'],
    ],

    /*
    | -------------------------------------------------------------
    | Contact + social links
    | -------------------------------------------------------------
    | Leave a value as null to hide that link entirely.
    */
    'contact' => [
        'email'  => 'pesalsamnang7@gmail.com',
        'phone'  => '096 3163 682',
        'resume' => null,   // TODO put your CV PDF in public/files/ then set e.g. 'files/pesal-samnang-cv.pdf'
    ],

    /*
    | -------------------------------------------------------------
    | Social links
    | -------------------------------------------------------------
    | Shown as icon buttons in the hero and the footer, in this order.
    | Delete an entry to remove it. To add one (e.g. GitHub), copy a line
    | and drop a matching icon into public/images/social/.
    |
    | 'handle' is what shows on the contact card, if 'card' is true.
    */
    'social' => [
        [
            'name'   => 'Telegram',
            'handle' => '@Somnangpesal',
            'url'    => 'https://t.me/Somnangpesal',
            'icon'   => 'images/social/telegram.png',
            'card'   => true,     // also show as a card in the Contact section
        ],
        [
            'name'   => 'LinkedIn',
            'handle' => 'samnang-pesal',
            'url'    => 'https://linkedin.com/in/samnang-pesal-4373183a6',
            'icon'   => 'images/social/linkedin.png',
            'card'   => false,
        ],
        [
            'name'   => 'Facebook',
            'handle' => 'Samnang Pesal',
            'url'    => 'https://facebook.com/share/1HXTBVbFom?mibextid=wwXIfr',
            'icon'   => 'images/social/facebook.png',
            'card'   => false,
        ],
    ],

    /*
    | -------------------------------------------------------------
    | Skills
    | -------------------------------------------------------------
    */
    'skills' => [
        'Mobile' => ['Flutter', 'Dart', 'GetX', 'Provider', 'Mobile Scanner (Barcode)', 'Google Maps'],
        'Backend & Data' => ['REST API Integration', 'Firebase / Firestore', 'SQL Server', 'ABA PayWay'],
        'Languages & Tools' => ['C#', 'Java', 'Git', 'GitHub', 'GitLab'],
    ],

    /*
    | Spoken languages. Set to [] to hide.
    */
    'languages' => [
        ['name' => 'Khmer',   'level' => 'Full professional proficiency'],
        ['name' => 'English', 'level' => 'Professional working proficiency'],
    ],

    /*
    | -------------------------------------------------------------
    | Projects
    | -------------------------------------------------------------
    | 'kind'      'owned' -> apps you built    |  'team' -> apps you contributed to
    | 'featured'  true    -> large card with the logo panel
    |             false   -> compact card in the grid below
    | 'logo'      path under public/ -- omit or leave null to show a monogram
    | 'accent'    hex colour that tints the card
    | 'links'     'playstore' / 'appstore' / 'website' -- null hides the button
    */
    'projects' => [

        [
            'kind'        => 'owned',
            'featured'    => true,
            'name'        => 'ATB Hub',
            'short'       => 'ATB',
            'category'    => 'Delivery',
            'logo'        => 'images/projects/atb-hub.png',
            'accent'      => '#1f9d55',
            'year'        => '2025',
            'summary'     => 'A delivery application built in Flutter for Angkor Thom Book Center, covering booking, live delivery tracking, and barcode scanning with validation.',
            'work'        => [
                'Developed the delivery application in Flutter.',
                'Implemented booking, delivery tracking, and barcode scanning with validation.',
                'Integrated REST APIs and worked with the team through testing and deployment.',
                'Released to Google Play and the App Store.',
            ],
            'stack'       => ['Flutter', 'Dart', 'REST API', 'Mobile Scanner'],
            'links'       => [
                'playstore' => 'https://play.google.com/store/apps/details?id=com.kh.angkorthom',
                'appstore'  => 'https://apps.apple.com/kh/app/atb-hub/id6791481393',
                'website'   => null,
            ],
        ],

        [
            'kind'        => 'owned',
            'featured'    => true,
            'name'        => 'H Express',
            'short'       => 'H',
            'category'    => 'Delivery',
            'logo'        => 'images/projects/h-express.png',
            'accent'      => '#f2b90c',
            'year'        => '2025',                            // TODO
            // TODO H Express is not named on your CV -- tell me what it is and I'll
            //      rewrite this properly. Placeholder text based on the logo only.
            'summary'     => 'A fast delivery application — customers book a delivery and follow it from pickup through to the door.',
            'work'        => [
                'Developed the delivery application in Flutter.',
                'Implemented the booking flow and delivery status tracking.',
                'Integrated REST APIs and third-party services.',
                'Released to Google Play and the App Store.',
            ],
            'stack'       => ['Flutter', 'Dart', 'REST API'],
            'links'       => [
                'playstore' => null,   // TODO
                'appstore'  => null,   // TODO
                'website'   => null,
            ],
        ],

        [
            'kind'        => 'owned',
            'featured'    => false,
            'name'        => 'ABA PayWay Delivery',
            'short'       => 'ABA',
            'category'    => 'Delivery · Payments',
            'logo'        => null,
            'accent'      => '#0b57d0',
            'year'        => '2025',
            'summary'     => 'A delivery application with ABA PayWay payment integration, built for the Camping Zone project.',
            'work'        => [
                'Developed the delivery application with ABA PayWay integration.',
                'Implemented delivery and payment related features.',
                'Worked on API integration and application testing.',
            ],
            'stack'       => ['Flutter', 'Dart', 'ABA PayWay', 'REST API'],
            'links'       => ['playstore' => null, 'appstore' => null, 'website' => null],
        ],

        [
            'kind'        => 'owned',
            'featured'    => false,
            'name'        => 'Mechanic App',
            'short'       => 'MA',
            'category'    => 'Service Management',
            'logo'        => null,
            'accent'      => '#7c3aed',
            'year'        => '2025',
            'summary'     => 'A mobile application for mechanic and service management.',
            'work'        => [
                'Developed mobile features for mechanic and service management.',
                'Implemented API-based data handling and the user interfaces.',
            ],
            'stack'       => ['Flutter', 'Dart', 'REST API'],
            'links'       => ['playstore' => null, 'appstore' => null, 'website' => null],
        ],

        [
            'kind'        => 'team',
            'featured'    => false,
            'name'        => 'CIAC School',
            'short'       => 'CIAC',
            'category'    => 'School Management',
            'logo'        => 'images/projects/ciac-school.png',
            'accent'      => '#e02b2b',
            'year'        => '2025',
            'role'        => 'Team Contributor',
            'summary'     => 'The school management app for Canadian International Academy Cambodia, used by students, parents and staff.',
            'work'        => [
                'Worked with the team to maintain and improve the school management app.',
                'Fixed bugs and added new features based on user requirements.',
            ],
            'stack'       => ['Flutter', 'Dart', 'REST API'],
            'links'       => ['playstore' => null, 'appstore' => null, 'website' => null],
        ],

        [
            'kind'        => 'team',
            'featured'    => false,
            'name'        => 'IIS School',
            'short'       => 'iiS',
            'category'    => 'School Management',
            'logo'        => 'images/projects/iis-school.png',
            'accent'      => '#22a03a',
            'year'        => '2025',
            'role'        => 'Team Contributor',
            'summary'     => 'A school management app maintained alongside the team, serving students, parents and staff day to day.',
            'work'        => [
                'Worked with the team to maintain and improve the school management app.',
                'Fixed bugs and added new features based on user requirements.',
            ],
            'stack'       => ['Flutter', 'Dart', 'REST API'],
            'links'       => ['playstore' => null, 'appstore' => null, 'website' => null],
        ],

    ],

    /*
    | -------------------------------------------------------------
    | Experience timeline  (set to [] to hide)
    | -------------------------------------------------------------
    */
    'experience' => [
        [
            'period'  => '2025 — Present',
            'title'   => 'Flutter Mobile Developer',
            'org'     => 'Soft Creative',
            'detail'  => 'Started as a Flutter Mobile Developer intern and was promoted to full-time. I build and maintain mobile applications in Flutter and Dart, integrate REST APIs and third-party services, and deploy releases to Google Play and the App Store. I also work with the team to fix bugs and improve application performance.',
        ],
    ],

    /*
    | -------------------------------------------------------------
    | Education  (set to [] to hide)
    | -------------------------------------------------------------
    */
    'education' => [
        [
            'period'  => '2023 — Present',
            'title'   => 'BSc Information Technology',
            'org'     => 'University of Cambodia',
            'detail'  => 'Fourth-year student.',
        ],
        [
            'period'  => '2023 — 2025',
            'title'   => 'Flutter / Mobile Development Course',
            'org'     => 'ETEC Center',
            'detail'  => 'Completed.',
        ],
    ],

];
