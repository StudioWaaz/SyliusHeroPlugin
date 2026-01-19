<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Sylius\Component\Core\Uploader\ImageUploaderInterface;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

final class HeroType extends AbstractResourceType
{
  public function __construct(
    string $dataClass,
    array $validationGroups = [],
    private ?string $heroBlockTypeClass = null,
    private ?ImageUploaderInterface $imageUploader = null
  ) {
    parent::__construct($dataClass, $validationGroups);
  }

  public function buildForm(FormBuilderInterface $builder, array $options): void
  {
    $builder
      ->add('code', TextType::class, [
        'label' => 'waaz_sylius_hero.form.hero.code',
        'required' => true,
      ])
      ->add('name', TextType::class, [
        'label' => 'waaz_sylius_hero.form.hero.name',
        'required' => false,
      ])
    ;

    if ($this->heroBlockTypeClass !== null) {
      $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event): void {
        $hero = $event->getData();
        $form = $event->getForm();

        $form->add('blocks', CollectionType::class, [
          'entry_type' => $this->heroBlockTypeClass,
          'entry_options' => [
            'label' => false,
          ],
          'allow_add' => true,
          'allow_delete' => true,
          'by_reference' => false,
          'label' => 'waaz_sylius_hero.form.hero.blocks',
          'prototype' => true,
        ]);
      });

      $builder->addEventListener(FormEvents::SUBMIT, function (FormEvent $event): void {
        $hero = $event->getData();
        if ($hero !== null && $this->imageUploader !== null) {
          foreach ($hero->getBlocks() as $block) {
            $block->setHero($hero);

            // Uploader l'image si elle a un fichier
            $image = $block->getImage();
            if ($image !== null && $image->hasFile()) {
              $this->imageUploader->upload($image);
            }
          }
        }
      });
    }
  }

  public function getBlockPrefix(): string
  {
    return 'waaz_sylius_hero_hero';
  }
}
