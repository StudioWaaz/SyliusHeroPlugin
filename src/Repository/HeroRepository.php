<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Waaz\SyliusHeroPlugin\Entity\HeroInterface;

class HeroRepository extends EntityRepository
{
  public function findOneByCode(string $code): ?HeroInterface
  {
    return $this->createQueryBuilder('o')
      ->where('o.code = :code')
      ->setParameter('code', $code)
      ->getQuery()
      ->getOneOrNullResult()
    ;
  }
}
