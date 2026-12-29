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
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\Loader\ChainLoader;
use Twig\Loader\FilesystemLoader;
use Twig\RuntimeLoader\FactoryRuntimeLoader;

class SegmentedControlTest extends TestCase
{
    public function testItemsAreTabsByDefault(): void
    {
        $html = $this->render([
            ['id' => 'a', 'title' => 'Daily', 'active' => true, 'target' => '#pane-daily'],
            ['id' => 'b', 'title' => 'Weekly'],
            ['id' => 'c', 'title' => 'Yearly', 'disabled' => true],
        ]);

        self::assertStringContainsString('<nav class="nav nav-segmented" role="tablist">', $html);
        self::assertStringContainsString('<button type="button" id="a" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#pane-daily" aria-selected="true">Daily</button>', $html);
        self::assertStringContainsString('<button type="button" id="b" class="nav-link" role="tab" data-bs-toggle="tab" aria-selected="false">Weekly</button>', $html);
        self::assertStringContainsString('<button type="button" id="c" class="nav-link disabled" role="tab" data-bs-toggle="tab" aria-selected="false" aria-disabled="true">Yearly</button>', $html);
    }

    public function testNameRendersRadioInputs(): void
    {
        $html = $this->render([
            ['id' => 'a', 'title' => 'Daily', 'value' => 'day', 'active' => true, 'attr' => ['data-foo' => 'bar']],
            ['id' => 'b', 'title' => 'Weekly', 'disabled' => true],
        ], ['name' => 'period']);

        self::assertStringContainsString('<nav class="nav nav-segmented">', $html);
        self::assertStringContainsString('<input type="radio" class="nav-link-input" name="period" id="a" value="day" checked data-foo="bar">', $html);
        self::assertStringContainsString('<label for="a" class="nav-link">Daily</label>', $html);
        self::assertStringContainsString('<input type="radio" class="nav-link-input" name="period" id="b" value="2" disabled>', $html);
        self::assertStringNotContainsString('role="tab"', $html);
    }

    public function testHrefRendersLinks(): void
    {
        $html = $this->render([
            ['id' => 'a', 'title' => 'Daily', 'href' => '/daily', 'active' => true],
            ['id' => 'b', 'title' => 'Weekly', 'href' => '/weekly', 'disabled' => true],
        ]);

        self::assertStringContainsString('<nav class="nav nav-segmented">', $html);
        self::assertStringContainsString('<a id="a" class="nav-link active" href="/daily" aria-current="page">Daily</a>', $html);
        self::assertStringContainsString('<a id="b" class="nav-link disabled" role="link" aria-disabled="true">Weekly</a>', $html);
        self::assertStringNotContainsString('data-bs-toggle', $html);
    }

    public function testContainerOptions(): void
    {
        $html = $this->render([['title' => 'Daily']], [
            'size' => 'sm',
            'vertical' => true,
            'fullWidth' => true,
            'extraClass' => 'mb-3',
            'attr' => ['aria-label' => 'Period'],
        ]);

        self::assertStringContainsString('<nav class="nav nav-segmented nav-segmented-vertical nav-sm w-100 mb-3" role="tablist" aria-orientation="vertical" aria-label="Period">', $html);
    }

    public function testIconIsRenderedInFrontOfTheTitle(): void
    {
        $html = $this->render([['title' => 'List', 'icon' => 'list']]);

        self::assertStringContainsString('><i class="icon fas fa-list nav-link-icon" style="font-size: var(--tblr-nav-link-icon-size)" aria-hidden="true"></i>List</button>', $html);
        self::assertStringNotContainsString('aria-label', $html);
    }

    public function testIconOnlyUsesTheTitleAsLabel(): void
    {
        $items = [['id' => 'a', 'title' => 'List', 'icon' => 'list']];

        $html = $this->render($items, ['iconOnly' => true]);
        self::assertStringContainsString('aria-label="List" title="List"><i class="icon fas fa-list nav-link-icon" style="font-size: var(--tblr-nav-link-icon-size)" aria-hidden="true"></i></button>', $html);

        $html = $this->render($items, ['iconOnly' => true, 'name' => 'view']);
        self::assertStringContainsString('value="1" aria-label="List">', $html);
        self::assertStringContainsString('<label for="a" class="nav-link" title="List"><i class="icon fas fa-list nav-link-icon" style="font-size: var(--tblr-nav-link-icon-size)" aria-hidden="true"></i></label>', $html);
    }

    public function testTitleIsEscapedUnlessRaw(): void
    {
        $html = $this->render([
            ['title' => '<b>escaped</b>'],
            ['title' => '<b>raw</b>', 'raw' => true],
        ]);

        self::assertStringContainsString('&lt;b&gt;escaped&lt;/b&gt;', $html);
        self::assertStringContainsString('<b>raw</b>', $html);
    }

    public function testGeneratedIdsAreUniquePerControl(): void
    {
        $items = [['title' => 'Daily'], ['title' => 'Weekly']];
        $html = $this->render($items, ['name' => 'first']) . $this->render($items, ['name' => 'second']);

        preg_match_all('/ id="([^"]+)"/', $html, $matches);

        self::assertCount(4, $matches[1]);
        self::assertCount(4, array_unique($matches[1]));
    }

    /**
     * @param array<int, array<string, mixed>> $items
     * @param array<string, mixed> $options
     */
    private function render(array $items, array $options = []): string
    {
        $filesystemLoader = new FilesystemLoader();
        $filesystemLoader->addPath(__DIR__ . '/../../templates', 'Tabler');

        $twig = new Environment(new ChainLoader([
            new ArrayLoader([
                'page.html.twig' => "{% from '@Tabler/components/segmented.html.twig' import segmented_control %}{{ segmented_control(items, options) }}",
            ]),
            $filesystemLoader,
        ]), ['strict_variables' => true]);
        $twig->addExtension(new TablerExtension());
        $twig->addRuntimeLoader(new FactoryRuntimeLoader([
            RuntimeExtension::class => static fn () => new RuntimeExtension(new RequestStack(), new EventDispatcher(), new ContextHelper(), [], ['list' => 'fas fa-list']),
        ]));

        return $twig->render('page.html.twig', ['items' => $items, 'options' => $options]);
    }
}
