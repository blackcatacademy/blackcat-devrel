<?php

declare(strict_types=1);

namespace BlackCat\DevRel\Newsletter;

use InvalidArgumentException;

final class NewsletterArchive
{
    /**
     * @var array<string,NewsletterIssue>
     */
    private array $issues = [];

    /**
     * @param NewsletterIssue[] $issues
     */
    public function __construct(array $issues)
    {
        foreach ($issues as $issue) {
            $this->issues[$issue->id()] = $issue;
        }
        ksort($this->issues);
        $this->issues = array_reverse($this->issues, true);
    }

    /**
     * @return NewsletterIssue[]
     */
    public function all(): array
    {
        return array_values($this->issues);
    }

    public function latest(int $limit = 3): array
    {
        return array_slice($this->all(), 0, $limit);
    }

    public function get(string $id): NewsletterIssue
    {
        if (!isset($this->issues[$id])) {
            throw new InvalidArgumentException(\"Newsletter {$id} not found\");
        }

        return $this->issues[$id];
    }
}
