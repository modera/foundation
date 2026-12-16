<?php

namespace Modera\BackendSecurityBundle\Section;

/**
 * @copyright 2021 Modera Foundation
 */
interface SectionInterface
{
    public function getId(): string;

    public function getTitle(): string;

    public function getGlyphIcon(): string;

    /**
     * The icon as `<prefix>:<name>` (see Glyph::icon()), for a client that draws icons by name.
     */
    public function getIcon(): ?string;

    public function getUiClass(): string;
}
