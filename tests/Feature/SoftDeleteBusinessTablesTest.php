<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Quiz;
use App\Models\Take;
use App\Models\TakeAnswer;
use App\Models\Topic;
use App\Models\User;
use App\Repositories\Quiz\QuizInterface;
use Database\Seeders\TopicSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Inertia\Testing\AssertableInertia as Assert;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class SoftDeleteBusinessTablesTest extends TestCase
{
    use RefreshDatabase;

    private function data(): array
    {
        return ['host_id' => null, 'topic_id' => null, 'title' => 'Common quiz', 'slug' => 'common',
            'type' => 1, 'published' => false, 'hsk_version' => '2.0', 'level' => 'HSK1', 'questions' => []];
    }

    public function test_business_records_remain_in_storage_and_history_keeps_its_relations(): void
    {
        $user = User::factory()->create();
        $token = JWTAuth::fromUser($user);
        $topic = Topic::factory()->create();
        $quiz = Quiz::factory()->for($user, 'host')->for($topic)->create();
        $meta = $quiz->metas()->create(['key' => 'level', 'content' => 'HSK1']);
        $question = $quiz->questions()->create(['type' => 'single_choice', 'score' => 1, 'active' => true, 'content' => 'Question']);
        $answer = $question->answers()->create(['quiz_id' => $quiz->id, 'content' => 'Answer', 'active' => true, 'correct' => true]);
        $take = $quiz->takes()->create(['user_id' => $user->id, 'status' => 'completed']);
        $selection = $take->answers()->create(['question_id' => $question->id, 'answer_id' => $answer->id, 'active' => true]);

        foreach ([$selection, $take, $answer, $question, $meta, $quiz, $topic, $user] as $model) {
            $model->delete();
            $this->assertSoftDeleted($model);
            $this->assertNull($model->newQuery()->find($model->id));
        }

        $history = Take::withTrashed()->findOrFail($take->id);
        $this->assertSame($quiz->id, $history->quiz->id);
        $this->assertSame($user->id, $history->user->id);
        $this->assertSame($user->id, $history->quiz->host->id);
        $record = TakeAnswer::withTrashed()->findOrFail($selection->id);
        $this->assertSame($question->id, $record->question->id);
        $this->assertSame($answer->id, $record->answer->id);
        $this->withToken($token)->getJson('/api/v1/auth/profile')->assertJsonPath('message', 'Unauthenticated.');
    }

    public function test_quiz_metadata_can_be_removed_and_reassigned_without_duplicate_keys(): void
    {
        $repository = app(QuizInterface::class);
        $data = $this->data();
        $quiz = $repository->create($data);
        $meta = $quiz->metas()->where('key', 'level')->firstOrFail();

        $repository->update($quiz, array_replace($data, ['level' => null]));
        $this->assertSoftDeleted($meta);
        $repository->update($quiz, array_replace($data, ['level' => 'HSK2']));

        $this->assertSame(1, $quiz->metas()->withTrashed()->where('key', 'level')->count());
        $this->assertDatabaseHas('quiz_meta', ['id' => $meta->id, 'content' => 'HSK2', 'deleted_at' => null]);
    }

    public function test_a_deleted_answer_selection_can_be_saved_again_and_deleted_takes_leave_history(): void
    {
        $user = User::factory()->create();
        $this->withToken(JWTAuth::fromUser($user));
        $quiz = $this->postJson('/api/v1/quizzes', ['title' => 'Practice', 'questions' => [
            ['content' => 'Question', 'answers' => [['content' => 'Yes'], ['content' => 'No']], 'correct_answer_index' => 0],
        ]])->assertCreated()->json('quiz');
        $question = $quiz['questions'][0];
        $take = $this->postJson('/api/v1/quizzes/'.$quiz['id'].'/takes')->assertCreated()->json('take');
        $input = ['question_id' => $question['id'], 'answer_id' => $question['answers'][0]['id']];
        $this->postJson('/api/v1/takes/'.$take['id'].'/answers', $input)->assertJsonPath('take_answer.answer_id', $input['answer_id']);
        $selection = TakeAnswer::query()->sole();
        $selection->delete();
        $input['answer_id'] = $question['answers'][1]['id'];

        $this->postJson('/api/v1/takes/'.$take['id'].'/answers', $input)->assertJsonPath('take_answer.answer_id', $input['answer_id']);

        $this->assertDatabaseCount('take_answer', 1);
        $this->assertDatabaseHas('take_answer', ['id' => $selection->id, 'answer_id' => $input['answer_id'], 'deleted_at' => null]);
        Take::findOrFail($take['id'])->delete();
        $this->getJson('/api/v1/takes')->assertJsonCount(0, 'takes');
        $this->getJson('/api/v1/takes/'.$take['id'])->assertJsonPath('status_code', 404);
    }

    public function test_deleted_attempts_still_protect_question_history(): void
    {
        $quiz = Quiz::factory()->create();
        $take = $quiz->takes()->create(['user_id' => $quiz->host_id, 'status' => 'completed']);
        $take->delete();
        $repository = app(QuizInterface::class);

        $this->assertFalse($repository->delete($quiz));
        $this->assertNotNull($quiz->fresh()->archived_at);
        $this->expectException(ValidationException::class);
        $repository->update($quiz, $this->data());
    }

    public function test_seeders_keep_deleted_default_records_without_recreating_or_restoring_them(): void
    {
        $this->seed([TopicSeeder::class, UserSeeder::class]);
        $topic = Topic::query()->where('slug', 'travel')->firstOrFail();
        $user = User::query()->where('user_name', 'user')->firstOrFail();
        $topic->delete();
        $user->delete();

        $this->seed([TopicSeeder::class, UserSeeder::class]);

        $this->assertSoftDeleted($topic);
        $this->assertSoftDeleted($user);
        $this->assertDatabaseCount('topics', 5);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_deleted_quiz_content_remains_readable_in_a_completed_attempt(): void
    {
        $user = User::factory()->create();
        $this->withToken(JWTAuth::fromUser($user));
        $quiz = Quiz::factory()->create(['published' => true]);
        $question = $quiz->questions()->create(['type' => 'single_choice', 'score' => 1, 'active' => true, 'content' => 'Question']);
        $answer = $question->answers()->create(['quiz_id' => $quiz->id, 'content' => 'Yes', 'active' => true, 'correct' => true]);
        $question->answers()->create(['quiz_id' => $quiz->id, 'content' => 'No', 'active' => true, 'correct' => false]);
        $take = $quiz->takes()->create(['user_id' => $user->id, 'status' => 'completed', 'finished_at' => now(), 'score' => 1]);
        $take->answers()->create(['question_id' => $question->id, 'answer_id' => $answer->id, 'active' => true]);
        $answer->delete();
        $question->delete();
        $quiz->delete();

        $this->getJson('/api/v1/takes/'.$take->id)->assertJsonPath('take.quiz.id', $quiz->id)
            ->assertJsonPath('take.questions.0.content', 'Question')
            ->assertJsonPath('take.questions.0.selected_answer_id', $answer->id)
            ->assertJsonPath('take.questions.0.correct_answer_id', $answer->id);
    }

    public function test_deleted_topics_cannot_be_assigned_to_new_quizzes(): void
    {
        $user = User::factory()->create();
        $topic = Topic::factory()->create(['active' => true]);
        $topic->delete();
        $this->withToken(JWTAuth::fromUser($user));

        $this->postJson('/api/v1/quizzes', ['title' => 'Practice', 'topic_id' => $topic->id, 'questions' => [
            ['content' => 'Question', 'answers' => [['content' => 'Yes'], ['content' => 'No']], 'correct_answer_index' => 0],
        ]])->assertUnprocessable()->assertJsonValidationErrors('topic_id');
        $this->getJson('/api/v1/topics')->assertJsonCount(0, 'topics');
        $this->getJson('/api/v1/quizzes?topic_id='.$topic->id)->assertUnprocessable()->assertJsonValidationErrors('topic_id');
    }

    public function test_admin_can_keep_a_deleted_host_but_cannot_assign_one_to_a_new_quiz(): void
    {
        $this->withoutVite();
        $this->actingAs(Admin::factory()->create(), 'admin');
        $host = User::factory()->create();
        $host->delete();
        $data = array_replace($this->data(), ['host_id' => $host->id]);

        $this->post('/admin/quizzes', $data)->assertSessionHasErrors('host_id');
        $quiz = app(QuizInterface::class)->create($data);
        $this->get('/admin/quizzes/'.$quiz->id.'/edit')->assertInertia(fn (Assert $page) => $page->where('hosts.0.id', $host->id));
        $this->put('/admin/quizzes/'.$quiz->id, array_replace($data, ['title' => 'Retained host']))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'host_id' => $host->id, 'title' => 'Retained host']);
    }
}
