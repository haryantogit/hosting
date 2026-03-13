<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the root view based on the request path.
     */
    public function rootView(Request $request): string
    {
        $adminPaths = ['dashboard', 'manage', 'login'];
        $firstSegment = $request->segment(1);

        if (in_array($firstSegment, $adminPaths)) {
            return 'admin';
        }

        return 'app';
    }

    /**
     * Determines the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                ] : null,
            ],
            'flash' => [
                'success' => fn() => $request->session()->get('success'),
                'error' => fn() => $request->session()->get('error'),
            ],
            'general_settings' => \App\Models\GeneralSetting::first() ?: new \App\Models\GeneralSetting(),
            'header_settings' => \App\Models\HeaderSetting::first() ?: new \App\Models\HeaderSetting(),
            'active_popup' => \App\Models\PopupBanner::where('is_active', true)->latest()->first(),
            'menus' => \App\Models\Menu::whereNull('parent_id')
                ->where('is_active', true)
                ->with(['children' => function ($q) {
                    $q->where('is_active', true)->orderBy('order');
                }])
                ->orderBy('order')
                ->get(),
        ];
    }
}

