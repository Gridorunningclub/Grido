<?php

/**
 * Ottimizza un file immagine sul posto per il web mantenendo lo stesso nome file e UUID Kirby.
 * - Ridimensiona proporzionalmente a lato massimo 1920px (preservando orientamento EXIF)
 * - Comprime JPEG (qualità 80, progressivo), WebP (qualità 82) e PNG (compressione 9)
 * - Sostituisce il file originale solo se il risultato è effettivamente più leggero
 * - Salta SVG e GIF animate per non perdere vettorialità o animazioni
 */
function gridoOptimizeImageForWeb(string $path, int $maxDim = 1920, int $jpegQuality = 80, int $webpQuality = 82): bool
{
  if (!is_file($path) || !is_readable($path) || !is_writable($path)) {
    return false;
  }

  $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
  if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
    return false;
  }

  $info = @getimagesize($path);
  if (!$info || empty($info[0]) || empty($info[1])) {
    return false;
  }

  [$srcW, $srcH, $type] = $info;
  $origSize = filesize($path);

  $src = match ($type) {
    IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
    IMAGETYPE_PNG  => @imagecreatefrompng($path),
    IMAGETYPE_WEBP => @imagecreatefromwebp($path),
    default        => false,
  };

  if (!$src) {
    return false;
  }

  // Fix EXIF orientation for JPEGs before stripping metadata
  if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
    $exif = @exif_read_data($path);
    $orientation = (int) ($exif['Orientation'] ?? 1);
    $rotated = match ($orientation) {
      3 => imagerotate($src, 180, 0),
      6 => imagerotate($src, -90, 0),
      8 => imagerotate($src, 90, 0),
      default => null,
    };
    if ($rotated) {
      $src = $rotated;
      $srcW = imagesx($src);
      $srcH = imagesy($src);
    }
  }

  $scale = min(1.0, $maxDim / max($srcW, $srcH));
  $dstW = max(1, (int) round($srcW * $scale));
  $dstH = max(1, (int) round($srcH * $scale));

  if ($scale < 1.0) {
    $dst = imagecreatetruecolor($dstW, $dstH);
    if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
      imagealphablending($dst, false);
      imagesavealpha($dst, true);
      $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
      imagefilledrectangle($dst, 0, 0, $dstW, $dstH, $transparent);
    }
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);
  } else {
    $dst = $src;
    if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
      imagesavealpha($dst, true);
    }
  }

  $tmp = $path . '.opt.tmp';
  $saved = false;

  if ($type === IMAGETYPE_JPEG) {
    imageinterlace($dst, true);
    $saved = @imagejpeg($dst, $tmp, $jpegQuality);
  } elseif ($type === IMAGETYPE_WEBP) {
    $saved = @imagewebp($dst, $tmp, $webpQuality);
  } elseif ($type === IMAGETYPE_PNG) {
    $saved = @imagepng($dst, $tmp, 9, PNG_ALL_FILTERS);
  }

  if (!$saved || !is_file($tmp)) {
    @unlink($tmp);
    return false;
  }

  $newSize = filesize($tmp);
  if ($newSize > 0 && ($newSize < $origSize || $scale < 1.0)) {
    @rename($tmp, $path);
    return true;
  }

  @unlink($tmp);
  return false;
}

return [
  'hooks' => [
    'file.create:after' => function ($file) {
      if ($file->type() === 'image') {
        gridoOptimizeImageForWeb($file->root());
      }
    },
    'file.replace:after' => function ($newFile) {
      if ($newFile->type() === 'image') {
        gridoOptimizeImageForWeb($newFile->root());
      }
    },
  ],
];
