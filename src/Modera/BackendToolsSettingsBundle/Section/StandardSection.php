<?php

namespace Modera\BackendToolsSettingsBundle\Section;

use Modera\MjrIntegrationBundle\Icon\Glyph;

/**
 * @copyright 2014 Modera Foundation
 */
class StandardSection implements NestedSectionInterface
{
    /**
     * @param array<mixed> $meta
     */
    public function __construct(
        private readonly string $id,
        private readonly string $name,
        private readonly string $activityClass,
        // any form Glyph reads: `<code>@<font>`, `<prefix>:<name>`, `<name>`
        private readonly ?string $icon = null,
        private readonly array $meta = [],
        private readonly ?string $parent = null,
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getActivityClass(): string
    {
        return $this->activityClass;
    }

    public function getIcon(): ?string
    {
        return Glyph::icon($this->icon);
    }

    public function getGlyph(): ?string
    {
        return Glyph::resolve($this->icon);
    }

    public function getMeta(): array
    {
        return $this->meta;
    }

    public function getParent(): ?string
    {
        return $this->parent;
    }
}
