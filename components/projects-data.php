<?php
/**
 * Single source of truth for every project. The carousel card, the
 * individual project page, and the prev/next footer nav are all
 * generated from this array — add a project by adding an entry here.
 *
 * NOTE: thumbnails/hero images currently point at generated
 * placeholder SVGs in images/projects/. Swap them for real
 * screenshots, and replace the bracketed placeholder text below with
 * real project details, when you have them.
 */
return [
    [
        'id'           => 'gsen-consultancy',
        'title'        => 'GSEN Consultancy Website',
        'summary'      => "A consulting institute's public website built to handle enrollment and information for real clients.",
        'thumbnail'    => 'images/projects/gsen-thumb.svg',
        'hero_image'   => 'images/projects/gsen-thumb.svg',
        'tech'         => ['PHP', 'MySQL', 'JavaScript', 'HTML', 'CSS'],
        'github'       => null,
        'demo'         => 'https://www.gsenconsultancy.com/',
        'overview'     => '[Add a short overview of what GSEN Consultancy needed and what you delivered.]',
        'problem'      => '[Describe the core problem or business need this project addressed.]',
        'solution'     => '[Describe the approach you took and why.]',
        'architecture' => '[Outline the stack and how the pieces fit together — e.g. PHP backend, MySQL storage, deployment setup.]',
        'screenshots'  => [],
        'challenges'   => '[What was the trickiest part, and how did you solve it?]',
        'lessons'      => '[What did you learn from building this?]',
        'future'       => '[What would you add or improve next?]',
    ],
    [
        'id'           => 'hms-property-management',
        'title'        => 'HMS — Property Management System',
        'summary'      => 'A large-scale property management system built to drive business growth and operational efficiency.',
        'thumbnail'    => 'images/projects/hms-thumb.svg',
        'hero_image'   => 'images/projects/hms-thumb.svg',
        'tech'         => ['PHP', 'Laravel', 'MySQL', 'JavaScript'],
        'github'       => null,
        'demo'         => null,
        'overview'     => '[This project is referenced in the About section as a large-scale property management system — add specifics here.]',
        'problem'      => '[Describe the operational problem HMS was built to solve.]',
        'solution'     => '[Describe the system you designed and built.]',
        'architecture' => '[Outline the stack, database design, and hosting setup.]',
        'screenshots'  => [],
        'challenges'   => '[What was the trickiest part, and how did you solve it?]',
        'lessons'      => '[What did you learn from building this?]',
        'future'       => '[What would you add or improve next?]',
    ],
    [
        'id'           => 'tms-travel-management',
        'title'        => 'TMS — Travel Management System',
        'summary'      => 'A large-scale travel management system built alongside HMS to support business operations.',
        'thumbnail'    => 'images/projects/tms-thumb.svg',
        'hero_image'   => 'images/projects/tms-thumb.svg',
        'tech'         => ['PHP', 'Laravel', 'MySQL', 'JavaScript'],
        'github'       => null,
        'demo'         => null,
        'overview'     => '[This project is referenced in the About section as a travel management system — add specifics here.]',
        'problem'      => '[Describe the operational problem TMS was built to solve.]',
        'solution'     => '[Describe the system you designed and built.]',
        'architecture' => '[Outline the stack, database design, and hosting setup.]',
        'screenshots'  => [],
        'challenges'   => '[What was the trickiest part, and how did you solve it?]',
        'lessons'      => '[What did you learn from building this?]',
        'future'       => '[What would you add or improve next?]',
    ],
];
