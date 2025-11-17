<?php

declare(strict_types=1);

namespace BlackCat\DevRel\Newsletter;

use InvalidArgumentException;

final class NewsletterIssue
{
    private string $id;
    private string $subject;
    private string $sentAt;
    private array $sections;

    private function __construct(string $id, string $subject, string $sentAt, array $sections)
    {
        $this->id = $id;
        $this->subject = $subject;
        $this->sentAt = $sentAt;
        $this->sections = $sections;
    }

    public static function fromArray(array $payload): self
    {
        foreach (['id', 'subject', 'sent_at'] as $field) {
            if (!isset($payload[$field])) {
                throw new InvalidArgumentException(\"Newsletter missing {$field}\");
            }
        }

        return new self(
            (string) $payload['id'],
            (string) $payload['subject'],
            (string) $payload['sent_at'],
            array_map(
                static fn ($section) => is_string($section) ? ['title' => $section] : $section,
                is_array($payload['sections'] ?? null) ? $payload['sections'] : []
            )
        );
    }

    public function id(): string { return $this->id; }
    public function subject(): string { return $this->subject; }
    public function sentAt(): string { return $this->sentAt; }
    public function sections(): array { return $this->sections; }
}
