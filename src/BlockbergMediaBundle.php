<?php

/**
 * This file is part of Blockberg Media.
 *
 * @copyright 2026 Shareable.Studio
 * @author    Yang <yang@shareable.studio>
 * @link      https://blockberg.dev
 * @license   MIT (see LICENSE)
 */

declare(strict_types=1);

namespace Blockberg\Media\Symfony;

use Blockberg\Media\Floe\Floe;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

/**
 * The library as a service and a controller. The application imports the route:
 * `blockberg_media: { resource: '@BlockbergMediaBundle/config/routes.php' }`.
 */
final class BlockbergMediaBundle extends AbstractBundle
{
    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->scalarNode('folder')
                    ->info('The folder with the files.')
                    ->defaultValue('%kernel.project_dir%/public/uploads')
                    ->cannotBeEmpty()
                ->end()
                ->scalarNode('url')
                    ->info('The address of that folder.')
                    ->defaultValue('/uploads')
                    ->cannotBeEmpty()
                ->end()
                ->scalarNode('access')
                    ->info('A role or another security attribute. A voter gets a MediaAccess with the permission and the path. Without it everything is refused.')
                    ->defaultNull()
                ->end()
                ->arrayNode('options')
                    ->info('Any other option of Blockberg\Media\Config, such as slugNames: true.')
                    ->normalizeKeys(false)
                    ->variablePrototype()->end()
                ->end()
            ->end();
    }

    /**
     * @param array{folder: string, url: string, access: ?string, options: array<string, mixed>} $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $builder->registerForAutoconfiguration(Floe::class)->addTag('blockberg_media.floe');
        $container->import('../config/services.php');
        $container->parameters()
            ->set('blockberg_media.folder', $config['folder'])
            ->set('blockberg_media.url', $config['url'])
            ->set('blockberg_media.access', $config['access'])
            ->set('blockberg_media.options', $config['options']);
    }
}
