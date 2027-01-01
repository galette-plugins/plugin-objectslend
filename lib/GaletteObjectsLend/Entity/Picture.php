<?php

/**
 * This file is part of Galette Objects Lend plugin (https://galette.eu).
 * SPDX-FileCopyrightText: Copyright © 2013-2027 The Galette Team
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

declare(strict_types=1);

namespace GaletteObjectsLend\Entity;

/**
 * Picture handling
 *
 * @author Mélissa Djebel <melissa.djebel@gmx.net>
 * @author Johan Cwiklinski <johan@x-tnd.be>
 */
class Picture extends \Galette\Core\Picture
{
    //pages display pictures in a square of 128 pixels, and scale them down as they need
    protected int $thumb_size = 128;
    private ?int $plugin_maxlength = null;

    /**
     * Set maximum size of an uploaded picture
     *
     * @param int $maxlength Maximum size, in Ko
     */
    public function setMaxLength(int $maxlength): self
    {
        $this->plugin_maxlength = $maxlength;
        $this->maxlength = $maxlength;
        return $this;
    }

    /**
     * Set upload limits, keeping the plugin maximum size when one has been set
     *
     * Galette sets its own pictures size when uploading.
     *
     * @param int            $maxlength  Maximum size, in Ko
     * @param ?array<string> $extensions Allowed extensions
     */
    public function setUploadLimits(int $maxlength, ?array $extensions = null): void
    {
        parent::setUploadLimits($this->plugin_maxlength ?? $maxlength, $extensions);
    }

    /**
     * Gets the default picture to show, anyway
     */
    protected function getDefaultPicture(): void
    {
        $this->format = 'png';
        $this->mime = 'image/png';
        $this->has_picture = false;
        $this->setDefaultPath(__DIR__ . '/../../../webroot/images/1f5bc.png');
    }
}
