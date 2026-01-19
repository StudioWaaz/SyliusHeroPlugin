<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Sylius\Component\Resource\Model\CodeAwareInterface;
use Sylius\Component\Resource\Model\ResourceInterface;
use Sylius\Component\Resource\Model\TimestampableInterface;
use Sylius\Component\Resource\Model\TimestampableTrait;

/**
 * @ORM\Entity
 * @ORM\Table(name="waaz_hero")
 */
class Hero implements HeroInterface, TimestampableInterface
{
  use TimestampableTrait;

  /**
   * @ORM\Id
   * @ORM\GeneratedValue
   * @ORM\Column(type="integer")
   */
  private ?int $id = null;

  /**
   * @ORM\Column(type="string", length=255, unique=true)
   */
  private ?string $code = null;

  /**
   * @ORM\Column(type="string", length=255, nullable=true)
   */
  private ?string $name = null;

  /**
   * @ORM\OneToMany(
   *     targetEntity="Waaz\SyliusHeroPlugin\Entity\HeroBlock",
   *     mappedBy="hero",
   *     cascade={"all"},
   *     orphanRemoval=true
   * )
   * @ORM\OrderBy({"position" = "ASC"})
   */
  private Collection $blocks;

  public function __construct()
  {
    $this->blocks = new ArrayCollection();
  }

  public function getId(): ?int
  {
    return $this->id;
  }

  public function getCode(): ?string
  {
    return $this->code;
  }

  public function setCode(?string $code): void
  {
    $this->code = $code;
  }

  public function getName(): ?string
  {
    return $this->name;
  }

  public function setName(?string $name): void
  {
    $this->name = $name;
  }

  /**
   * @return Collection<int, HeroBlockInterface>
   */
  public function getBlocks(): Collection
  {
    return $this->blocks;
  }

  public function hasBlock(HeroBlockInterface $block): bool
  {
    return $this->blocks->contains($block);
  }

  public function addBlock(HeroBlockInterface $block): void
  {
    if (!$this->hasBlock($block)) {
      $this->blocks->add($block);
      $block->setHero($this);
    }
  }

  public function removeBlock(HeroBlockInterface $block): void
  {
    if ($this->hasBlock($block)) {
      $this->blocks->removeElement($block);
      $block->setHero(null);
    }
  }
}
