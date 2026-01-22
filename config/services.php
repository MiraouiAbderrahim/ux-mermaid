<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Symfony\UX\Mermaid\Twig\UxMermaidTwigExtension;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->set(UxMermaidTwigExtension::class)
        ->tag('twig.extension');
};
