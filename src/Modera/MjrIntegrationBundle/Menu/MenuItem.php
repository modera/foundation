<?php

namespace Modera\MjrIntegrationBundle\Menu;

use Modera\MjrIntegrationBundle\Icon\Glyph;
use Modera\MjrIntegrationBundle\Sections\Section;

/**
 * Default immutable implementation.
 *
 * @copyright 2013 Modera Foundation
 */
class MenuItem extends Section
{
    /**
     * @param mixed[] $metadata
     */
    public function __construct(
        private readonly string $label,
        string $controller,
        string $id,
        array $metadata = [],
        // any form Glyph reads: `<code>@<font>`, `<prefix>:<name>`, `<name>`
        private readonly ?string $icon = null,
    ) {
        parent::__construct($id, $controller, $metadata);
    }

    public function getIcon(): ?string
    {
        return Glyph::icon($this->icon);
    }

    public function getGlyph(): ?string
    {
        return Glyph::resolve($this->icon);
    }

    public function getLabel(): string
    {
        return $this->label;
    }
}
