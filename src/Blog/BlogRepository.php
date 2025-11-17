<?php

declare(strict_types=1);

namespace BlackCat\DevRel\Blog;

use InvalidArgumentException;

final class BlogRepository
{
    /**
     * @var BlogPost[]
     */
    private array $posts;

    /**
     * @param BlogPost[] $posts
     */
    public function __construct(array $posts)
    {
        $this->posts = $posts;
        usort($this->posts, static fn (BlogPost $a, BlogPost $b) => strcmp($b->publishedAt(), $a->publishedAt()));
    }

    /**
     * @return BlogPost[]
     */
    public function all(): array
    {
        return $this->posts;
    }

    public function recent(int $limit = 5): array
    {
        return array_slice($this->posts, 0, $limit);
    }

    public function get(string $slug): BlogPost
    {
        foreach ($this->posts as $post) {
            if ($post->slug() === $slug) {
                return $post;
            }
        }

        throw new InvalidArgumentException(\"Blog post {$slug} not found\");
    }
}
