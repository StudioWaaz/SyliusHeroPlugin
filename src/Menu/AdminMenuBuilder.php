<?php

declare(strict_types=1);

namespace Waaz\SyliusHeroPlugin\Menu;

use Knp\Menu\ItemInterface;
use Sylius\Bundle\UiBundle\Menu\Event\MenuBuilderEvent;

final class AdminMenuBuilder
{
    public function buildMenu(MenuBuilderEvent $event): void
    {
        $menu = $event->getMenu();

        $cmsMenu = $menu->getChild('cms');

        if ($cmsMenu === null) {
            $cmsMenu = $menu
                ->addChild('cms')
                ->setLabel('waaz_sylius_hero.admin.menu.cms')
            ;
        }

        $cmsMenu
            ->addChild('hero', [
                'route' => 'waaz_sylius_hero_admin_hero_index',
            ])
            ->setLabel('waaz_sylius_hero.admin.menu.hero')
            ->setLabelAttribute('icon', 'images')
        ;
    }
}
