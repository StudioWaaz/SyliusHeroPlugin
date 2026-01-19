<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\Repository;

use Doctrine\ORM\QueryBuilder;
use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Component\Channel\Model\ChannelInterface;
use Waaz\SyliusHeroPlugin\Entity\HeroBlockInterface;
use Waaz\SyliusHeroPlugin\Entity\HeroInterface;

class HeroBlockRepository extends EntityRepository
{
  /**
   * @return HeroBlockInterface[]
   */
  public function findEnabledByHeroAndChannel(HeroInterface $hero, ?ChannelInterface $channel = null): array
  {
    $queryBuilder = $this->createQueryBuilder('o')
      ->where('o.hero = :hero')
      ->andWhere('o.enabled = :enabled')
      ->setParameter('hero', $hero)
      ->setParameter('enabled', true)
      ->orderBy('o.position', 'ASC');

    if ($channel !== null) {
      $queryBuilder
        ->andWhere('o.channel IS NULL OR o.channel = :channel')
        ->setParameter('channel', $channel)
      ;
    } else {
      $queryBuilder->andWhere('o.channel IS NULL');
    }

    return $queryBuilder->getQuery()->getResult();
  }
}
