<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\Form\Type;

use Sylius\Bundle\CoreBundle\Form\Type\ImageType;

final class HeroBlockImageType extends ImageType
{
  public function getBlockPrefix(): string
  {
    return 'waaz_sylius_hero_hero_block_image';
  }
}
