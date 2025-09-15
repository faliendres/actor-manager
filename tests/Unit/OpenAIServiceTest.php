<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\OpenAIService;
use App\Exceptions\OpenAIException;
use Illuminate\Support\Facades\Http;

class OpenAIServiceTest extends TestCase
{
    private OpenAIService $service;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.openai.api_key' => 'test-api-key']);
        $this->service = new OpenAIService();
    }

    public function test_throws_exception_when_api_key_missing()
    {
        config(['services.openai.api_key' => '']);

        $this->expectException(\InvalidArgumentException::class);
        new OpenAIService();
    }

    public function test_extract_actor_info_success()
    {
        $mockResponse = [
            'choices' => [
                [
                    'message' => [
                        'content' => json_encode([
                            'first_name' => 'John',
                            'last_name' => 'Doe',
                            'address' => '123 Main St',
                            'height' => '6ft',
                            'weight' => '180lbs',
                            'gender' => 'Male',
                            'age' => 30
                        ])
                    ]
                ]
            ]
        ];

        Http::fake([
            'api.openai.com/*' => Http::response($mockResponse, 200)
        ]);

        $result = $this->service->extractActorInfo('John Doe lives at 123 Main St');

        $this->assertEquals('John', $result['first_name']);
        $this->assertEquals('Doe', $result['last_name']);
        $this->assertEquals('123 Main St', $result['address']);
    }

    public function test_throws_exception_when_required_fields_missing()
    {
        $mockResponse = [
            'choices' => [
                [
                    'message' => [
                        'content' => json_encode([
                            'first_name' => 'John',
                            // Missing last_name and address
                        ])
                    ]
                ]
            ]
        ];

        Http::fake([
            'api.openai.com/*' => Http::response($mockResponse, 200)
        ]);

        $this->expectException(OpenAIException::class);
        $this->expectExceptionMessage('Missing required fields');

        $this->service->extractActorInfo('Incomplete description');
    }
}
