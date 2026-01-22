<?php

namespace Symfony\UX\Mermaid\Dto;

readonly class Mermaid
{
    public function __construct(
        public string $definition,
    ) {
    }

    public function __toString(): string
    {
        return $this->definition;
    }
}
