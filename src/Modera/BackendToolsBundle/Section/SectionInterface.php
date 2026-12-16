<?php

namespace Modera\BackendToolsBundle\Section;

/**
 * Represents an item that will be displayed in backend Tools section.
 *
 * @copyright 2013 Modera Foundation
 */
interface SectionInterface
{
    public function getGlyph(): string;

    /**
     * The icon as `<prefix>:<name>` (see Glyph::icon()), for a client that draws icons by name.
     */
    public function getIcon(): ?string;

    public function getIconSrc(): string;

    public function getIconClass(): string;

    public function getName(): string;

    public function getDescription(): string;

    /**
     * Optional metadata.
     *
     * @return array<mixed>
     */
    public function getMeta(): array;

    /**
     * ID of a section to activate.
     */
    public function getSection(): string;

    /**
     * @return array<mixed>
     */
    public function getSectionActivationParams(): array;
}
