<?php

namespace Modera\BackendToolsBundle\Section;

use Modera\MjrIntegrationBundle\Icon\Glyph;

/**
 * A basic immutable implementation of {@class SectionInterface}.
 *
 * @copyright 2013 Modera Foundation
 */
class Section implements SectionInterface
{
    /**
     * @param array<mixed> $sectionActivationParams
     * @param array<mixed> $meta
     */
    public function __construct(
        private readonly string $name,
        private readonly string $section,
        private readonly string $description = '',
        // any form Glyph reads: `<code>@<font>`, `<prefix>:<name>`, `<name>`
        private readonly string $icon = '',
        private readonly string $iconSrc = '',
        private readonly string $iconClass = '',
        private readonly array $sectionActivationParams = [],
        private readonly array $meta = [],
    ) {
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getIcon(): ?string
    {
        return Glyph::icon($this->icon);
    }

    public function getGlyph(): string
    {
        return Glyph::resolve($this->icon) ?? '';
    }

    public function getIconSrc(): string
    {
        return $this->iconSrc;
    }

    public function getIconClass(): string
    {
        return $this->iconClass;
    }

    public function getMeta(): array
    {
        return $this->meta;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSection(): string
    {
        return $this->section;
    }

    public function getSectionActivationParams(): array
    {
        return $this->sectionActivationParams;
    }
}
