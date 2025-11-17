<?php

declare(strict_types=1);

namespace BlackCat\DevRel\Campaigns;

use InvalidArgumentException;

final class CampaignDefinition
{
    private string $id;
    private string $name;
    private string $goal;
    private string $start;
    private string $end;
    private array $channels;
    private array $metrics;

    private function __construct(string $id, string $name, string $goal, string $start, string $end, array $channels, array $metrics)
    {
        $this->id = $id;
        $this->name = $name;
        $this->goal = $goal;
        $this->start = $start;
        $this->end = $end;
        $this->channels = $channels;
        $this->metrics = $metrics;
    }

    public static function fromArray(array $payload): self
    {
        foreach (['id', 'name', 'goal', 'start', 'end'] as $field) {
            if (!isset($payload[$field])) {
                throw new InvalidArgumentException(\"Campaign missing {$field}\");
            }
        }

        return new self(
            (string) $payload['id'],
            (string) $payload['name'],
            (string) $payload['goal'],
            (string) $payload['start'],
            (string) $payload['end'],
            array_map('strval', $payload['channels'] ?? []),
            is_array($payload['metrics'] ?? null) ? $payload['metrics'] : []
        );
    }

    public function id(): string { return $this->id; }
    public function name(): string { return $this->name; }
    public function goal(): string { return $this->goal; }
    public function start(): string { return $this->start; }
    public function end(): string { return $this->end; }
    public function channels(): array { return $this->channels; }
    public function metrics(): array { return $this->metrics; }
}
