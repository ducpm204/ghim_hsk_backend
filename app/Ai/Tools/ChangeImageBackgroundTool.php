<?php

namespace App\Ai\Tools;

use App\Components\CommonComponent;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class ChangeImageBackgroundTool implements Tool
{
    /**
     * Get the description of the tool's purpose.
     */
    public function description(): Stringable|string
    {
        return 'Changes the background of the provided image to a specified color (e.g., yellow) and returns the Markdown image link of the modified image.';
    }

    /**
     * Execute the tool.
     */
    public function handle(Request $request): Stringable|string
    {
        $imagePathInput = $request['image_path'] ?? '';
        $color = strtolower($request['color'] ?? 'yellow');

        if (empty($imagePathInput)) {
            return 'Error: image_path is required.';
        }

        // Clean path: extract relative path inside public disk
        // If imagePathInput is e.g. "http://localhost/storage/chatbot/file.jpg" or "/storage/chatbot/file.jpg"
        $path = $imagePathInput;
        if (str_contains($path, '/storage/')) {
            $path = substr($path, strpos($path, '/storage/') + 9);
        }
        $path = ltrim($path, '/');

        if (! Storage::disk('public')->exists($path)) {
            Log::channel('chatbot')->error("ChangeImageBackgroundTool: File not found at {$path} (input: {$imagePathInput})");

            return 'Error: Image file not found on server.';
        }

        $fullPath = Storage::disk('public')->path($path);

        try {
            $info = @getimagesize($fullPath);
            if (! $info) {
                return 'Error: Invalid image file.';
            }

            $mime = $info['mime'];
            if (str_contains($mime, 'png')) {
                $source = @imagecreatefrompng($fullPath);
            } elseif (str_contains($mime, 'jpeg') || str_contains($mime, 'jpg')) {
                $source = @imagecreatefromjpeg($fullPath);
            } elseif (str_contains($mime, 'webp')) {
                $source = @imagecreatefromwebp($fullPath);
            } elseif (str_contains($mime, 'gif')) {
                $source = @imagecreatefromgif($fullPath);
            } else {
                return "Error: Unsupported image type ({$mime}).";
            }

            if (! $source) {
                return 'Error: Failed to read the image.';
            }

            $width = imagesx($source);
            $height = imagesy($source);

            // Resize if image is too large (max 800px width/height) to optimize pixel loop speed
            $maxDim = 800;
            if ($width > $maxDim || $height > $maxDim) {
                $ratio = $width / $height;
                if ($ratio > 1) {
                    $newWidth = $maxDim;
                    $newHeight = (int) ($maxDim / $ratio);
                } else {
                    $newHeight = $maxDim;
                    $newWidth = (int) ($maxDim * $ratio);
                }

                $resized = imagecreatetruecolor($newWidth, $newHeight);
                imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                imagedestroy($source);
                $source = $resized;
                $width = $newWidth;
                $height = $newHeight;
            }

            // Create target image
            $target = imagecreatetruecolor($width, $height);

            // Resolve background color (RGB)
            $rgb = [251, 191, 36]; // Default Amber Yellow (#FBBF24)
            if ($color === 'yellow' || $color === 'vàng' || $color === '#ffff00') {
                $rgb = [255, 235, 59]; // Bright Yellow
            } elseif ($color === 'red' || $color === 'đỏ') {
                $rgb = [239, 68, 68];
            } elseif ($color === 'blue' || $color === 'xanh') {
                $rgb = [59, 130, 246];
            } elseif ($color === 'green' || $color === 'xanh lá') {
                $rgb = [34, 197, 94];
            }

            $newBgColor = imagecolorallocate($target, $rgb[0], $rgb[1], $rgb[2]);
            imagefill($target, 0, 0, $newBgColor);

            // Get background color of the source image from pixel (0, 0)
            $bgPixelColorIndex = imagecolorat($source, 0, 0);
            $bgR = ($bgPixelColorIndex >> 16) & 0xFF;
            $bgG = ($bgPixelColorIndex >> 8) & 0xFF;
            $bgB = $bgPixelColorIndex & 0xFF;

            // Threshold for color similarity matching
            $tolerance = 60; // Standard tolerance for background detection

            for ($x = 0; $x < $width; $x++) {
                for ($y = 0; $y < $height; $y++) {
                    $pixelColor = imagecolorat($source, $x, $y);
                    $r = ($pixelColor >> 16) & 0xFF;
                    $g = ($pixelColor >> 8) & 0xFF;
                    $b = $pixelColor & 0xFF;
                    $alpha = ($pixelColor >> 24) & 0x7F;

                    // If pixel has alpha transparency (PNG), fill with new bg color
                    if ($alpha > 100) {
                        imagesetpixel($target, $x, $y, $newBgColor);

                        continue;
                    }

                    // Calculate distance to original background color
                    $distance = sqrt(pow($r - $bgR, 2) + pow($g - $bgG, 2) + pow($b - $bgB, 2));

                    if ($distance < $tolerance) {
                        // Replace color with yellow background color
                        imagesetpixel($target, $x, $y, $newBgColor);
                    } else {
                        // Keep original pixel color
                        imagesetpixel($target, $x, $y, $pixelColor);
                    }
                }
            }

            // Generate filename and save as JPEG using CommonComponent
            $newFileName = CommonComponent::uploadFileName('jpg');

            ob_start();
            imagejpeg($target, null, 90);
            $imgData = ob_get_clean();

            $savedPath = CommonComponent::uploadContent('chatbot', $imgData, $newFileName);

            imagedestroy($source);
            imagedestroy($target);

            if (! $savedPath) {
                return 'Error: Failed to save processed image.';
            }

            $publicUrl = CommonComponent::getFullUrl($savedPath);

            return "![Processed Image]({$publicUrl})";

        } catch (\Throwable $e) {
            Log::channel('chatbot')->error('ChangeImageBackgroundTool error: '.$e->getMessage()."\n".$e->getTraceAsString());

            return 'Error: Failed to process image due to internal error.';
        }
    }

    /**
     * Get the tool's schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'image_path' => $schema->string()->description('The public path or URL of the image to modify (e.g. chatbot/xxx.png or /storage/chatbot/xxx.jpg)')->required(),
            'color' => $schema->string()->description('The background color to apply, e.g., yellow, red, blue, green')->required(),
        ];
    }
}
