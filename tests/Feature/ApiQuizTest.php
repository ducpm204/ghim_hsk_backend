<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

final class ApiQuizTest extends TestCase
{
    use RefreshDatabase;

    private function loginUser(?User $user = null): User
    {
        $user ??= User::factory()->create();
        $this->app['auth']->forgetGuards();
        $this->withToken(JWTAuth::fromUser($user));

        return $user;
    }

    public function test_intro_level_is_supported_and_advanced_level_is_rejected(): void
    {
        $this->loginUser();
        $payload = $this->payload();
        $payload['level'] = 'HSK0';
        $this->postJson('/api/v1/quizzes', $payload)->assertSuccessful();
        $this->getJson('/api/v1/quizzes?level=HSK0')->assertJsonCount(1, 'quizzes');
        $this->getJson('/api/v1/quizzes?level=HSK7-9')->assertStatus(422);
        $payload['level'] = 'HSK7-9';
        $this->postJson('/api/v1/quizzes', $payload)->assertStatus(422);
    }

    private function payload(string $title = '中文 HSK'): array
    {
        return ['title' => $title, 'summary' => 'Practice', 'level' => 'HSK1', 'questions' => [
            ['content' => '你好 means?', 'answers' => [['content' => 'Hello'], ['content' => 'Bye']], 'correct_answer_index' => 0],
            ['content' => '谢谢 means?', 'answers' => [['content' => 'Sorry'], ['content' => 'Thanks']], 'correct_answer_index' => 1],
        ]];
    }

    private function createQuiz(string $title = '中文 HSK'): array
    {
        return $this->postJson('/api/v1/quizzes', $this->payload($title))->assertCreated()->assertJsonMissingPath('data')->assertJsonPath('status_code', 201)->json('quiz');
    }

    public function test_guest_cannot_access_quiz_endpoints(): void
    {
        foreach (['/quizzes', '/quizzes/1', '/topics', '/takes', '/takes/1'] as $url) {
            $this->getJson('/api/v1'.$url)->assertJsonPath('status_code', 500)->assertJsonPath('message', 'Unauthenticated.');
        }
        $this->postJson('/api/v1/quizzes', $this->payload())->assertJsonPath('message', 'Unauthenticated.');
    }

    public function test_create_publishes_atomic_quiz_without_exposing_keys_or_accepting_host(): void
    {
        $user = $this->loginUser();
        $payload = $this->payload();
        $payload['host_id'] = 999;
        $quiz = $this->postJson('/api/v1/quizzes', $payload)->assertCreated()
            ->assertJsonPath('quiz.host.id', $user->id)->assertJsonPath('quiz.score', 2)
            ->assertJsonCount(2, 'quiz.questions')->assertJsonMissingPath('quiz.questions.0.answers.0.correct')->json('quiz');
        $this->assertDatabaseHas('quiz', ['id' => $quiz['id'], 'host_id' => $user->id, 'published' => true, 'score' => 2]);
        $this->assertDatabaseHas('quiz_meta', ['quiz_id' => $quiz['id'], 'key' => 'level', 'content' => 'HSK1']);
        $this->assertDatabaseCount('quiz_question', 2);
        $this->assertDatabaseCount('quiz_answer', 4);
        $this->assertSame(2, Quiz::findOrFail($quiz['id'])->answers()->where('correct', true)->count());
    }

    public function test_invalid_quiz_payloads_leave_no_partial_records(): void
    {
        $this->loginUser();
        $invalid = $this->payload();
        $invalid['questions'][0]['correct_answer_index'] = 3;
        $this->postJson('/api/v1/quizzes', $invalid)->assertUnprocessable()->assertJsonValidationErrors('questions.0.correct_answer_index');
        foreach ([
            ['title' => str_repeat('a', 76)], ['level' => 'HSK9'], ['summary' => str_repeat('😀', 70)],
            ['questions' => []], ['questions' => array_fill(0, 31, $this->payload()['questions'][0])],
        ] as $change) {
            $this->postJson('/api/v1/quizzes', array_replace($this->payload(), $change))->assertUnprocessable();
        }
        $invalid = $this->payload();
        $invalid['questions'][0]['answers'] = [['content' => 'Only']];
        $this->postJson('/api/v1/quizzes', $invalid)->assertUnprocessable()->assertJsonValidationErrors('questions.0.answers');
        $this->assertDatabaseCount('quiz', 0);
        $this->assertDatabaseCount('quiz_question', 0);
        $this->assertDatabaseCount('quiz_answer', 0);
    }

    public function test_common_quiz_is_readable_and_playable_but_is_not_owned_by_the_learner(): void
    {
        $this->loginUser();
        $common = $this->createQuiz('Common quiz');
        Quiz::findOrFail($common['id'])->update(['host_id' => null]);
        $own = $this->createQuiz('My quiz');

        $this->getJson('/api/v1/quizzes?q=Common')->assertOk()->assertJsonCount(1, 'quizzes')
            ->assertJsonPath('quizzes.0.id', $common['id'])->assertJsonPath('quizzes.0.host', null);
        $this->getJson('/api/v1/quizzes/'.$common['id'])->assertOk()->assertJsonPath('quiz.host', null);
        $this->getJson('/api/v1/quizzes?mine=1')->assertJsonCount(1, 'quizzes')->assertJsonPath('quizzes.0.id', $own['id']);
        $this->getJson('/api/v1/quizzes?common=1')->assertJsonCount(1, 'quizzes')->assertJsonPath('quizzes.0.id', $common['id']);
        $this->getJson('/api/v1/quizzes?common=bad')->assertUnprocessable()->assertJsonValidationErrors('common');
        $this->postJson('/api/v1/quizzes/'.$common['id'].'/takes')->assertCreated();
    }

    public function test_topics_are_active_ordered_and_can_be_used_to_create_and_filter_quizzes(): void
    {
        $this->loginUser();
        $second = Topic::factory()->create(['name' => 'Travel', 'sort_order' => 2]);
        $first = Topic::factory()->create(['name' => 'Study', 'sort_order' => 1]);
        $inactive = Topic::factory()->create(['active' => false, 'sort_order' => 0]);

        $this->getJson('/api/v1/topics')->assertOk()->assertJsonCount(2, 'topics')
            ->assertJsonPath('topics.0', ['id' => $first->id, 'name' => $first->name, 'slug' => $first->slug])
            ->assertJsonPath('topics.1.id', $second->id)->assertJsonMissingPath('topics.0.active');
        $quiz = $this->postJson('/api/v1/quizzes', $this->payload() + ['topic_id' => $first->id])
            ->assertCreated()->assertJsonPath('quiz.topic.id', $first->id)->json('quiz');
        $this->getJson('/api/v1/quizzes?topic_id='.$first->id)->assertJsonCount(1, 'quizzes')->assertJsonPath('quizzes.0.id', $quiz['id']);
        $this->getJson('/api/v1/quizzes?topic_id='.$second->id)->assertJsonCount(0, 'quizzes');
        $this->postJson('/api/v1/quizzes', $this->payload() + ['topic_id' => $inactive->id])
            ->assertUnprocessable()->assertJsonValidationErrors('topic_id');
        Topic::query()->update(['active' => false]);
        $this->getJson('/api/v1/topics')->assertJsonPath('topics', []);
    }

    public function test_library_filters_ownership_level_search_and_hides_unpublished_or_scheduled(): void
    {
        $this->freezeTime();
        $owner = $this->loginUser();
        $own = $this->createQuiz('我喜欢中文');
        $hidden = $this->createQuiz('Hidden');
        Quiz::findOrFail($hidden['id'])->update(['published' => false]);
        $future = $this->createQuiz('Future');
        Quiz::findOrFail($future['id'])->update(['starts_at' => now()->addDay()]);
        $this->loginUser();
        $this->createQuiz('English');
        $this->loginUser($owner);
        $this->getJson('/api/v1/quizzes?mine=1')->assertJsonCount(1, 'quizzes')->assertJsonPath('quizzes.0.id', $own['id'])->assertJsonPath('meta.total', 1)->assertJsonMissingPath('quizzes.0.questions');
        $this->getJson('/api/v1/quizzes?q='.urlencode('中文').'&level=HSK1')->assertJsonCount(1, 'quizzes');
        $this->getJson('/api/v1/quizzes?level=HSK2')->assertJsonCount(0, 'quizzes');
        $this->getJson('/api/v1/quizzes?q=%25')->assertJsonCount(0, 'quizzes');
        $this->getJson('/api/v1/quizzes?page=0')->assertUnprocessable();
        $this->getJson('/api/v1/quizzes/'.$hidden['id'])->assertJsonPath('status_code', 404);
        $this->postJson('/api/v1/quizzes/'.$future['id'].'/takes')->assertJsonPath('status_code', 404);
    }

    public function test_duplicate_trimmed_answers_are_rejected_without_partial_quiz_records(): void
    {
        $this->loginUser();
        $payload = $this->payload();
        $payload['questions'][0]['answers'] = [['content' => '  Hello  '], ['content' => 'Hello']];

        $this->postJson('/api/v1/quizzes', $payload)->assertUnprocessable()->assertJsonValidationErrors('questions.0.answers');
        $this->assertDatabaseCount('quiz', 0);
        $this->assertDatabaseCount('quiz_question', 0);
        $this->assertDatabaseCount('quiz_answer', 0);
    }

    public function test_answers_are_case_sensitive_and_may_repeat_across_different_questions(): void
    {
        $this->loginUser();
        $payload = $this->payload();
        $payload['questions'][0]['answers'] = [['content' => 'US'], ['content' => 'us']];
        $payload['questions'][1]['answers'] = [['content' => 'US'], ['content' => 'us']];

        $this->postJson('/api/v1/quizzes', $payload)->assertCreated()->assertJsonCount(2, 'quiz.questions');
        $this->assertDatabaseCount('quiz', 1);
        $this->assertDatabaseCount('quiz_answer', 4);
    }

    public function test_answer_save_review_scoring_finish_retry_and_history_are_owned(): void
    {
        $owner = $this->loginUser();
        $quiz = $this->createQuiz();
        $this->getJson('/api/v1/quizzes/'.$quiz['id'])->assertJsonMissingPath('quiz.questions.0.answers.0.correct');
        $take = $this->postJson('/api/v1/quizzes/'.$quiz['id'].'/takes')->assertCreated()->json('take');
        $question = $quiz['questions'][0];
        $this->postJson('/api/v1/takes/'.$take['id'].'/answers', ['question_id' => $question['id'], 'answer_id' => $question['answers'][1]['id']])->assertOk();
        $this->postJson('/api/v1/takes/'.$take['id'].'/answers', ['question_id' => $question['id'], 'answer_id' => $question['answers'][0]['id']])->assertOk();
        $this->assertDatabaseCount('take_answer', 1);
        $this->getJson('/api/v1/takes/'.$take['id'])->assertJsonPath('take.answered_count', 1)->assertJsonPath('take.correct_count', 0)->assertJsonPath('take.questions.0.correct_answer_id', null);
        $finished = $this->putJson('/api/v1/takes/'.$take['id'].'/finish')->assertOk()
            ->assertJsonPath('take.score', 1)->assertJsonPath('take.max_score', 2)->assertJsonPath('take.correct_count', 1)
            ->assertJsonPath('take.total_questions', 2)->assertJsonPath('take.status', 'completed')
            ->assertJsonPath('take.questions.0.correct_answer_id', $question['answers'][0]['id'])->json('take');
        $this->putJson('/api/v1/takes/'.$take['id'].'/finish')->assertJsonPath('take.finished_at', $finished['finished_at'])->assertJsonPath('take.score', 1);
        $this->postJson('/api/v1/takes/'.$take['id'].'/answers', ['question_id' => $question['id'], 'answer_id' => $question['answers'][1]['id']])->assertJsonPath('status_code', 404);
        $this->getJson('/api/v1/takes')->assertJsonPath('meta.total', 1)->assertJsonPath('takes.0.correct_count', 1)->assertJsonMissingPath('takes.0.questions');
        $this->assertDatabaseHas('take', ['id' => $take['id'], 'user_id' => $owner->id, 'score' => 1, 'status' => 'completed']);
        $this->loginUser();
        $this->getJson('/api/v1/takes')->assertJsonCount(0, 'takes');
        $this->getJson('/api/v1/takes/'.$take['id'])->assertJsonPath('status_code', 404);
        $this->putJson('/api/v1/takes/'.$take['id'].'/finish')->assertJsonPath('status_code', 404);
        $this->postJson('/api/v1/takes/'.$take['id'].'/answers', ['question_id' => $question['id'], 'answer_id' => $question['answers'][0]['id']])->assertJsonPath('status_code', 404);
    }

    public function test_cross_quiz_answer_and_inactive_question_are_rejected(): void
    {
        $this->loginUser();
        $first = $this->createQuiz();
        $second = $this->createQuiz('Second');
        $take = $this->postJson('/api/v1/quizzes/'.$first['id'].'/takes')->json('take');
        $this->postJson('/api/v1/takes/'.$take['id'].'/answers', [
            'question_id' => $first['questions'][0]['id'], 'answer_id' => $second['questions'][0]['answers'][0]['id'],
        ])->assertJsonPath('status_code', 404);
        Quiz::findOrFail($first['id'])->questions()->update(['active' => false]);
        $this->postJson('/api/v1/quizzes/'.$first['id'].'/takes')->assertJsonPath('status_code', 404);
        $this->assertDatabaseCount('take_answer', 0);
    }

    public function test_unplayable_legacy_quizzes_are_excluded_from_library_detail_and_start(): void
    {
        $this->loginUser();
        $quiz = $this->createQuiz();
        $model = Quiz::findOrFail($quiz['id']);
        $model->questions()->firstOrFail()->answers()->update(['correct' => true]);
        $this->getJson('/api/v1/quizzes')->assertJsonCount(0, 'quizzes');
        $this->getJson('/api/v1/quizzes/'.$quiz['id'])->assertJsonPath('status_code', 404);
        $this->postJson('/api/v1/quizzes/'.$quiz['id'].'/takes')->assertJsonPath('status_code', 404);
        $this->assertDatabaseCount('take', 0);
    }

    public function test_library_has_stable_bounded_pagination(): void
    {
        $owner = $this->loginUser();
        $quiz = Quiz::create(['host_id' => $owner->id, 'title' => 'Paginated', 'slug' => 'page-1', 'published' => true, 'score' => 1]);
        for ($i = 1; $i <= 21; $i++) {
            $item = $i === 1 ? $quiz : $quiz->replicate()->fill(['slug' => 'page-'.$i]);
            $item->save();
            $question = $item->questions()->create(['type' => 'single_choice', 'active' => true, 'score' => 1, 'content' => 'Question']);
            $question->answers()->createMany([
                ['quiz_id' => $item->id, 'active' => true, 'correct' => true, 'content' => 'Yes'],
                ['quiz_id' => $item->id, 'active' => true, 'correct' => false, 'content' => 'No'],
            ]);
        }
        $this->getJson('/api/v1/quizzes')->assertJsonMissingPath('data')->assertJsonCount(20, 'quizzes')->assertJsonPath('meta.current_page', 1)->assertJsonPath('meta.last_page', 2)->assertJsonPath('meta.total', 21);
        $this->getJson('/api/v1/quizzes?page=2')->assertJsonCount(1, 'quizzes')->assertJsonPath('quizzes.0.id', $quiz->id);
    }

    public function test_library_search_preserves_vietnamese_accents_and_literal_special_characters(): void
    {
        $this->loginUser();
        $quiz = $this->createQuiz('Tiếng Việt 100%_! \\ HSK');
        $other = $this->createQuiz('Tiếng Việt 100abc HSK');
        $zero = $this->createQuiz('Bài số 0');
        $this->createQuiz('Bài khác');

        $this->getJson('/api/v1/quizzes?'.http_build_query(['q' => '　Tiếng Việt　']))
            ->assertJsonCount(2, 'quizzes')->assertJsonPath('meta.total', 2);
        foreach (['100%', '_', '!', '\\', '100%_! \\'] as $term) {
            $this->getJson('/api/v1/quizzes?'.http_build_query(['q' => $term]))
                ->assertJsonCount(1, 'quizzes')->assertJsonPath('quizzes.0.id', $quiz['id']);
        }
        $this->getJson('/api/v1/quizzes?'.http_build_query(['q' => '100abc']))
            ->assertJsonCount(1, 'quizzes')->assertJsonPath('quizzes.0.id', $other['id']);
        $this->getJson('/api/v1/quizzes?q=0')->assertJsonCount(3, 'quizzes');
        $this->getJson('/api/v1/quizzes?'.http_build_query(['q' => 'số 0']))
            ->assertJsonCount(1, 'quizzes')->assertJsonPath('quizzes.0.id', $zero['id']);
        $this->getJson('/api/v1/quizzes?'.http_build_query(['q' => "' OR 1=1 --"]))
            ->assertJsonCount(0, 'quizzes');
    }

    public function test_history_has_stable_bounded_pagination_and_excludes_other_users(): void
    {
        $owner = $this->loginUser();
        $quiz = $this->createQuiz();
        $ids = [];
        for ($i = 0; $i < 21; $i++) {
            $ids[] = $this->postJson('/api/v1/quizzes/'.$quiz['id'].'/takes')->assertCreated()->json('take.id');
        }
        $this->loginUser();
        $this->postJson('/api/v1/quizzes/'.$quiz['id'].'/takes')->assertCreated();
        $this->loginUser($owner);

        $this->getJson('/api/v1/takes')->assertJsonMissingPath('data')->assertJsonCount(20, 'takes')
            ->assertJsonPath('meta.current_page', 1)->assertJsonPath('meta.last_page', 2)
            ->assertJsonPath('meta.total', 21)->assertJsonPath('takes.0.id', $ids[20]);
        $this->getJson('/api/v1/takes?page=2')->assertJsonCount(1, 'takes')
            ->assertJsonPath('meta.current_page', 2)->assertJsonPath('takes.0.id', $ids[0]);
        $this->getJson('/api/v1/takes?page=3')->assertJsonCount(0, 'takes');
        $this->getJson('/api/v1/takes?page=0')->assertUnprocessable()->assertJsonValidationErrors('page');
    }
}
