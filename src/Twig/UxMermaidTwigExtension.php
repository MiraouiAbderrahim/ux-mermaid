<?php

namespace Symfony\UX\Mermaid\Twig;

use Symfony\UX\Mermaid\Dto\Mermaid;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class UxMermaidTwigExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('mermaid_render', [$this, 'renderMermaid'], ['is_safe' => ['html']]),
        ];
    }

    public function renderMermaid(Mermaid $mermaid, array $attributes = []): string
    {
        $attributes['data-controller'] = trim(($attributes['data-controller'] ?? '') . ' symfony--ux-mermaid--mermaid');
        $attributes['class'] = trim(($attributes['class'] ?? '') . ' mermaid');

        $htmlAttributes = [];
        foreach ($attributes as $key => $value) {
            if (true === $value) {
                $htmlAttributes[] = $key;
            } elseif (false !== $value && null !== $value) {
                $htmlAttributes[] = sprintf('%s="%s"', $key, htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
            }
        }

        return sprintf('<div %s>%s</div>', implode(' ', $htmlAttributes), htmlspecialchars($mermaid->getDefinition(), ENT_NOQUOTES, 'UTF-8'));
    }
}
