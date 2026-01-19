<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Sylius\Bundle\ResourceBundle\Form\Type\ResourceAutocompleteChoiceType;
use Sylius\Component\Channel\Repository\ChannelRepositoryInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Waaz\SyliusHeroPlugin\Entity\HeroInterface;

final class HeroBlockType extends AbstractResourceType
{
  public function __construct(
    private ChannelRepositoryInterface $channelRepository,
    string $dataClass,
    array $validationGroups = []
  ) {
    parent::__construct($dataClass, $validationGroups);
  }

  public function buildForm(FormBuilderInterface $builder, array $options): void
  {
    $builder
      ->add('image', HeroBlockImageType::class, [
        'label' => 'waaz_sylius_hero.form.hero_block.image',
        'required' => false,
      ])
      ->add('title', TextType::class, [
        'label' => 'waaz_sylius_hero.form.hero_block.title',
        'required' => false,
      ])
      ->add('buttonText', TextType::class, [
        'label' => 'waaz_sylius_hero.form.hero_block.button_text',
        'required' => false,
      ])
      ->add('buttonUrl', UrlType::class, [
        'label' => 'waaz_sylius_hero.form.hero_block.button_url',
        'required' => false,
      ])
      ->add('buttonTargetBlank', CheckboxType::class, [
        'label' => 'waaz_sylius_hero.form.hero_block.button_target_blank',
        'required' => false,
      ])
      ->add('position', IntegerType::class, [
        'label' => 'waaz_sylius_hero.form.hero_block.position',
        'required' => false,
      ])
      ->add('enabled', CheckboxType::class, [
        'label' => 'waaz_sylius_hero.form.hero_block.enabled',
        'required' => false,
      ])
      ->add('channel', EntityType::class, [
        'class' => $this->channelRepository->getClassName(),
        'choice_label' => 'name',
        'label' => 'waaz_sylius_hero.form.hero_block.channel',
        'required' => false,
        'placeholder' => 'waaz_sylius_hero.form.hero_block.channel_placeholder',
      ])
    ;
  }

  public function configureOptions(OptionsResolver $resolver): void
  {
    parent::configureOptions($resolver);
    $resolver->setDefaults([
      'hero' => null,
    ]);
  }

  public function getBlockPrefix(): string
  {
    return 'waaz_sylius_hero_hero_block';
  }
}
