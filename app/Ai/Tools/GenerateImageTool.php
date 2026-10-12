<?php

namespace App\Ai\Tools;

use App\Components\CommonComponent;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Log;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Image;
use Laravel\Ai\Tools\Request;
use Stringable;

class GenerateImageTool implements Tool
{
    /**
     * Get the description of the tool's purpose.
     */
    public function description(): Stringable|string
    {
        return 'Generates a new image based on a prompt (such as a pokemon coloring page, cartoon drawing, scenery, etc.) and returns the Markdown image link of the generated image.';
    }

    /**
     * Execute the tool.
     */
    public function handle(Request $request): Stringable|string
    {
        $prompt = $request['prompt'] ?? '';

        if (empty($prompt)) {
            return 'Error: prompt is required.';
        }

        try {
            // Generate the image using Laravel AI Image facade
            $response = Image::of($prompt)->generate();

            // Save the generated image to public disk under chatbot folder
            $newFileName = CommonComponent::uploadFileName('png');

            // Get the raw image data (binary string)
            $imgData = (string) $response->firstImage();

            $savedPath = CommonComponent::uploadContent('chatbot', $imgData, $newFileName);

            if (! $savedPath) {
                return 'Error: Failed to save generated image to storage.';
            }

            $publicUrl = CommonComponent::getFullUrl($savedPath);

            return "![Generated Image]({$publicUrl})";

        } catch (\Throwable $e) {
            Log::channel('chatbot')->error('GenerateImageTool error: '.$e->getMessage()."\n".$e->getTraceAsString());

            return 'Error: Failed to generate image: '.$e->getMessage();
        }
    }

    /**
     * Get the tool's schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'prompt' => $schema->string()->description('The detailed prompt describing the image to generate, e.g. "a cute chibi pokemon charizard coloring page, black and white outline, clear lines"')->required(),
        ];
    }
}
