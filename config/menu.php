<?php

return [
    'sidebar' => [
        [
            'menu_label' => 'Utama',
            'children' => [
                [
                    'title' => 'Dashboard',
                    'route' => 'dashboard',
                    'icon' => 'ti-layout-dashboard',
                ]
            ]
        ],
        [
            'menu_label' => 'International',
            'children' => [
                [
                    'title' => 'Import',
                    'icon' => 'ti-truck-return',
                    'children' => [
                        [
                            'title' => 'Flight & Manifest',
                            'active_pattern' => 'import.flight.*', 
                            'route_name' => 'import.flight.arrival', // Redirect to first child
                            'children' => [
                                ['title' => 'Input Flight Arrival', 'url' => '#', 'route_name' => 'import.flight.arrival'],
                                ['title' => 'Input Manifest Import', 'url' => '#', 'route_name' => 'import.flight.manifest'],
                            ]
                        ]
                    ]
                ],
                [
                    'title' => 'Eksport',
                    'icon' => 'ti-truck-delivery',
                    'children' => [
                        [
                            'title' => 'Booking & Acceptance',
                            'active_pattern' => 'eksport.booking.*',
                            'route_name' => 'eksport.booking.status', // Redirect to first child
                            'children' => [
                                ['title' => 'Input Booking Status MAWB / HAWB', 'url' => '#', 'route_name' => 'eksport.booking.status'],
                                ['title' => 'Acceptance Approval Export', 'url' => '#', 'route_name' => 'eksport.booking.acceptance'],
                                ['title' => 'Validasi Dokumen Export', 'url' => '#', 'route_name' => 'eksport.booking.validation'],
                            ]
                        ],
                        [
                            'title' => 'Weighing / BTB / CWP',
                            'url' => '#',
                            'route_name' => 'eksport.weighing', // No children, so this is a direct link
                        ]
                    ]
                ]
            ]
        ]
    ]
];
