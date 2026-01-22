# Manual Testing for UX Mermaid Bundle

To manually test the UX Mermaid bundle, you can integrate it into a Symfony application.

## Prerequisites

- A Symfony application (e.g., created with `symfony new my_project --webapp`)
- The `ux-mermaid` bundle installed in your application.

## Installation in a Test App

1.  **Link the bundle locally** (if you are developing it):
    In your test application's `composer.json`, add a repository pointing to your local bundle:

    ```json
    "repositories": [
        {
            "type": "path",
            "url": "/path/to/ux-mermaid"
        }
    ]
    ```

    Then require it:
    ```bash
    composer require symfony/ux-mermaid
    ```

2.  **Ensure the bundle is enabled**:
    Check `config/bundles.php`:
    ```php
    return [
        // ...
        Symfony\UX\Mermaid\UxMermaidBundle::class => ['all' => true],
    ];
    ```

## Usage in Twig

1.  **Create a Controller**:
    ```php
    // src/Controller/MermaidController.php
    namespace App\Controller;

    use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
    use Symfony\Component\HttpFoundation\Response;
    use Symfony\Component\Routing\Attribute\Route;
    use Symfony\UX\Mermaid\Dto\Mermaid;

    class MermaidController extends AbstractController
    {
        #[Route('/mermaid', name: 'app_mermaid')]
        public function index(): Response
        {
            $mermaid = new Mermaid('graph TD; A-->B;');

            return $this->render('mermaid/index.html.twig', [
                'mermaid' => $mermaid,
            ]);
        }
    }
    ```

2.  **Create a Template**:
    ```twig
    {# templates/mermaid/index.html.twig #}
    {% extends 'base.html.twig' %}

    {% block body %}
        <h1>Mermaid Diagram</h1>
        {{ mermaid_render(mermaid) }}
    {% endblock %}
    ```

3.  **JavaScript Setup**:
    Ensure you have the Stimulus controller set up. If you are using AssetMapper:
    ```bash
    php bin/console importmap:require mermaid
    ```
    And ensure the `symfony/ux-mermaid` javascript is loaded.

## Verifying

- Start your Symfony server: `symfony server:start`
- Visit `http://localhost:8000/mermaid`
- You should see the rendered Mermaid diagram.
