<?php

declare(strict_types=1);

return [
    'blog' => [
        [
            'slug' => 'launch-blackcat-sync',
            'title' => 'Introducing BlackCat Sync',
            'author' => 'Jaina',
            'summary' => 'Deep dive into our modular DB sync engine and CDC triggers.',
            'published_at' => '2025-01-20T12:00:00+01:00',
            'tags' => ['database', 'sync', 'cdc'],
        ],
        [
            'slug' => 'security-hardening-guide',
            'title' => 'Security Hardening Guide 2025',
            'author' => 'Miro',
            'summary' => 'Best practices for crypto/auth separation and KMS strategies.',
            'published_at' => '2025-02-05T09:00:00+01:00',
            'tags' => ['security', 'crypto'],
        ],
    ],
    'campaigns' => [
        [
            'id' => 'marketplace-boost',
            'name' => 'Marketplace Component Boost',
            'goal' => 'Increase publish-ready marketplace components by 25%',
            'start' => '2025-03-01',
            'end' => '2025-04-30',
            'channels' => ['blog', 'newsletter', 'community'],
            'metrics' => [
                'target_components' => 50,
                'budget_points' => 100,
            ],
        ],
        [
            'id' => 'ai-installer-tour',
            'name' => 'AI Installer Roadshow',
            'goal' => 'Train premium GPT agents to assemble stacks autonomously.',
            'start' => '2025-05-01',
            'end' => '2025-06-15',
            'channels' => ['webinar', 'docs', 'social'],
            'metrics' => [
                'trained_agents' => 200,
            ],
        ],
    ],
    'newsletters' => [
        [
            'id' => 'nl-2025-02',
            'subject' => 'February Highlights: Sync, Crypto, Auth',
            'sent_at' => '2025-02-28',
            'sections' => [
                ['title' => 'Product updates', 'body' => 'CDC triggers, crypto stage 7, auth stage 3'],
                ['title' => 'Community spotlight', 'body' => '@vega launched a new module'],
            ],
        ],
    ],
];
