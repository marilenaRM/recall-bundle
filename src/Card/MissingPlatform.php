<?php

declare(strict_types=1);

namespace MarilenaRM\RecallBundle\Card;

use Symfony\AI\Platform\Model;
use Symfony\AI\Platform\ModelCatalog\ModelCatalogInterface;
use Symfony\AI\Platform\PlatformInterface;
use Symfony\AI\Platform\Result\DeferredResult;

/**
 * Stands in for the configured platform when the application does not define it, so that the
 * container still compiles: reviewing a committed deck needs no platform, only writing cards does.
 */
final readonly class MissingPlatform implements PlatformInterface
{
    public function __construct(
        private string $serviceId,
    ) {
    }

    public function invoke(string|Model $model, array|string|object $input, array $options = []): DeferredResult
    {
        throw $this->exception();
    }

    public function getModelCatalog(): ModelCatalogInterface
    {
        throw $this->exception();
    }

    private function exception(): \LogicException
    {
        return new \LogicException(\sprintf(
            'Writing cards needs a Symfony AI platform, but there is no "%s" service. Configure a platform with symfony/ai-bundle, or set "marilena_rm_recall.platform" to the id of an existing one.',
            $this->serviceId,
        ));
    }
}
