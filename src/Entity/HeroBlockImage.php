<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\Entity;

use Doctrine\ORM\Mapping as ORM;
use Sylius\Component\Core\Model\Image as BaseImage;

/**
 * @ORM\Entity
 * @ORM\Table(name="waaz_hero_block_image")
 */
class HeroBlockImage extends BaseImage {}
