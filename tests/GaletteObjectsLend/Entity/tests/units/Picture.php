<?php

/**
 * This file is part of Galette Objects Lend plugin (https://galette.eu).
 * SPDX-FileCopyrightText: Copyright © 2013-2027 The Galette Team
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

declare(strict_types=1);

namespace GaletteObjectsLend\Entity\tests\units;

use Galette\Core\PictureSize;
use Galette\Tests\GaletteTestCase;
use GaletteObjectsLend\Entity\CategoryPicture;
use GaletteObjectsLend\Entity\LendCategory;
use GaletteObjectsLend\Entity\LendObject;
use GaletteObjectsLend\Entity\ObjectPicture;
use GaletteObjectsLend\Repository\Objects;

use function Safe\copy;
use function Safe\filesize;
use function Safe\getimagesize;
use function Safe\glob;
use function Safe\imagecreatetruecolor;
use function Safe\imagejpeg;
use function Safe\mkdir;
use function Safe\realpath;
use function Safe\unlink;

/**
 * Pictures tests
 *
 * @author Johan Cwiklinski <johan@x-tnd.be>
 */
class Picture extends GaletteTestCase
{
    protected int $seed = 20260924183512;
    protected bool $load_plugins = true;

    /** @var string[] */
    private array $files = [];

    /**
     * Cleanup after each test method
     */
    public function tearDown(): void
    {
        $delete = $this->zdb->delete(LEND_PREFIX . LendObject::TABLE);
        $this->zdb->execute($delete);

        $delete = $this->zdb->delete(LEND_PREFIX . LendCategory::TABLE);
        $this->zdb->execute($delete);

        foreach ($this->files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        parent::tearDown();
    }

    /**
     * Create an object
     */
    private function createObject(): LendObject
    {
        $object = new LendObject($this->zdb);
        $object->setName('An object');
        $object->store();
        return $object;
    }

    /**
     * Store a picture, a 800x400 JPEG
     *
     * @param ObjectPicture|CategoryPicture $picture Picture
     * @param int                           $id      Object or category identifier
     */
    private function storePicture(ObjectPicture|CategoryPicture $picture, int $id): void
    {
        $source = sys_get_temp_dir() . '/objectslend-upload-' . uniqid() . '.jpg';
        copy(GALETTE_ROOT . '../tests/fake_image.jpg', $source);
        $this->files[] = $source;

        $uploaded_file = new \Slim\Psr7\UploadedFile(
            fileNameOrStream: $source,
            name: 'fake_image.jpg',
            type: 'image/jpeg',
            size: filesize($source),
            error: UPLOAD_ERR_OK
        );
        $this->assertTrue($picture->storeFile($uploaded_file));
    }

    /**
     * Test thumbnails are made when they are asked for, and removal of files with the object
     */
    public function testThumbnail(): void
    {
        $object = $this->createObject();
        $id = $object->getId();
        $this->storePicture(new ObjectPicture($id), $id);

        $store_path = GALETTE_PHOTOS_PATH . 'objectslend/objects/';
        $file = $store_path . $id . '.jpg';
        $thumb = $store_path . 'thumbs/' . $id . '_128.jpg';
        $thumb2x = $store_path . 'thumbs/' . $id . '_256.jpg';
        $this->files[] = $file;
        $this->files[] = $thumb;
        $this->files[] = $thumb2x;

        $picture = new ObjectPicture($id);
        $this->assertTrue($picture->hasPicture());
        $this->assertFalse(is_file($thumb));
        //picture is stored as it was sent, and displayed in a square of 128 pixels
        $this->assertSame([800, 400], [$picture->getWidth(), $picture->getHeight()]);
        $this->assertSame(128, $picture->getOptimalWidth());
        $this->assertSame(64, $picture->getOptimalHeight());
        $this->assertSame(realpath($file), realpath($picture->getPath()));

        $this->assertSame($thumb, $picture->getPath(PictureSize::Thumb));
        [$width, $height] = getimagesize($thumb);
        $this->assertSame([128, 64], [$width, $height]);

        //twice as large, for high density screens and printed cards
        $this->assertSame($thumb2x, $picture->getPath(PictureSize::Thumb2x));
        [$width, $height] = getimagesize($thumb2x);
        $this->assertSame([256, 128], [$width, $height]);

        //files are removed with the object
        $object->delete();
        $this->assertFalse(is_file($file));
        $this->assertFalse(is_file($thumb));
        $this->assertFalse(is_file($thumb2x));
        $this->assertFalse((new ObjectPicture($id))->hasPicture());
    }

    /**
     * Test other photos of an object have thumbnails of their own
     */
    public function testGalleryThumbnail(): void
    {
        $object = $this->createObject();
        $id = $object->getId();
        $this->storePicture(new ObjectPicture($id), $id);
        $this->storePicture(new ObjectPicture($id, 2), $id);

        $store_path = GALETTE_PHOTOS_PATH . 'objectslend/objects/';
        $thumb = $store_path . 'thumbs/' . $id . '_128.jpg';
        $other_thumb = $store_path . 'thumbs/' . $id . '-2_128.jpg';
        array_push($this->files, $store_path . $id . '.jpg', $store_path . $id . '-2.jpg', $thumb, $other_thumb);

        $this->assertSame($thumb, (new ObjectPicture($id))->getPath(PictureSize::Thumb));
        $this->assertSame($other_thumb, (new ObjectPicture($id, 2))->getPath(PictureSize::Thumb));

        //removing a photo keeps thumbnails of the others
        $this->assertTrue((new ObjectPicture($id, 2))->delete());
        $this->assertFalse(is_file($other_thumb));
        $this->assertTrue(is_file($thumb));
    }

    /**
     * Uploads follow the plugin maximum size, which Galette does not override
     */
    public function testUploadSize(): void
    {
        $object = $this->createObject();
        $id = $object->getId();
        $this->files[] = GALETTE_PHOTOS_PATH . 'objectslend/objects/' . $id . '.jpg';
        $upload = function (): array {
            $source = sys_get_temp_dir() . '/objectslend-upload-' . uniqid() . '.jpg';
            copy(GALETTE_ROOT . '../tests/fake_image.jpg', $source);
            $this->files[] = $source;
            return ['picture' => new \Slim\Psr7\UploadedFile(
                fileNameOrStream: $source,
                name: 'fake_image.jpg',
                type: 'image/jpeg',
                size: filesize($source),
                error: UPLOAD_ERR_OK
            )];
        };

        $picture = (new ObjectPicture($id))->setMaxLength(1);
        $this->assertFalse($picture->upload($upload(), 'picture', $this->preferences));
        $this->expectLogEntry(\Analog\Analog::ERROR, 'File is too big');
        $this->assertSame(1, $picture->getMaxLength());
        $this->assertFalse((new ObjectPicture($id))->hasPicture());

        //without plugin size, Galette one applies
        $picture = new ObjectPicture($id);
        $this->assertTrue($picture->upload($upload(), 'picture', $this->preferences));
        $this->assertTrue((new ObjectPicture($id))->hasPicture());
    }

    /**
     * Test the default picture is scaled down by pages, no thumbnail is made from it
     */
    public function testDefaultThumbnail(): void
    {
        $object = $this->createObject();

        $picture = $object->getPicture();
        $this->assertFalse($picture->hasPicture());

        //default picture is 512x512
        $this->assertSame(128, $picture->getOptimalWidth());
        $this->assertSame(128, $picture->getOptimalHeight());
        $this->assertSame($picture->getPath(), $picture->getPath(PictureSize::Thumb));
        $this->assertStringEndsWith('/webroot/images/1f5bc.png', $picture->getPath(PictureSize::Thumb));
        $this->assertSame([], glob(GALETTE_PHOTOS_PATH . 'objectslend/objects/thumbs/1f5bc*'));
    }

    /**
     * Test files are removed with objects removed from the list
     */
    public function testRemoveObjects(): void
    {
        $ids = [];
        for ($i = 0; $i < 2; $i++) {
            $id = $this->createObject()->getId();
            $this->storePicture(new ObjectPicture($id), $id);
            (new ObjectPicture($id))->getPath(PictureSize::Thumb);
            $ids[] = $id;
        }
        $id = $this->createObject()->getId();
        $ids[] = $id;

        $store_path = GALETTE_PHOTOS_PATH . 'objectslend/objects/';
        foreach ($ids as $id) {
            $this->files[] = $store_path . $id . '.jpg';
            $this->files[] = $store_path . 'thumbs/' . $id . '_128.jpg';
        }
        $this->assertTrue(is_file($store_path . 'thumbs/' . $ids[0] . '_128.jpg'));

        $objects = new Objects(
            zdb: $this->zdb,
            preferences: $this->preferences,
            login: $this->login
        );
        $objects->removeObjects($ids);

        foreach ($ids as $id) {
            $this->assertFalse(is_file($store_path . $id . '.jpg'));
            $this->assertFalse(is_file($store_path . 'thumbs/' . $id . '_128.jpg'));
        }
    }

    /**
     * Test files are removed with the category
     */
    public function testCategoryDelete(): void
    {
        $category = new LendCategory($this->zdb);
        $category->setName('A category');
        $category->store();
        $id = $category->getId();
        $this->storePicture(new CategoryPicture($id), $id);

        $store_path = GALETTE_PHOTOS_PATH . 'objectslend/categories/';
        $file = $store_path . $id . '.jpg';
        $thumb = $store_path . 'thumbs/' . $id . '_128.jpg';
        $this->files[] = $file;
        $this->files[] = $thumb;

        $this->assertSame($thumb, (new CategoryPicture($id))->getPath(PictureSize::Thumb));
        $this->assertTrue(is_file($thumb));

        $category->delete();
        $this->assertFalse(is_file($file));
        $this->assertFalse(is_file($thumb));
        $this->assertFalse((new CategoryPicture($id))->hasPicture());
    }

    /**
     * Test thumbnails the plugin used to write next to pictures are removed on upgrade
     */
    public function testFormerThumbnailsRemoved(): void
    {
        $kept = [];
        $former = [];
        foreach (['objects', 'categories'] as $directory) {
            $store_path = GALETTE_PHOTOS_PATH . 'objectslend/' . $directory . '/';
            if (!is_dir($store_path)) {
                mkdir($store_path, 0o755, recursive: true);
            }
            $kept[] = $store_path . '99999998.jpg';
            $kept[] = $store_path . '99999998-2.jpg';
            $former[] = $store_path . '99999998_th.jpg';
            $former[] = $store_path . '99999998-2_th.jpg';
            $former[] = $store_path . '1f5bc_th.png';
        }
        foreach ([...$kept, ...$former] as $file) {
            imagejpeg(imagecreatetruecolor(16, 16), $file);
            $this->files[] = $file;
        }

        include_once __DIR__ . '/../../../../../scripts/upgrade-to-1.2.php';
        $updater = new \GaletteObjectsLend\Updates\UpgradeTo12();
        $post_update = new \ReflectionMethod($updater, 'postUpdate');
        $this->assertTrue($post_update->invoke($updater));

        foreach ($former as $file) {
            $this->assertFalse(is_file($file), $file);
        }
        foreach ($kept as $file) {
            $this->assertTrue(is_file($file), $file);
        }
    }
}
