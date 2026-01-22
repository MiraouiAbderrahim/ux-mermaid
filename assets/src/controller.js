import { Controller } from '@hotwired/stimulus';
import mermaid from 'mermaid';

export default class extends Controller {
    connect() {
        mermaid.initialize({ startOnLoad: false });
        this.render();
    }

    async render() {
        const id = 'mermaid-' + Math.random().toString(36).substr(2, 9);
        const content = this.element.textContent.trim();

        // Clear content to prevent double rendering if reconnecting
        this.element.innerHTML = '';

        try {
            const { svg } = await mermaid.render(id, content);
            this.element.innerHTML = svg;
        } catch (error) {
            console.error('Mermaid rendering failed:', error);
            this.element.textContent = content; // Restore content on error
        }
    }
}
