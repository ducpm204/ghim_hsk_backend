<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class AdminHandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $locale = $request->cookie('locale');
        if (in_array($locale, ['en', 'ja', 'vi'], true)) {
            app()->setLocale($locale);
        }
        $routeName = \Route::currentRouteName();
        $dataSession = '';
        if (session()->get('Message.flash')) {
            $dataSession = session()->get('Message.flash')[0];
            session()->forget('Message.flash');
        }

        return array_merge(parent::share($request), [
            'locale' => app()->getLocale(),
            'routeName' => $routeName,
            'auth' => fn () => ['user' => $request->user('admin')?->only(['id', 'name', 'email', 'avatar'])],
            'users_index_url' => fn () => session('admin_users_index_url'),
            'flash' => fn () => [
                'success' => session('success'),
                'error' => session('error'),
            ],
            'dataSession' => $dataSession,
            'menuDialogueActive' => in_array($routeName, ['admin.dialogues.index', 'admin.dialogues.store'], true),
            'menuDashboardActive' => in_array($routeName, ['admin.dashboard.index'], true),
            'menuUserActive' => in_array($routeName, [
                'admin.users.index',
                'admin.users.show',
                'admin.users.create',
                'admin.users.store',
                'admin.users.edit',
                'admin.users.update',
                'admin.users.destroy',
                'admin.users.check-email',
            ], true),
            'menuQuizActive' => in_array($routeName, [
                'admin.quizzes.index',
                'admin.quizzes.show',
                'admin.quizzes.create',
                'admin.quizzes.store',
                'admin.quizzes.edit',
                'admin.quizzes.update',
                'admin.quizzes.destroy',
                'admin.quizzes.archive',
                'admin.quizzes.restore',
            ], true),
            'menuTopicActive' => in_array($routeName, [
                'admin.topics.index',
                'admin.topics.show',
                'admin.topics.create',
                'admin.topics.store',
                'admin.topics.edit',
                'admin.topics.update',
                'admin.topics.destroy',
            ], true),
            'menuTakeActive' => in_array($routeName, ['admin.takes.index', 'admin.takes.show'], true),
            'menuActivityActive' => in_array($routeName, ['admin.activities.index'], true),
            'isPageGuest' => in_array($routeName, [
                'admin.login.index',
                'admin.login.store',
                'admin.password.request',
                'admin.password.email',
                'admin.password.reset',
                'admin.password.update',
            ], true),
        ]);
    }
}
