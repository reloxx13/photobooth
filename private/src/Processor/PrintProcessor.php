<?php

namespace Photobooth\Processor;

use GdImage;
use Photobooth\Image;
use RuntimeException;

/**
 * Custom PrintProcessor hook loaded automatically by api/print.php via PSR-4 (private/src/).
 *
 * Compensates for borderless print clipping on Canon SELPHY printers
 * ($config['print']['printer'] === 'Canon', 148 mm landscape postcard stock)
 * by insetting the image horizontally (left ~2/148, right ~4/148) and
 * extending the edge pixels back to the paper edges.
 */
class PrintProcessor
{
    public function __construct(mixed ...$args)
    {
    }

    public function postProcessing(Image $imageHandler, array $vars, array $config, GdImage $source): array
    {
        if ($config['print']['printer'] !== 'Canon') {
            return [$imageHandler, $vars, $config, $source];
        }

        $width = imagesx($source);
        $height = imagesy($source);
        // Measured clipping on landscape SELPHY Postcard stock, 148 mm wide.
        $left = (int) ceil($width * 2 / 148);
        $right = (int) ceil($width * 4 / 148);
        $innerWidth = $width - $left - $right;
        $innerHeight = (int) round($height * $innerWidth / $width);
        if ($innerWidth < 1 || $innerHeight < 1) {
            throw new RuntimeException('Print image is too small for Canon borderless compensation.');
        }

        $top = intdiv($height - $innerHeight, 2);
        $bottom = $height - $top - $innerHeight;
        $result = imagecreatetruecolor($width, $height);
        if (!$result || !imagecopyresampled($result, $source, $left, $top, 0, 0, $innerWidth, $innerHeight, $width, $height)) {
            throw new RuntimeException('Cannot inset the Canon print image.');
        }

        $rightEdge = $left + $innerWidth - 1;
        $bottomEdge = $top + $innerHeight - 1;
        if (!imagecopyresized($result, $result, 0, $top, $left, $top, $left, $innerHeight, 1, $innerHeight)
            || !imagecopyresized($result, $result, $rightEdge + 1, $top, $rightEdge, $top, $right, $innerHeight, 1, $innerHeight)
            || ($top > 0 && !imagecopyresized($result, $result, 0, 0, 0, $top, $width, $top, $width, 1))
            || ($bottom > 0 && !imagecopyresized($result, $result, 0, $bottomEdge + 1, 0, $bottomEdge, $width, $bottom, $width, 1))
        ) {
            throw new RuntimeException('Cannot extend the Canon print image to the paper edges.');
        }

        return [$imageHandler, $vars, $config, $result];
    }
}
