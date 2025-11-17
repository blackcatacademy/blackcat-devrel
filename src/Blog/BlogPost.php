<?php

declare(strict_types=1);

namespace BlackCat\DevRel\Blog;

use DateTimeImmutable;
use InvalidArgumentException;

final class BlogPost
{
    private string $slug;
    private string $title;
    private string $author;
    private string $summary;
    private string $publishedAt;
    private array $tags;

    private function __construct(string $slug, string $title, string $author, string $summary, string $publishedAt, array $tags)
    {
        $this->slug = $slug;
        $this->title = $title;
        $this->author = $author;
        $this->summary = $summary;
        $this->publishedAt = $publishedAt;
        $this->tags = $tags;
    }

    public static function fromArray(array $data): self
    {
        foreach (['slug', 'title', 'author', 'summary', 'published_at'] as $field) {
            if (!isset($data[$field])) {
                throw new InvalidArgumentException(\"Blog post missing {$field}\");
            }
        }

        return new self(
            (string) $data['slug'],
            (string) $data['title'],
            (string) $data['author'],
            (string) $data['summary'],
            self::normalizeDate($data['published_at']),
            array_map('strval', $data['tags'] ?? [])
        );
    }

    public function slug(): string { return $this->slug; }
    public function title(): string { return $this->title; }
    public function author(): string { return $this->author; }
    public function summary(): string { return $this->summary; }
    public function publishedAt(): string { return $this->publishedAt; }
    public function tags(): array { return $this->tags; }

    private static function normalizeDate(string $value): string
    {
        $dt = DateTimeImmutable::createFromFormat(DateTimeImmutable::ATOM, $value);
        if ($dt !== false) {
            return $dt->format(DateTimeImmutable::ATOM);
        }
        $timestamp = strtotime($value);
        if ($timestamp === false) {
            throw new InvalidArgumentException(\"Invalid published_at date: {$value}\");
        }
        return date(DateTimeImmutable::ATOM, $timestamp);
    }
}
