<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' - ' . config('app.name') : config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen font-sans antialiased bg-base-200/50 dark:bg-base-200">

    {{-- NAVBAR mobile only --}}
    <x-mary-nav sticky class="lg:hidden">
        <x-slot:brand>
            <div class="ml-5 pt-5">Digitalinity</div>
        </x-slot:brand>
        <x-slot:actions>
            <label for="main-drawer" class="lg:hidden mr-3">
                <x-mary-icon name="o-bars-3" class="cursor-pointer" />
            </label>
        </x-slot:actions>
    </x-mary-nav>

    {{-- MAIN --}}
    <x-mary-main full-width>
        {{-- SIDEBAR --}}
        <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-100 lg:bg-inherit">

            {{-- BRAND --}}
            <div class="ml-5 pt-5">Digitalinity</div>

            {{-- MENU --}}
            <x-mary-menu activate-by-route>
                <div class="px-5 mb-2 flex justify-between items-center">
                    <span class="text-xs font-bold uppercase opacity-50">Theme</span>
                    <x-mary-theme-toggle class="btn btn-circle btn-ghost btn-xs" />
                </div>

                {{-- User --}}
                @if($user = auth()->user())
                    <x-mary-menu-separator />

                    <x-mary-list-item :item="$user" value="name" sub-value="email" no-separator no-hover
                        class="-mx-2 mb-5 border-y border-y-sky-900">
                        <x-slot:actions>
                            <x-mary-button icon="o-power" class="btn-circle btn-ghost btn-xs" tooltip-left="logoff"
                                no-wire-navigate link="/logout" />
                        </x-slot:actions>
                    </x-mary-list-item>

                    <x-mary-menu-separator />
                @endif

                <x-mary-menu-item title="Home" icon="o-home" link="/dashboard" />

                @if(auth()->user()->role === 'admin')
                    <x-mary-menu-separator title="Administration" icon="o-shield-check" />
                    <x-mary-menu-item title="Servers" icon="o-cpu-chip" link="/manage/servers" />
                    <x-mary-menu-item title="Users" icon="o-users" link="/manage/users" />
                    <x-mary-menu-item title="Products" icon="o-shopping-cart" link="/manage/products" />
                    <x-mary-menu-item title="Menus" icon="o-list-bullet" link="/manage/menus" />
                    <x-mary-menu-separator />
                @endif

                <x-mary-menu-item title="My Services" icon="o-server" link="/services" />
                <x-mary-menu-item title="Billing" icon="o-credit-card" link="/billing" />

                <x-mary-menu-sub title="Settings" icon="o-cog-6-tooth">
                    <x-mary-menu-item title="Profile" icon="o-user" link="/profile" />
                    <x-mary-menu-item title="Security" icon="o-lock-closed" link="/security" />
                </x-mary-menu-sub>
            </x-mary-menu>
        </x-slot:sidebar>

        {{-- The `$slot` goes here --}}
        <x-slot:content>
            {{ $slot }}
        </x-slot:content>
    </x-mary-main>

    {{-- TOAST area --}}
    <x-mary-toast />
</body>

</html>