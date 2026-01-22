# Symfony UX Mermaid

Symfony UX Mermaid integration.

## Installation

```bash
composer require miraoui-abderrahim/ux-mermaid
```

## Usage

In your controller:

```php
use Symfony\UX\Mermaid\Dto\Mermaid;

// ...
public function index()
{
    $mermaid = new Mermaid('graph TD; A-->B;');

    return $this->render('index.html.twig', [
        'mermaid' => $mermaid,
    ]);
}
```

In your template:

```twig
{{ mermaid_render(mermaid) }}
```
