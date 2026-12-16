<?php

namespace Modera\BackendSecurityBundle\Section;

use Modera\MjrIntegrationBundle\Icon\Glyph;

/**
 * @copyright 2021 Modera Foundation
 */
class Section implements SectionInterface
{
    public function __construct(
        private readonly string $id,
        private readonly string $title,
        // any form Glyph reads: `<code>@<font>`, `<prefix>:<name>`, `<name>`
        private readonly string $icon,
        private readonly string $uiClass,
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getIcon(): ?string
    {
        return Glyph::icon($this->icon);
    }

    public function getGlyphIcon(): string
    {
        return Glyph::resolve($this->icon) ?? '';
    }

    public function getUiClass(): string
    {
        return $this->uiClass;
    }
}
