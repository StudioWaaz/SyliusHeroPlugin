<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\Entity;

use Doctrine\Common\Collections\Collection;
use Sylius\Component\Resource\Model\ResourceInterface;
use Sylius\Component\Resource\Model\CodeAwareInterface;

interface HeroInterface extends ResourceInterface, CodeAwareInterface
{
  public function getName(): ?string;

  public function setName(?string $name): void;

  /**
   * @return Collection<int, HeroBlockInterface>
   */
  public function getBlocks(): Collection;

  public function hasBlock(HeroBlockInterface $block): bool;

  public function addBlock(HeroBlockInterface $block): void;

  public function removeBlock(HeroBlockInterface $block): void;
}
