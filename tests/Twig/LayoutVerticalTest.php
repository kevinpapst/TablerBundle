<?php

/*
 * This file is part of the Tabler bundle, created by Kevin Papst (www.kevinpapst.de).
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace KevinPapst\TablerBundle\Tests\Twig;

use KevinPapst\TablerBundle\Helper\ContextHelper;
use KevinPapst\TablerBundle\Twig\RuntimeExtension;
use KevinPapst\TablerBundle\Twig\TablerExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Bridge\Twig\Extension\AssetExtension;
use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Symfony\Component\Asset\Package;
use Symfony\Component\Asset\Packages;
use Symfony\Component\Asset\VersionStrategy\EmptyVersionStrategy;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Translation\Translator;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\Loader\ChainLoader;
use Twig\Loader\FilesystemLoader;
use Twig\RuntimeLoader\FactoryRuntimeLoader;
use Twig\TwigFunction;

class LayoutVerticalTest extends TestCase
{
    public function testTwoNavbarsAreCombined(): void
    {
        // without the attribute, Tabler hides the sidebar as soon as the page has a header
        $html = $this->renderLayout(false);

        self::assertMatchesRegularExpression('/<html [^>]*data-bs-navbar-position="combined"/', $html);
        self::assertStringContainsString('<header ', $html);
    }

    public function testCondensedNavbarHasOnlyTheSidebar(): void
    {
        $html = $this->renderLayout(true);

        self::assertStringNotContainsString('data-bs-navbar-position', $html);
        self::assertStringNotContainsString('<header ', $html);
        self::assertStringContainsString('<aside ', $html);
    }

    private function renderLayout(bool $condensed): string
    {
        $contextHelper = new ContextHelper();
        $contextHelper->setIsCondensedNavbar($condensed);

        $filesystemLoader = new FilesystemLoader();
        $filesystemLoader->addPath(__DIR__ . '/../../templates', 'Tabler');

        $twig = new Environment(new ChainLoader([
            new ArrayLoader([
                'page.html.twig' => "{% extends '@Tabler/layout_vertical.html.twig' %}"
                    . '{% block navbar_notifications %}{% endblock %}{% block navbar_user %}{% endblock %}'
                    . '{% block page_wrapper %}{% endblock %}',
            ]),
            $filesystemLoader,
        ]));
        $twig->addExtension(new AssetExtension(new Packages(new Package(new EmptyVersionStrategy()))));
        $twig->addExtension(new TranslationExtension(new Translator('en')));
        $twig->addExtension(new TablerExtension());
        $twig->addRuntimeLoader(new FactoryRuntimeLoader([
            RuntimeExtension::class => static fn () => new RuntimeExtension(new RequestStack(), new EventDispatcher(), $contextHelper, [], []),
        ]));
        $twig->addGlobal('tabler_bundle', $contextHelper);
        $twig->addFunction(new TwigFunction('path', static fn (string $route) => '/' . $route));

        return $twig->render('page.html.twig');
    }
}
