<?php

/*
| Daftar paket Finva. Satu sumber untuk halaman checkout, workspace, dan API bot.
| Harga dalam USD per bulan. annual = harga per bulan kalau dibayar tahunan.
*/

return [
    'free-trial' => [
        'name' => 'Free Trial',
        'monthly' => 0,
        'annual' => 0,
        'trial_days' => 7,
        'features' => [
            '7 days full workspace access',
            'Up to 30 receipts & voice entries',
            '1 connected Google Sheets workbook',
        ],
    ],
    'starter' => [
        'name' => 'Starter',
        'monthly' => 19,
        'annual' => 15,
        'features' => [
            'Up to 150 receipts & invoices / month',
            '1 connected Google Sheets workbook',
            'AI vendor, date & tax extraction',
            'Standard email support',
        ],
    ],
    'growth' => [
        'name' => 'Growth',
        'monthly' => 49,
        'annual' => 39,
        'popular' => true,
        'features' => [
            'Unlimited receipts & invoice capture',
            'Up to 5 Google Sheets & team members',
            'Chat & Telegram receipt submission bot',
            'Real-time monthly budget alerts',
        ],
    ],
    'scale' => [
        'name' => 'Scale',
        'monthly' => 129,
        'annual' => 99,
        'features' => [
            'Unlimited workspaces & team seats',
            'Multi-currency expense normalization',
            'Custom database & webhook integrations',
            'Dedicated onboarding & priority support',
        ],
    ],
];