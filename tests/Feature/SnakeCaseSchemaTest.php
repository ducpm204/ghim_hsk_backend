<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Domain\User\Infrastructure\UserInfrastructure;
use App\Enums\TakeStatus;
use App\Http\Resources\Api\Quiz\TakeAnswerResource;
use App\Http\Resources\Api\Quiz\TakeResource;
use App\Models\Quiz;
use App\Models\QuizMeta;
use App\Models\User;
use Database\Seeders\QuizSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

final class SnakeCaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_factory_credentials_and_login_use_renamed_columns(): void
    {
        $user = User::factory()->create();

        $this->assertTrue(Hash::check('password', $user->getAuthPassword()));
        $this->assertArrayNotHasKey('password_hash', $user->toArray());
        $this->assertNotNull($user->registered_at);

        $this->postJson('/api/v1/auth/login', [
            'user_name' => $user->user_name,
            'password' => 'password',
        ])->assertOk()->assertJsonFragment(['user_name' => $user->user_name]);

        $repository = app(UserInfrastructure::class);
        $this->assertTrue($repository->saveLastLogin($user));
        $this->assertNotNull($user->refresh()->last_login);
        $this->assertTrue($repository->findById($user->id)->is($user));
    }

    public function test_quiz_flow_relationships_and_resources_use_renamed_columns(): void
    {
        $this->freezeTime();
        $this->seed([UserSeeder::class, QuizSeeder::class]);
        $user = User::query()->where('user_name', 'admin')->firstOrFail();
        $quiz = Quiz::query()->where('host_id', $user->id)->firstOrFail();
        $question = $quiz->questions()->firstOrFail();
        $correct = $question->answers()->where('correct', true)->firstOrFail();
        $incorrect = $question->answers()->where('correct', false)->firstOrFail();
        $meta = QuizMeta::create(['quiz_id' => $quiz->id, 'key' => 'level', 'content' => 'N5']);

        $this->assertTrue($quiz->host->is($user));
        $this->assertTrue($meta->quiz->is($quiz));
        $this->assertTrue($quiz->metas->contains($meta));
        $this->assertTrue($question->quiz->is($quiz));
        $this->assertTrue($correct->quiz->is($quiz));
        $this->assertTrue($correct->question->is($question));
        $this->assertTrue($quiz->answers->contains($correct));

        $take = $quiz->takes()->create([
            'user_id' => $user->id,
            'status' => TakeStatus::IN_PROGRESS,
            'score' => 0,
            'published' => false,
            'created_at' => now(),
            'started_at' => now(),
        ]);
        $this->assertTrue($take->user->is($user));
        $this->assertTrue($take->quiz->is($quiz));
        $this->assertTrue($quiz->takes()->get()->contains($take));
        $this->assertNotNull($take->created_at);
        $this->assertNotNull($take->started_at);
        $this->assertSame('in_progress', $take->status);

        $takeAnswer = $take->answers()->create([
            'question_id' => $question->id,
            'answer_id' => $correct->id,
            'active' => true,
            'created_at' => now(),
        ]);
        $this->assertTrue($takeAnswer->take->is($take));
        $this->assertTrue($takeAnswer->question->is($question));
        $this->assertTrue($takeAnswer->answer->is($correct));
        $this->assertTrue($question->takeAnswers->contains($takeAnswer));
        $this->assertTrue($correct->takeAnswers->contains($takeAnswer));
        $this->assertSame($take->id, (new TakeAnswerResource($takeAnswer))->resolve()['take_id']);
        $this->assertSame($correct->id, (new TakeAnswerResource($takeAnswer))->resolve()['answer_id']);
        $this->assertSame($quiz->id, (new TakeResource($take))->resolve()['quiz_id']);

        JWTAuth::shouldReceive('user')->once()->andReturn($user);

        $this->withoutMiddleware()->putJson('/api/v1/takes/'.$take->id.'/finish')
            ->assertJsonPath('data.status', 'completed')
            ->assertJsonPath('data.score', 10);

        $this->assertDatabaseHas('take', [
            'id' => $take->id,
            'status' => 'completed',
            'score' => 10,
            'published' => true,
        ]);
        $this->assertNotNull($take->refresh()->finished_at);
    }

    public function test_take_answer_unique_constraint_uses_renamed_columns(): void
    {
        $this->seed([UserSeeder::class, QuizSeeder::class]);
        $user = User::query()->where('user_name', 'admin')->firstOrFail();
        $quiz = Quiz::query()->firstOrFail();
        $question = $quiz->questions()->firstOrFail();
        $answer = $question->answers()->firstOrFail();
        $take = $quiz->takes()->create([
            'user_id' => $user->id,
            'status' => TakeStatus::IN_PROGRESS,
            'score' => 0,
            'published' => false,
            'created_at' => now(),
            'started_at' => now(),
        ]);
        $take->answers()->create([
            'question_id' => $question->id,
            'answer_id' => $answer->id,
            'active' => true,
            'created_at' => now(),
        ]);

        $this->expectException(UniqueConstraintViolationException::class);
        $take->answers()->create([
            'question_id' => $question->id,
            'answer_id' => $answer->id,
            'active' => true,
            'created_at' => now(),
        ]);
    }
}
