<?php

declare(strict_types=1);

namespace BlackCat\DevRel\Config;

use BlackCat\DevRel\Blog\BlogPost;
use BlackCat\DevRel\Blog\BlogRepository;
use BlackCat\DevRel\Campaigns\CampaignDefinition;
use BlackCat\DevRel\Campaigns\CampaignRegistry;
use BlackCat\DevRel\Newsletter\NewsletterArchive;
use BlackCat\DevRel\Newsletter\NewsletterIssue;
use InvalidArgumentException;

final class DevRelConfig
{
    private BlogRepository $blogRepository;
    private CampaignRegistry $campaignRegistry;
    private NewsletterArchive $newsletterArchive;

    private function __construct(BlogRepository $blogRepository, CampaignRegistry $campaignRegistry, NewsletterArchive $newsletterArchive)
    {
        $this->blogRepository = $blogRepository;
        $this->campaignRegistry = $campaignRegistry;
        $this->newsletterArchive = $newsletterArchive;
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException(\"DevRel config not found: {$path}\");
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $data = match ($ext) {
            'json' => json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR),
            'php' => require $path,
            'yaml', 'yml' => self::parseYaml($path),
            default => throw new InvalidArgumentException(\"Unsupported config format: {$path}\"),
        };

        if (!is_array($data)) {
            throw new InvalidArgumentException(\"DevRel config must be array: {$path}\");
        }

        return self::fromArray($data);
    }

    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $posts = array_map(static fn (array $row) => BlogPost::fromArray($row), $data['blog'] ?? []);
        $campaigns = array_map(static fn (array $row) => CampaignDefinition::fromArray($row), $data['campaigns'] ?? []);
        $issues = array_map(static fn (array $row) => NewsletterIssue::fromArray($row), $data['newsletters'] ?? []);

        return new self(
            new BlogRepository($posts),
            new CampaignRegistry($campaigns),
            new NewsletterArchive($issues)
        );
    }

    public function blog(): BlogRepository { return $this->blogRepository; }
    public function campaigns(): CampaignRegistry { return $this->campaignRegistry; }
    public function newsletters(): NewsletterArchive { return $this->newsletterArchive; }

    private static function parseYaml(string $path): array
    {
        if (!function_exists('yaml_parse_file')) {
            throw new InvalidArgumentException('yaml extension is required to parse configuration');
        }

        $parsed = yaml_parse_file($path);
        if (!is_array($parsed)) {
            throw new InvalidArgumentException(\"Invalid YAML in {$path}\");
        }

        return $parsed;
    }
}
