<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Actor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

class ActorSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_submission_form()
    {
        $response = $this->get(route('actors.create'));

        $response->assertStatus(200);
        $response->assertSee('Submit Actor Information');
    }

    public function test_can_view_actors_list()
    {
        Actor::factory()->create(['first_name' => 'John']);

        $response = $this->get(route('actors.index'));

        $response->assertStatus(200);
        $response->assertSee('John');
    }

    public function test_api_endpoint_returns_correct_message()
    {
        $response = $this->get('/api/actors/prompt-validation');

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Please enter your first name and last name, and also provide your address.'
        ]);
    }

    public function test_form_validation_requires_email_and_description()
    {
        $response = $this->post(route('actors.store'), []);

        $response->assertSessionHasErrors(['email', 'description']);
    }

    public function test_successful_submission_with_mocked_openai()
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

        $response = $this->post(route('actors.store'), [
            'email' => 'john@example.com',
            'description' => 'John Doe is a 30-year-old male actor who lives at 123 Main St'
        ]);

        $response->assertRedirect(route('actors.index'));
        $this->assertDatabaseHas('actors', [
            'email' => 'john@example.com',
            'first_name' => 'John',
            'last_name' => 'Doe'
        ]);
    }
}
