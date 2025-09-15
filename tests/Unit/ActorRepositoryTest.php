<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Actor;
use App\Repositories\ActorRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ActorRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private ActorRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new ActorRepository();
    }

    public function test_can_create_actor()
    {
        $data = [
            'email' => 'test@example.com',
            'description' => 'Test description',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'address' => '123 Main St',
            'height' => '6ft',
            'weight' => '180lbs',
            'gender' => 'Male',
            'age' => 30
        ];

        $actor = $this->repository->create($data);

        $this->assertInstanceOf(Actor::class, $actor);
        $this->assertEquals('test@example.com', $actor->email);
        $this->assertEquals('John', $actor->first_name);
    }

    public function test_can_find_by_email()
    {
        Actor::factory()->create(['email' => 'test@example.com']);

        $actor = $this->repository->findByEmail('test@example.com');

        $this->assertNotNull($actor);
        $this->assertEquals('test@example.com', $actor->email);
    }

    public function test_exists_by_email_or_description()
    {
        Actor::factory()->create([
            'email' => 'test@example.com',
            'description' => 'Unique description'
        ]);

        $this->assertTrue($this->repository->existsByEmailOrDescription('test@example.com', 'other'));
        $this->assertTrue($this->repository->existsByEmailOrDescription('other@example.com', 'Unique description'));
        $this->assertFalse($this->repository->existsByEmailOrDescription('new@example.com', 'New description'));
    }
}
