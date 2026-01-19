<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\DependencyInjection;

use Sylius\Bundle\ResourceBundle\Controller\ResourceController;
use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Sylius\Component\Resource\Factory\Factory;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('waaz_sylius_hero');
        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
            ->scalarNode('driver')->defaultValue('doctrine/orm')->cannotBeEmpty()->end()
            ->end()
        ;

        $this->addResourcesSection($rootNode);

        return $treeBuilder;
    }

    private function addResourcesSection(ArrayNodeDefinition $node): void
    {
        $node
            ->children()
            ->arrayNode('resources')
            ->addDefaultsIfNotSet()
            ->children()
            ->arrayNode('hero')
            ->addDefaultsIfNotSet()
            ->children()
            ->variableNode('options')->end()
            ->arrayNode('classes')
            ->addDefaultsIfNotSet()
            ->children()
            ->scalarNode('model')->defaultValue('Waaz\SyliusHeroPlugin\Entity\Hero')->end()
            ->scalarNode('interface')->defaultValue('Waaz\SyliusHeroPlugin\Entity\HeroInterface')->end()
            ->scalarNode('controller')->defaultValue(ResourceController::class)->end()
            ->scalarNode('repository')->defaultValue('Waaz\SyliusHeroPlugin\Repository\HeroRepository')->end()
            ->scalarNode('factory')->defaultValue(Factory::class)->end()
            ->scalarNode('form')->defaultValue('Waaz\SyliusHeroPlugin\Form\Type\HeroType')->end()
            ->end()
            ->end()
            ->end()
            ->end()
            ->arrayNode('hero_block')
            ->addDefaultsIfNotSet()
            ->children()
            ->variableNode('options')->end()
            ->arrayNode('classes')
            ->addDefaultsIfNotSet()
            ->children()
            ->scalarNode('model')->defaultValue('Waaz\SyliusHeroPlugin\Entity\HeroBlock')->end()
            ->scalarNode('interface')->defaultValue('Waaz\SyliusHeroPlugin\Entity\HeroBlockInterface')->end()
            ->scalarNode('controller')->defaultValue(ResourceController::class)->end()
            ->scalarNode('repository')->defaultValue('Waaz\SyliusHeroPlugin\Repository\HeroBlockRepository')->end()
            ->scalarNode('factory')->defaultValue(Factory::class)->end()
            ->scalarNode('form')->defaultValue('Waaz\SyliusHeroPlugin\Form\Type\HeroBlockType')->end()
            ->end()
            ->end()
            ->end()
            ->end()
            ->end()
            ->end()
            ->end()
        ;
    }
}
