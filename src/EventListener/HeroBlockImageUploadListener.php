<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\EventListener;

use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Sylius\Component\Core\Model\ImageAwareInterface;
use Sylius\Component\Core\Uploader\ImageUploaderInterface;
use Waaz\SyliusHeroPlugin\Entity\HeroBlock;

final class HeroBlockImageUploadListener
{
  public function __construct(private ImageUploaderInterface $uploader) {}

  public function prePersist(PrePersistEventArgs $args): void
  {
    $entity = $args->getObject();

    // Ne traiter que HeroBlock, pas HeroBlockImage
    if (!$entity instanceof HeroBlock) {
      return;
    }

    $this->uploadImageIfNeeded($entity);
  }

  public function preUpdate(PreUpdateEventArgs $args): void
  {
    $entity = $args->getObject();

    // Ne traiter que HeroBlock, pas HeroBlockImage
    if (!$entity instanceof HeroBlock) {
      return;
    }

    $this->uploadImageIfNeeded($entity);
  }

  private function uploadImageIfNeeded(ImageAwareInterface $entity): void
  {
    $image = $entity->getImage();
    if ($image !== null && $image->hasFile()) {
      $this->uploader->upload($image);
    }
  }
}
