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
use Symfony\Component\Asset\Package;
use Symfony\Component\Asset\Packages;
use Symfony\Component\Asset\VersionStrategy\EmptyVersionStrategy;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\Loader\ChainLoader;
use Twig\Loader\FilesystemLoader;
use Twig\RuntimeLoader\FactoryRuntimeLoader;

class FullpageTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function getTitleData(): iterable
    {
        yield 'no title' => ['', 'Dashboard'];
        yield 'title' => ['{% block title %}Foo{% endblock %}', 'Foo'];
        yield 'page_title' => ['{% block page_title %}Bar{% endblock %}', 'Bar'];
    }

    /**
     * @dataProvider getTitleData
     */
    public function testTitle(string $blocks, string $title): void
    {
        $contextHelper = new ContextHelper();

        $filesystemLoader = new FilesystemLoader();
        $filesystemLoader->addPath(__DIR__ . '/../../templates', 'Tabler');

        $twig = new Environment(new ChainLoader([
            new ArrayLoader(['page.html.twig' => "{% extends '@Tabler/fullpage.html.twig' %}" . $blocks]),
            $filesystemLoader,
        ]));
        $twig->addExtension(new AssetExtension(new Packages(new Package(new EmptyVersionStrategy()))));
        $twig->addExtension(new TablerExtension());
        $twig->addRuntimeLoader(new FactoryRuntimeLoader([
            RuntimeExtension::class => static fn () => new RuntimeExtension(new RequestStack(), new EventDispatcher(), $contextHelper, [], []),
        ]));
        $twig->addGlobal('tabler_bundle', $contextHelper);

        self::assertStringContainsString('<title>' . $title . '</title>', $twig->render('page.html.twig'));
    }
}
