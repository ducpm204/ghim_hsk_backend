<?php

declare(strict_types=1);

namespace App\Http\Actions\Api;

/**
 * @OA\OpenApi(
 *     security={{"bearerAuth": {}}}
 * )
 *
 * @OA\Info(
 *     title="HSK Quiz API",
 *     description="Sign in with POST /auth/login and paste token into Authorize. The API can return HTTP 200 for errors. Check the top-level status_code and message when present.",
 *     version="1.0"
 * )
 *
 * @OA\Server(url="./api/v1")
 *
 * @OA\Tag(name="Auth")
 * @OA\Tag(name="Quizzes")
 * @OA\Tag(name="Takes")
 * @OA\Tag(name="Dialogues")
 *
 * @OA\SecurityScheme(securityScheme="bearerAuth", type="http", bearerFormat="JWT", scheme="bearer")
 *
 * @OA\Parameter(
 *     parameter="Page",
 *     name="page",
 *     in="query",
 *     description="Page number. Up to 20 items per page.",
 *
 *     @OA\Schema(type="integer", default=1, maximum=10000, minimum=1)
 * )
 *
 * @OA\Parameter(parameter="QuizId", name="quizId", in="path", required=true, @OA\Schema(type="integer", example=1))
 * @OA\Parameter(parameter="TakeId", name="takeId", in="path", required=true, @OA\Schema(type="integer", example=1))
 *
 * @OA\Response(
 *     response="ApiError",
 *     description="API error. Check the response body for status_code.",
 *
 *     @OA\JsonContent(ref="#/components/schemas/ApiError")
 * )
 *
 * @OA\Response(
 *     response="Unauthorized",
 *     description="JWT rejected by authentication middleware.",
 *
 *     @OA\JsonContent(ref="#/components/schemas/ApiError")
 * )
 *
 * @OA\Response(
 *     response="ValidationError",
 *     description="Input validation failed.",
 *
 *     @OA\JsonContent(
 *         allOf={
 *
 *             @OA\Schema(ref="#/components/schemas/ApiError"),
 *             @OA\Schema(
 *                 required={"errors"},
 *                 type="object",
 *
 *                 @OA\Property(
 *                     property="errors",
 *                     type="object",
 *
 *                     @OA\AdditionalProperties(type="array", @OA\Items(type="string"))
 *                 )
 *             )
 *         }
 *     )
 * )
 *
 * @OA\Response(
 *     response="TokenResult",
 *     description="Issued JWT or an authentication error with status_code 401.",
 *
 *     @OA\JsonContent(
 *         oneOf={
 *
 *             @OA\Schema(ref="#/components/schemas/Token"),
 *             @OA\Schema(ref="#/components/schemas/ApiError")
 *         }
 *     )
 * )
 *
 * @OA\Response(
 *     response="TakeResult",
 *     description="Attempt details or an API error, including status_code 404 when the attempt is unavailable.",
 *
 *     @OA\JsonContent(
 *         oneOf={
 *
 *             @OA\Schema(
 *                 required={"take", "status_code"},
 *                 type="object",
 *
 *                 @OA\Property(property="status_code", type="integer"),
 *                 @OA\Property(property="take", ref="#/components/schemas/TakeDetail")
 *             ),
 *
 *             @OA\Schema(ref="#/components/schemas/ApiError")
 *         }
 *     )
 * )
 * @OA\Schema(
 *     schema="ApiError",
 *     required={"message", "status_code"},
 *     type="object",
 *
 *     @OA\Property(property="message", type="string"),
 *     @OA\Property(property="status_code", type="integer")
 * )
 *
 * @OA\Schema(
 *     schema="LoginRequest",
 *     required={"user_name", "password"},
 *     type="object",
 *
 *     @OA\Property(property="user_name", type="string", example="student"),
 *     @OA\Property(property="password", type="string", format="password", maxLength=255, minLength=6)
 * )
 *
 * @OA\Schema(
 *     schema="RegisterRequest",
 *     required={"user_name", "email", "password"},
 *     type="object",
 *
 *     @OA\Property(property="user_name", type="string", example="student", maxLength=255, minLength=3),
 *     @OA\Property(property="email", type="string", format="email", example="student@example.com", maxLength=50),
 *     @OA\Property(property="password", type="string", format="password", maxLength=255, minLength=6),
 *     @OA\Property(property="first_name", type="string", nullable=true, maxLength=50),
 *     @OA\Property(property="middle_name", type="string", nullable=true, maxLength=50),
 *     @OA\Property(property="last_name", type="string", nullable=true, maxLength=50),
 *     @OA\Property(property="mobile", type="string", nullable=true, maxLength=15),
 *     @OA\Property(property="intro", type="string", nullable=true, maxLength=255),
 *     @OA\Property(property="profile", type="string", nullable=true, maxLength=65535)
 * )
 *
 * @OA\Schema(
 *     schema="UserIdentity",
 *     type="object",
 *
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="user_name", type="string"),
 *     @OA\Property(property="email", type="string", format="email"),
 *     @OA\Property(property="host", type="boolean")
 * )
 *
 * @OA\Schema(
 *     schema="UserResponse",
 *     required={"user", "status_code"},
 *     type="object",
 *
 *     @OA\Property(
 *         property="user",
 *         type="object",
 *         nullable=true,
 *         @OA\Property(property="id", type="integer"),
 *         @OA\Property(property="user_name", type="string"),
 *         @OA\Property(property="email", type="string", format="email"),
 *         @OA\Property(property="host", type="boolean"),
 *         @OA\Property(property="first_name", type="string", nullable=true),
 *         @OA\Property(property="middle_name", type="string", nullable=true),
 *         @OA\Property(property="last_name", type="string", nullable=true),
 *         @OA\Property(property="mobile", type="string", nullable=true),
 *         @OA\Property(property="intro", type="string", nullable=true),
 *         @OA\Property(property="profile", type="string", nullable=true),
 *         @OA\Property(property="last_login", type="string", example="16/11/2026 12:00:00", nullable=true),
 *         @OA\Property(property="created_at", type="string", format="date-time", nullable=true),
 *         @OA\Property(property="updated_at", type="string", format="date-time", nullable=true),
 *         @OA\Property(property="deleted_at", type="string", format="date-time", nullable=true)
 *     ),
 *     @OA\Property(property="status_code", type="integer")
 * )
 *
 * @OA\Schema(
 *     schema="Token",
 *     required={"token", "userInfo", "status_code"},
 *     type="object",
 *
 *     @OA\Property(property="token", type="string"),
 *     @OA\Property(property="userInfo", ref="#/components/schemas/UserIdentity"),
 *     @OA\Property(property="status_code", type="integer", example=200)
 * )
 *
 * @OA\Schema(
 *     schema="Pagination",
 *     type="object",
 *
 *     @OA\Property(property="current_page", type="integer"),
 *     @OA\Property(property="last_page", type="integer"),
 *     @OA\Property(property="total", type="integer")
 * )
 *
 * @OA\Schema(schema="HskLevel", type="string", enum={"HSK0", "HSK1", "HSK2", "HSK3", "HSK4", "HSK5", "HSK6"})
 * @OA\Schema(
 *     schema="CreateQuizRequest",
 *     required={"title", "questions"},
 *     type="object",
 *
 *     @OA\Property(property="title", type="string", maxLength=75, minLength=1),
 *     @OA\Property(property="topic_id", description="ID of an active topic.", type="integer", nullable=true),
 *     @OA\Property(
 *         property="summary",
 *         description="Up to 255 UTF-8 bytes.",
 *         type="string",
 *         nullable=true,
 *         maxLength=75
 *     ),
 *     @OA\Property(
 *         property="level",
 *         type="string",
 *         nullable=true,
 *         enum={"HSK0", "HSK1", "HSK2", "HSK3", "HSK4", "HSK5", "HSK6", null}
 *     ),
 *     @OA\Property(
 *         property="questions",
 *         type="array",
 *         maxItems=30,
 *         minItems=1,
 *
 *         @OA\Items(
 *             required={"content", "answers", "correct_answer_index"},
 *             type="object",
 *             additionalProperties=false,
 *
 *             @OA\Property(property="content", type="string", maxLength=2000, minLength=1),
 *             @OA\Property(
 *                 property="answers",
 *                 type="array",
 *                 maxItems=4,
 *                 minItems=2,
 *                 uniqueItems=true,
 *
 *                 @OA\Items(
 *                     required={"content"},
 *                     type="object",
 *                     additionalProperties=false,
 *
 *                     @OA\Property(property="content", type="string", maxLength=500, minLength=1)
 *                 )
 *             ),
 *             @OA\Property(
 *                 property="correct_answer_index",
 *                 description="Zero-based index of an existing answer in this question.",
 *                 type="integer",
 *                 maximum=3,
 *                 minimum=0
 *             )
 *         )
 *     )
 * )
 *
 * @OA\Schema(
 *     schema="Topic",
 *     type="object",
 *
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="name", type="string"),
 *     @OA\Property(property="slug", type="string")
 * )
 *
 * @OA\Schema(
 *     schema="QuizResponse",
 *     required={"quiz", "status_code"},
 *     type="object",
 *
 *     @OA\Property(property="status_code", type="integer"),
 *     @OA\Property(property="quiz", ref="#/components/schemas/Quiz")
 * )
 *
 * @OA\Schema(
 *     schema="Quiz",
 *     type="object",
 *
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="title", type="string"),
 *     @OA\Property(property="summary", type="string", nullable=true),
 *     @OA\Property(
 *         property="host",
 *         type="object",
 *         nullable=true,
 *         @OA\Property(property="id", type="integer"),
 *         @OA\Property(property="user_name", type="string")
 *     ),
 *     @OA\Property(
 *         property="topic",
 *         type="object",
 *         nullable=true,
 *         @OA\Property(property="id", type="integer"),
 *         @OA\Property(property="name", type="string"),
 *         @OA\Property(property="slug", type="string")
 *     ),
 *     @OA\Property(property="questions_count", type="integer"),
 *     @OA\Property(property="score", type="integer"),
 *     @OA\Property(property="level", type="string", nullable=true),
 *     @OA\Property(property="hsk_version", type="string", example="2.0"),
 *     @OA\Property(property="questions", type="array", @OA\Items(ref="#/components/schemas/QuizQuestion"))
 * )
 *
 * @OA\Schema(
 *     schema="QuizQuestion",
 *     type="object",
 *
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="content", type="string"),
 *     @OA\Property(property="score", type="integer"),
 *     @OA\Property(
 *         property="answers",
 *         type="array",
 *
 *         @OA\Items(
 *             type="object",
 *
 *             @OA\Property(property="id", type="integer"),
 *             @OA\Property(property="content", type="string")
 *         )
 *     )
 * )
 *
 * @OA\Schema(
 *     schema="Take",
 *     type="object",
 *
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="user_id", type="integer"),
 *     @OA\Property(property="quiz_id", type="integer"),
 *     @OA\Property(property="status", type="string", enum={"not_started", "in_progress", "completed"}),
 *     @OA\Property(property="score", type="integer"),
 *     @OA\Property(property="published", type="boolean"),
 *     @OA\Property(property="started_at", type="string", format="date-time", nullable=true),
 *     @OA\Property(property="finished_at", type="string", format="date-time", nullable=true)
 * )
 *
 * @OA\Schema(
 *     schema="TakeDetail",
 *     allOf={
 *         @OA\Schema(ref="#/components/schemas/Take"),
 *         @OA\Schema(
 *             type="object",
 *
 *             @OA\Property(
 *                 property="quiz",
 *                 type="object",
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="title", type="string")
 *             ),
 *             @OA\Property(property="total_questions", type="integer"),
 *             @OA\Property(property="answered_count", type="integer"),
 *             @OA\Property(property="correct_count", type="integer"),
 *             @OA\Property(property="max_score", type="integer"),
 *             @OA\Property(
 *                 property="questions",
 *                 type="array",
 *
 *                 @OA\Items(
 *                     allOf={
 *
 *                         @OA\Schema(ref="#/components/schemas/QuizQuestion"),
 *                         @OA\Schema(
 *                             type="object",
 *
 *                             @OA\Property(property="selected_answer_id", type="integer", nullable=true),
 *                             @OA\Property(
 *                                 property="correct_answer_id",
 *                                 description="Available after the attempt is finished.",
 *                                 type="integer",
 *                                 nullable=true
 *                             )
 *                         )
 *                     }
 *                 )
 *             )
 *         )
 *     }
 * )
 *
 * @OA\Schema(
 *     schema="TakeAnswer",
 *     type="object",
 *
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="take_id", type="integer"),
 *     @OA\Property(property="question_id", type="integer"),
 *     @OA\Property(property="answer_id", type="integer"),
 *     @OA\Property(property="active", type="boolean")
 * )
 *
 * @OA\Schema(
 *     schema="Dialogue",
 *     type="object",
 *
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="slug", type="string"),
 *     @OA\Property(property="title", type="string"),
 *     @OA\Property(property="description", type="string"),
 *     @OA\Property(property="hsk_level", type="integer"),
 *     @OA\Property(property="hsk_version", type="string"),
 *     @OA\Property(property="image_url", type="string", format="uri", nullable=true),
 *     @OA\Property(property="thumbnail_url", type="string", format="uri", nullable=true),
 *     @OA\Property(property="audio_url", type="string", format="uri", nullable=true),
 *     @OA\Property(property="topic", type="object", nullable=true, allOf={@OA\Schema(ref="#/components/schemas/Topic")}),
 *     @OA\Property(property="lines_count", type="integer"),
 *     @OA\Property(property="ready_lines_count", type="integer"),
 *     @OA\Property(property="preview", type="boolean"),
 *     @OA\Property(property="learning_objectives", type="array", @OA\Items(type="string"))
 * )
 *
 * @OA\Schema(
 *     schema="DialogueDetail",
 *     allOf={
 *         @OA\Schema(ref="#/components/schemas/Dialogue"),
 *         @OA\Schema(
 *             type="object",
 *
 *             @OA\Property(property="speakers", type="array", @OA\Items(
 *                 type="object",
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="code", type="string"),
 *                 @OA\Property(property="name", type="string"),
 *                 @OA\Property(property="role_vi", type="string")
 *             )),
 *             @OA\Property(property="lines", type="array", @OA\Items(
 *                 type="object",
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="speaker_id", type="integer"),
 *                 @OA\Property(property="position", type="integer"),
 *                 @OA\Property(property="text", type="string"),
 *                 @OA\Property(property="pinyin", type="string"),
 *                 @OA\Property(property="translation_vi", type="string"),
 *                 @OA\Property(property="pronunciation_note_vi", type="string", nullable=true),
 *                 @OA\Property(property="audio_url", type="string", format="uri", nullable=true)
 *             ))
 *         )
 *     }
 * )
 */
final class ApiDocumentation {}
