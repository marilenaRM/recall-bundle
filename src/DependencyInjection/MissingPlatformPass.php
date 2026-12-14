<?php

declare(strict_types=1);

namespace MarilenaRM\RecallBundle\DependencyInjection;

use MarilenaRM\RecallBundle\Card\MissingPlatform;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Exception\ServiceNotFoundException;
use Symfony\Component\DependencyInjection\Reference;

/**
 * Replaces the configured platform with a MissingPlatform when no such service exists.
 */
final class MissingPlatformPass implements CompilerPassInterface
{
    private const array CONSUMERS = ['marilena_rm_recall.card_generator', 'marilena_rm_recall.duplicate_finder'];

    public function process(ContainerBuilder $container): void
    {
        foreach (self::CONSUMERS as $id) {
            if (!$container->hasDefinition($id)) {
                continue;
            }

            $definition = $container->getDefinition($id);
            $platform = $definition->getArgument(0);

            if ($platform instanceof Reference && !self::exists($container, (string) $platform)) {
                $definition->replaceArgument(0, new Definition(MissingPlatform::class, [(string) $platform]));
            }
        }
    }

    /**
     * Unlike has(), also catches an alias whose target does not exist.
     */
    private static function exists(ContainerBuilder $container, string $id): bool
    {
        try {
            $container->findDefinition($id);

            return true;
        } catch (ServiceNotFoundException) {
            return false;
        }
    }
}
