<?php

declare(strict_types=1);

namespace BlackCat\DevRel\Campaigns;

use InvalidArgumentException;

final class CampaignRegistry
{
    /**
     * @var array<string,CampaignDefinition>
     */
    private array $campaigns = [];

    /**
     * @param CampaignDefinition[] $campaigns
     */
    public function __construct(array $campaigns)
    {
        foreach ($campaigns as $campaign) {
            $this->campaigns[$campaign->id()] = $campaign;
        }
        ksort($this->campaigns);
    }

    /**
     * @return CampaignDefinition[]
     */
    public function all(): array
    {
        return array_values($this->campaigns);
    }

    public function get(string $id): CampaignDefinition
    {
        if (!isset($this->campaigns[$id])) {
            throw new InvalidArgumentException(\"Campaign {$id} not found\");
        }

        return $this->campaigns[$id];
    }
}
