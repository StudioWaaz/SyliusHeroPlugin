<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\Entity;

use Doctrine\ORM\Mapping as ORM;
use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Component\Resource\Model\TimestampableTrait;
use Sylius\Component\Core\Model\ImageAwareInterface;
use Sylius\Component\Core\Model\ImageInterface;

/**
 * @ORM\Entity
 * @ORM\Table(name="waaz_hero_block")
 */
class HeroBlock implements HeroBlockInterface, ImageAwareInterface
{
  use TimestampableTrait;

  /**
   * @ORM\Id
   * @ORM\GeneratedValue
   * @ORM\Column(type="integer")
   */
  private ?int $id = null;

  /**
   * @ORM\ManyToOne(targetEntity="Waaz\SyliusHeroPlugin\Entity\Hero", inversedBy="blocks")
   * @ORM\JoinColumn(name="hero_id", referencedColumnName="id", nullable=false, onDelete="CASCADE")
   */
  private ?HeroInterface $hero = null;

  /**
   * @ORM\OneToOne(targetEntity="Waaz\SyliusHeroPlugin\Entity\HeroBlockImage", cascade={"persist", "remove"})
   * @ORM\JoinColumn(name="image_id", referencedColumnName="id", nullable=true, onDelete="CASCADE")
   */
  private ?ImageInterface $image = null;

  /**
   * @ORM\Column(type="string", length=255, nullable=true)
   */
  private ?string $title = null;

  /**
   * @ORM\Column(type="string", length=255, nullable=true)
   */
  private ?string $buttonText = null;

  /**
   * @ORM\Column(type="string", length=500, nullable=true)
   */
  private ?string $buttonUrl = null;

  /**
   * @ORM\Column(type="boolean", options={"default": false})
   */
  private bool $buttonTargetBlank = false;

  /**
   * @ORM\Column(type="integer", nullable=true)
   */
  private ?int $position = null;

  /**
   * @ORM\Column(type="boolean", options={"default": true})
   */
  private bool $enabled = true;

  /**
   * @ORM\ManyToOne(targetEntity="Sylius\Component\Channel\Model\ChannelInterface")
   * @ORM\JoinColumn(name="channel_id", referencedColumnName="id", nullable=true, onDelete="SET NULL")
   */
  private ?ChannelInterface $channel = null;

  public function getId(): ?int
  {
    return $this->id;
  }

  public function getHero(): ?HeroInterface
  {
    return $this->hero;
  }

  public function setHero(?HeroInterface $hero): void
  {
    $this->hero = $hero;
  }

  public function getImage(): ?ImageInterface
  {
    return $this->image;
  }

  public function setImage(?ImageInterface $image): void
  {
    $this->image = $image;
    if ($image !== null) {
      $image->setOwner($this);
    }
  }

  public function getTitle(): ?string
  {
    return $this->title;
  }

  public function setTitle(?string $title): void
  {
    $this->title = $title;
  }

  public function getButtonText(): ?string
  {
    return $this->buttonText;
  }

  public function setButtonText(?string $buttonText): void
  {
    $this->buttonText = $buttonText;
  }

  public function getButtonUrl(): ?string
  {
    return $this->buttonUrl;
  }

  public function setButtonUrl(?string $buttonUrl): void
  {
    $this->buttonUrl = $buttonUrl;
  }

  public function isButtonTargetBlank(): bool
  {
    return $this->buttonTargetBlank;
  }

  public function setButtonTargetBlank(bool $buttonTargetBlank): void
  {
    $this->buttonTargetBlank = $buttonTargetBlank;
  }

  public function getPosition(): ?int
  {
    return $this->position;
  }

  public function setPosition(?int $position): void
  {
    $this->position = $position;
  }

  public function isEnabled(): bool
  {
    return $this->enabled;
  }

  public function setEnabled(bool $enabled): void
  {
    $this->enabled = $enabled;
  }

  public function getChannel(): ?ChannelInterface
  {
    return $this->channel;
  }

  public function setChannel(?ChannelInterface $channel): void
  {
    $this->channel = $channel;
  }
}
