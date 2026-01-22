<?php

namespace Symfony\UX\Mermaid\Tests\Twig;

use PHPUnit\Framework\TestCase;
use Symfony\UX\Mermaid\Dto\Mermaid;
use Symfony\UX\Mermaid\Twig\UxMermaidTwigExtension;

class UxMermaidTwigExtensionTest extends TestCase
{
    public function testRenderMermaid(): void
    {
        $extension = new UxMermaidTwigExtension();
        $mermaid = new Mermaid('graph TD; A-->B;');

        $html = $extension->renderMermaid($mermaid);

        $this->assertStringContainsString('data-controller="symfony--ux-mermaid--mermaid"', $html);
        $this->assertStringContainsString('class="mermaid"', $html);
        $this->assertStringContainsString('graph TD; A--&gt;B;', $html);
    }

    public function testRenderMermaidWithAttributes(): void
    {
        $extension = new UxMermaidTwigExtension();
        $mermaid = new Mermaid('graph TD; A-->B;');

        $html = $extension->renderMermaid($mermaid, ['class' => 'my-class', 'data-foo' => 'bar']);

        $this->assertStringContainsString('class="my-class mermaid"', $html);
        $this->assertStringContainsString('data-foo="bar"', $html);
    }
}
