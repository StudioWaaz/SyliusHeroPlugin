<?php

declare(strict_types=1);

namespace Tests\Waaz\SyliusHeroPlugin\Behat\Page\Shop;

use FriendsOfBehat\PageObjectExtension\Page\SymfonyPageInterface;

interface WelcomePageInterface extends SymfonyPageInterface
{
    public function getGreeting(): mixed;
}
