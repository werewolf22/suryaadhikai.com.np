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
        'github'       => 'https://github.com/werewolf22/gsenconsultancy',
        'demo'         => 'https://www.gsenconsultancy.com/',
        'overview'     => 'the consultancy owner was my friend and he wanted me to build a website for his consultancy institute as immediatelyas possible so, I made this website in like a couple of days.',
        'problem'      => 'the client just wanted online presence for his consultancy institute and he wanted to handle the enrollment and information for his clients through the website.',
        'solution'     => 'I searched for educational institute templates to work quickly and used emailing system to get student queries and client information to complete the project faster.',
        'architecture' => 'Just a simple PHP website with html, css and javascript.',
        'screenshots'  => [],
        'challenges'   => null,
        'lessons'      => 'To work fast you need to be smart and use the right tools and compromise where you can.',
        'future'       => 'I would rewrite everything in larave and react. This project was as minimalistic as possible and I did it in my free time outside of work.',
    ],
    [
        'id' => 'hms-property-management',
        'title' => 'Hotel Management System (HMS)',
        'summary' => 'A full-featured hotel property management system built with a custom PHP framework to streamline hotel operations, reservations, billing, accounting, and business reporting.',
        'thumbnail' => 'images/projects/hms-thumb.svg',
        'hero_image' => 'images/projects/hms-thumb.svg',
        'tech' => ['Core PHP', 'Custom PHP Framework', 'MySQL', 'JavaScript', 'HTML', 'CSS', 'AJAX'],
        'github' => null,
        'demo' => 'https://aaryatm.com/products/hotel-management-system',

        'overview'     => 'Developed a large-scale Hotel Management System for a hospitality software company to automate front-desk operations, room reservations, guest management, billing, accounting, and reporting. The application was built using a custom PHP framework and extensively optimized for complex SQL-based financial and operational reports. I worked across the full stack, implementing business logic, database queries, UI components, and reporting modules used by hotel staff and management.',

        'problem'      => 'Hotels often manage reservations, check-ins, room availability, billing, and accounting across disconnected systems or manual processes. This creates operational inefficiencies, reporting delays, billing errors, and poor visibility into revenue, occupancy, and financial performance. The goal was to build an integrated system that centralized hotel operations and generated accurate operational and accounting reports in real time.',

        'solution'     => 'Built a modular web-based Hotel Management System that integrated reservation management, room allocation, check-in/check-out workflows, guest records, invoicing, payment tracking, and accounting. Implemented role-based administrative modules, dynamic dashboards, and a robust reporting engine capable of generating occupancy, revenue, transaction, and accounting reports through optimized SQL queries. Developed reusable backend components within a custom PHP framework and created responsive interfaces using HTML, CSS, JavaScript, and AJAX.',

        'architecture' => 'The system was built using a custom MVC-style PHP framework with a MySQL relational database. Business logic was implemented in Core PHP, while the frontend used HTML, CSS, JavaScript, and AJAX for interactive workflows. The database was designed around hotel operational entities such as rooms, reservations, guests, invoices, payments, accounting ledgers, and reporting views. Significant effort went into query optimization, indexing strategies, and efficient joins for financial reporting. The application was deployed as a server-hosted web application for multi-user access within hotel operations.',

        'screenshots'  => [],

        'challenges'   => 'The most challenging aspect was building and optimizing complex reporting and accounting modules. Financial reports required aggregating large transactional datasets with multiple joins, filters, date ranges, payment states, and ledger calculations while maintaining acceptable performance. I optimized SQL queries, reduced redundant data access, introduced reusable reporting components, and carefully structured database relationships to improve report generation speed and accuracy.',

        'lessons'      => 'This project significantly strengthened my backend engineering skills. I gained hands-on experience designing large relational database schemas, writing complex SQL queries, optimizing query performance, implementing accounting-related business logic, structuring applications within a custom framework, and building production-grade web applications that support real business operations. It also taught me how to translate domain-specific business requirements into scalable software systems.',

        'future'       => 'If I were rebuilding the system today, I would migrate it to a modern framework such as Laravel, expose RESTful APIs for mobile and third-party integrations, add real-time notifications, implement automated backups and audit logging, introduce advanced analytics dashboards, and improve scalability through caching, background job processing, and containerized deployment infrastructure.',

    ],
    [
        'id' => 'tms-travel-management',
        'title' => 'Travel Management System (TMS)',
        'summary' => 'A production travel management system where I improved usability, fixed critical bugs, and enhanced operational workflows based on client requirements.',
        'thumbnail' => 'images/projects/tms-thumb.svg',
        'hero_image' => 'images/projects/tms-thumb.svg',
        'tech' => ['Core PHP', 'Custom PHP Framework', 'MySQL', 'JavaScript', 'HTML', 'CSS', 'AJAX'],
        'github' => null,
        'demo' => 'https://aaryatm.com/products/travel-management-system',

        'overview'     => 'Contributed to a production Travel Management System developed for travel agencies and tour operators. My work focused on maintaining and improving an existing large-scale application by fixing bugs, refining user experience, improving workflow efficiency, and implementing client-requested enhancements across booking, customer management, invoicing, and operational modules.',

        'problem'      => 'The system was already in active use by travel businesses, but users encountered workflow inefficiencies, usability issues, and bugs that affected daily operations. Client requirements evolved frequently, requiring continuous improvements to booking processes, data entry flows, reporting behavior, and administrative interfaces.',

        'solution'     => 'Worked within the existing codebase to identify and resolve production issues, improve UI and UX, optimize operational workflows, and implement client-driven enhancements. Updated forms, booking interfaces, administrative panels, validation logic, and reporting behavior to make the system more reliable and easier for travel agency staff to use. Ensured that changes integrated cleanly with the existing architecture and business logic.',

        'architecture' => 'The application used the same architecture as the Hotel Management System: a custom PHP framework with a MySQL relational database, HTML, CSS, JavaScript, and AJAX on the frontend. The system followed a modular server-rendered architecture with shared business components, role-based administration, and SQL-driven reporting. Development involved working within an established production architecture while preserving backward compatibility.',

        'screenshots'  => [],

        'challenges'   => 'The biggest challenge was implementing UX and workflow improvements without breaking existing functionality relied upon by active clients. Many modules were interconnected, so even small interface changes could affect booking, invoicing, reporting, or operational processes. I carefully traced application flows, tested dependent modules, and made incremental improvements to ensure stability in production.',

        'lessons'      => 'This project strengthened my ability to work effectively in a mature production codebase. I improved my debugging skills, learned how to analyze legacy PHP applications, understood the importance of backward compatibility, and gained experience translating client feedback into practical UX improvements and maintainable code changes.',

        'future'       => 'If revisiting the project, I would modernize the frontend, introduce reusable UI components, improve accessibility and responsive behavior, add automated testing for critical booking and invoicing workflows, and gradually migrate the application toward a modern framework architecture with API-based integrations.',

    ],
    [
        'id' => 'kataho-addressing-platform',
        'title' => 'Kataho — Digital Addressing & Emergency Response Platform',
        'summary' => 'A modern digital addressing and emergency response platform for Nepal, built with Laravel and REST APIs to support location-based identity, community safety, and emergency services.',
        'thumbnail' => 'images/projects/kataho-thumb.svg',
        'hero_image' => 'images/projects/kataho-thumb.svg',
        'tech' => ['Laravel 9', 'PHP 8.1', 'MariaDB', 'Vue.js', 'jQuery', 'AJAX', 'Firebase', 'REST API', 'Apache', 'Git', 'PHPUnit'],
        'github' => null,
        'demo' => 'https://kataho.app',

        'overview'     => 'As a Senior Web Developer, I worked on Kataho, a digital addressing and community safety platform designed for Nepal. The platform enables users to create and manage digital house addresses, generate customized house plates, protect belongings through address-linked tagging, receive neighborhood safety alerts, and connect with emergency response services during crises. My role involved backend architecture, API development, testing, deployment automation, performance optimization, and production infrastructure management.',

        'problem'      => 'Many locations in Nepal lack standardized addressing, making emergency response, deliveries, navigation, community coordination, and identity verification more difficult. The platform needed to provide a reliable digital addressing system while integrating emergency communication, community alerts, and location-based services into a single scalable application.',

        'solution'     => 'Developed and maintained Laravel-based backend services and RESTful APIs powering address management, user accounts, emergency workflows, notification systems, and third-party integrations. Collaborated with product managers to build scalable features, improved application reliability through automated testing, optimized database and API performance, strengthened security, managed staging and production deployments, implemented backup and recovery processes, and mentored junior team members during feature development.',

        'architecture' => 'The platform was built with Laravel 9 and PHP 8.1, using MariaDB as the primary database. The frontend combined Vue.js, jQuery, and AJAX for responsive user interactions. Firebase was integrated for notification and real-time communication features. The system exposed RESTful APIs for frontend and external integrations, used Git for version control, PHPUnit for unit and feature testing, Apache HTTP Server for deployment, and CI/CD pipelines for staging and production releases. I also managed backup automation, deployment workflows, and infrastructure reliability.',

        'screenshots'  => [],

        'challenges'   => 'One of the biggest challenges was maintaining reliability while continuously shipping new features in a production environment. The platform involved interconnected services such as addressing, notifications, emergency communication, and third-party integrations, where changes could affect multiple workflows. I addressed this by improving test coverage, strengthening deployment processes, implementing monitoring and backup procedures, and carefully validating API and database changes before release.',

        'lessons'      => 'This project strengthened my experience in building and maintaining production-grade Laravel applications. I deepened my understanding of REST API design, automated testing, CI/CD, deployment management, database reliability, security hardening, and performance optimization. It also enhanced my leadership and collaboration skills through mentoring interns, coordinating with product stakeholders, and balancing technical implementation with business priorities.',

        'future'       => 'Future improvements would include expanding real-time emergency communication features, introducing geospatial search and analytics, improving offline support for low-connectivity regions, adding observability with centralized logging and metrics, strengthening disaster recovery automation, and evolving the architecture toward containerized deployments and horizontally scalable infrastructure.',

    ],
];
