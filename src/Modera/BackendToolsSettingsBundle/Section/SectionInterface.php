<?php

namespace Modera\BackendToolsSettingsBundle\Section;

/**
 * A section contributed to "Backend / Tools / Settings" must implement this interface.
 *
 * @see Modera.backend.configutils.runtime.SettingsListActivity javascript class
 *
 * @copyright 2014 Modera Foundation
 */
interface SectionInterface
{
    /**
     * A technical ID that will be used in URL.
     */
    public function getId(): string;

    /**
     * A human-readable name of the section.
     */
    public function getName(): string;

    /**
     * See http://fortawesome.github.io/Font-Awesome/icons/.
     *
     * An optional glyph name that will be used as an icon for this section.
     */
    public function getGlyph(): ?string;

    /**
     * The icon as `<prefix>:<name>` (see Glyph::icon()), for a client that draws icons by name.
     */
    public function getIcon(): ?string;

    /**
     * Fully qualified javascript class name of activity class that will represent this section.
     */
    public function getActivityClass(): string;

    /**
     * If your javascript activity class needs to accept some activation parameters then you can use 'activationParams'
     * configuration key in meta information.
     *
     * For example:
     *
     *     [
     *         'activationParams' => [
     *             'category' => 'my-fancy-settings'
     *         ]
     *     ]
     *
     * @return array<mixed> Optional metadata this section may have
     */
    public function getMeta(): array;
}
