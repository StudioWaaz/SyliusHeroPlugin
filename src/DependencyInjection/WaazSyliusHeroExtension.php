<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\DependencyInjection;

use Sylius\Bundle\CoreBundle\DependencyInjection\PrependDoctrineMigrationsTrait;
use Sylius\Bundle\ResourceBundle\DependencyInjection\Extension\AbstractResourceExtension;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\XmlFileLoader;
use Symfony\Component\Yaml\Yaml;

final class WaazSyliusHeroExtension extends AbstractResourceExtension implements PrependExtensionInterface
{
  use PrependDoctrineMigrationsTrait;

  /** @psalm-suppress UnusedVariable */
  public function load(array $configs, ContainerBuilder $container): void
  {
    $config = $this->processConfiguration($this->getConfiguration([], $container), $configs);
    $loader = new XmlFileLoader($container, new FileLocator(__DIR__ . '/../../config'));

    $loader->load('services.xml');

    $this->registerResources('waaz_sylius_hero', $config['driver'], $config['resources'], $container);
  }

  public function prepend(ContainerBuilder $container): void
  {
    $this->prependDoctrineMigrations($container);

    $this->prependSyliusGridConfiguration($container);
    $this->prependLiipImagineConfiguration($container);
  }

  private function prependSyliusGridConfiguration(ContainerBuilder $container): void
  {
    $configDir = __DIR__ . '/../../config/grids';
    $gridFiles = [
      'admin_hero.yml',
      'admin_hero_block.yml',
    ];

    foreach ($gridFiles as $file) {
      $filePath = $configDir . '/' . $file;
      if (!file_exists($filePath)) {
        continue;
      }

      $gridConfig = Yaml::parseFile($filePath);
      if (isset($gridConfig['sylius_grid']['grids'])) {
        foreach ($gridConfig['sylius_grid']['grids'] as $gridName => $gridDefinition) {
          $container->prependExtensionConfig('sylius_grid', [
            'grids' => [
              $gridName => $gridDefinition,
            ],
          ]);
        }
      }
    }
  }

  private function prependLiipImagineConfiguration(ContainerBuilder $container): void
  {
    $container->prependExtensionConfig('liip_imagine', [
      'filter_sets' => [
        'waaz_sylius_hero_shop_hero_image' => [
          'filters' => [
            'thumbnail' => [
              'size' => [1920, 793],
              'mode' => 'outbound',
            ],
          ],
        ],
      ],
    ]);
  }

  protected function getMigrationsNamespace(): string
  {
    return 'DoctrineMigrations';
  }

  protected function getMigrationsDirectory(): string
  {
    return '@WaazSyliusHeroPlugin/migrations';
  }

  protected function getNamespacesOfMigrationsExecutedBefore(): array
  {
    return [
      'Sylius\Bundle\CoreBundle\Migrations',
    ];
  }
}
