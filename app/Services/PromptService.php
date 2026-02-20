<?php

namespace App\Services;

use App\Models\PromptTemplate;
use Illuminate\Support\Facades\Log;

class PromptService
{
    public function getPrompt(string $slug, array $providedReplacements = []): string
    {
        // Fetch the template using the slug
        $promptTemplate = PromptTemplate::where('slug', $slug)->with('replacements')->first();

        if (!$promptTemplate) {
            throw new \Exception("Prompt with slug {$slug} not found.");
        }

        $replacementsFromDB = $promptTemplate->replacements;

        $finalReplacements = [];
        foreach ($replacementsFromDB as $replacement) {
            $variable = '{{' . $replacement->variable . '}}';

            if (isset($providedReplacements[$replacement->variable])) {
                $finalReplacements[$variable] = $providedReplacements[$replacement->variable];
            } else {
                // Use eval to execute the Eloquent query
                try {
                    $finalReplacements[$variable] = eval('return ' . $replacement->eloquent_query . ';');
                } catch (\Exception $e) {
                    throw new \Exception("Error processing replacement for variable {$variable}: " . $e->getMessage());
                }
            }
        }


        // Replace the variables in the prompt text
        $prompt = str_replace(array_keys($finalReplacements), array_values($finalReplacements), $promptTemplate->text);
        $prompt .= "/n {$promptTemplate->output_structure}";
//        Log::channel('prompts')->info("Prompt: {$prompt}");
        return $prompt;
    }
}
