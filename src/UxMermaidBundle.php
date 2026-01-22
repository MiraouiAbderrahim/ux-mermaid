<?php

namespace Symfony\UX\Mermaid;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class UxMermaidBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
