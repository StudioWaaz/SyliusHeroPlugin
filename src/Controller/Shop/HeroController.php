<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\Controller\Shop;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;
use Waaz\SyliusHeroPlugin\Repository\HeroRepository;

#[AsController]
class HeroController extends AbstractController
{
  public function __construct(
    private HeroRepository $heroRepository,
  ) {}

  #[Route('/hero/{code}', name: 'waaz_sylius_hero_shop_hero_index_by_code', methods: ['GET'])]
  public function indexByCodeAction(Request $request, string $code): Response
  {
    $hero = $this->heroRepository->findOneByCode($code);

    $template = $request->query->get('template', '@WaazSyliusHeroPlugin/Shop/hero.html.twig');

    return $this->render($template, [
      'hero' => $hero,
    ]);
  }
}
