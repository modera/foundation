<?php

namespace Modera\DynamicallyConfigurableMJRBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

/**
 * This is the class that validates and merges configuration from your app/config files.
 *
 * To learn more see {@link https://symfony.com/doc/current/bundles/extension.html#cookbook-bundles-extension-config-class}
 */
class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('modera_dynamically_configurable_mjr');
        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
                // the icons the bundle shows, `<prefix>:<name>` (Icon\Glyph); a project replaces any of them
                ->arrayNode('icons')
                    ->addDefaultsIfNotSet()
                    ->children()
                        // the "General" settings section
                        ->scalarNode('settings_section')
                            ->defaultValue('fas:cog')
                        ->end()
                    ->end()
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
