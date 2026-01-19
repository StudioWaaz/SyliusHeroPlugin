<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\Entity;

use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Component\Core\Model\ImageAwareInterface;
use Sylius\Component\Resource\Model\ResourceInterface;
use Sylius\Component\Resource\Model\TimestampableInterface;

interface HeroBlockInterface extends ResourceInterface, TimestampableInterface, ImageAwareInterface
{
  public function getHero(): ?HeroInterface;

  public function setHero(?HeroInterface $hero): void;

  public function getTitle(): ?string;

  public function setTitle(?string $title): void;

  public function getButtonText(): ?string;

  public function setButtonText(?string $buttonText): void;

  public function getButtonUrl(): ?string;

  public function setButtonUrl(?string $buttonUrl): void;

  public function isButtonTargetBlank(): bool;

  public function setButtonTargetBlank(bool $buttonTargetBlank): void;

  public function getPosition(): ?int;

  public function setPosition(?int $position): void;

  public function isEnabled(): bool;

  public function setEnabled(bool $enabled): void;

  public function getChannel(): ?ChannelInterface;

  public function setChannel(?ChannelInterface $channel): void;
}
