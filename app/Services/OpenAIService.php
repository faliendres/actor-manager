<?php

namespace App\Services;

use App\Services\Contracts\OpenAIServiceInterface;
use App\Exceptions\OpenAIException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAIService implements OpenAIServiceInterface
{
    private string $apiKey;
    private string $baseUrl = 'https://api.openai.com/v1';

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');

        if (empty($this->apiKey)) {
            throw new \InvalidArgumentException('OpenAI API key not configured');
        }
    }

    public function extractActorInfo(string $description): array
    {
        $prompt = $this->buildPrompt($description);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->baseUrl . '/chat/completions', [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a helpful assistant that extracts structured information about actors from descriptions. Return ONLY valid JSON.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.1,
                'max_tokens' => 500
            ]);

            if (!$response->successful()) {
                throw new OpenAIException('OpenAI API request failed: ' . $response->body());
            }

            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? '';

            return $this->parseResponse($content);

        } catch (\Exception $e) {
            Log::error('OpenAI API Error: ' . $e->getMessage());
            throw new OpenAIException('Failed to process actor information: ' . $e->getMessage());
        }
    }

    private function buildPrompt(string $description): string
    {
        return "Extract the following information from this actor description and return it as JSON:
        - first_name (string, required)
        - last_name (string, required)
        - address (string, required)
        - height (string, optional)
        - weight (string, optional)
        - gender (string, optional)
        - age (integer, optional)

        Description: {$description}

        Return ONLY the JSON object, no additional text.";
    }

    private function parseResponse(string $content): array
    {
        $content = trim($content);

        // Remove code block markers if present
        $content = preg_replace('/^```json\s*/', '', $content);
        $content = preg_replace('/\s*```$/', '', $content);

        $data = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new OpenAIException('Invalid JSON response from OpenAI');
        }

        // Validate required fields
        $requiredFields = ['first_name', 'last_name', 'address'];
        $missingFields = [];

        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                $missingFields[] = $field;
            }
        }

        if (!empty($missingFields)) {
            throw new OpenAIException('Missing required fields: ' . implode(', ', $missingFields));
        }

        return [
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'address' => $data['address'],
            'height' => $data['height'] ?? null,
            'weight' => $data['weight'] ?? null,
            'gender' => $data['gender'] ?? null,
            'age' => isset($data['age']) ? (int)$data['age'] : null,
        ];
    }
}
