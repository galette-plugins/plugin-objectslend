<?php

/**
 * This file is part of Galette Objects Lend plugin (https://galette.eu).
 * SPDX-FileCopyrightText: Copyright © 2013-2027 The Galette Team
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

declare(strict_types=1);

namespace GaletteObjectsLend\Updates;

use Analog\Analog;
use Galette\Updater\AbstractUpdater;
use Throwable;

use function Safe\glob;
use function Safe\unlink;

/**
 * Galette Objects Lend 1.2 upgrade script: pictures on disk only
 *
 * @author Johan Cwiklinski <johan@x-tnd.be>
 */
class UpgradeTo12 extends AbstractUpdater
{
    protected ?string $db_version = '1.2';

    /**
     * Main constructor
     */
    public function __construct()
    {
        parent::__construct();
        $this->setSqlScripts($this->db_version);
    }

    /**
     * Update instructions
     *
     * Pictures are no longer stored in the database, whose tables are dropped by the SQL script:
     * write those missing on disk first. On failure, tables are kept and update can be run again.
     */
    protected function update(): bool
    {
        return $this->restorePictures(
            LEND_PREFIX . 'pictures',
            'object_id',
            GALETTE_PHOTOS_PATH . 'objectslend/objects/'
        ) && $this->restorePictures(
            LEND_PREFIX . 'categories_pictures',
            'category_id',
            GALETTE_PHOTOS_PATH . 'objectslend/categories/'
        );
    }

    /**
     * Post update instructions
     *
     * Galette makes thumbnails by itself, in a directory of their own: the ones
     * that were written next to pictures, as {id}_th.{ext}, are no longer used.
     */
    protected function postUpdate(): bool
    {
        foreach (['objects', 'categories'] as $directory) {
            $this->removeFormerThumbnails(GALETTE_PHOTOS_PATH . 'objectslend/' . $directory . '/');
        }
        return true;
    }

    /**
     * Remove former thumbnails of a directory; one that cannot be removed does not fail the update
     *
     * @param string $store_path Directory pictures are stored in, with a trailing slash
     */
    private function removeFormerThumbnails(string $store_path): void
    {
        try {
            $thumbnails = glob($store_path . '*_th.*');
        } catch (Throwable) {
            //nothing is stored yet
            return;
        }

        foreach ($thumbnails as $thumbnail) {
            try {
                unlink($thumbnail);
            } catch (Throwable $e) {
                Analog::log('Unable to remove former thumbnail ' . $thumbnail . ': ' . $e->getMessage(), Analog::WARNING);
            }
        }
    }
}
