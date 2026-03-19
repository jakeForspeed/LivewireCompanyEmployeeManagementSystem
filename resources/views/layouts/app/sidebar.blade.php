<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
        <script defer src="https://unpkg.com/alpinejs"></script>
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Platform')" class="grid">

{{-- Dashboard (everyone) --}}
<flux:sidebar.item icon="home"
    :href="route('dashboard')"
    :current="request()->routeIs('dashboard')"
    wire:navigate>
    {{ __('Dashboard') }}
</flux:sidebar.item>

{{-- Profile (everyone) --}}
@can('profile.view')
<flux:sidebar.item icon="user"
    :href="route('profile.index')"
    :current="request()->routeIs('profile.index')"
    wire:navigate>
    {{ __('Profile') }}
</flux:sidebar.item>
@endcan

{{-- Attendance (everyone) --}}
<flux:sidebar.item icon="user"
    :href="route('attendance.index')"
    :current="request()->routeIs('attendance.index')"
    wire:navigate>
    {{ __('Attendance') }}
</flux:sidebar.item>

{{-- Leave (everyone) --}}
<flux:sidebar.item icon="user"
    :href="route('leave.index')"
    :current="request()->routeIs('leave.index')"
    wire:navigate>
    {{ __('Leave') }}
</flux:sidebar.item>

{{-- Leave Approval (everyone) --}}
<flux:sidebar.item icon="user"
    :href="route('admin.leave')"
    :current="request()->routeIs('admin.leave')"
    wire:navigate>
    {{ __('Leave Request') }}
</flux:sidebar.item>

{{-- Departments --}}
@can('departments.view')
<flux:sidebar.item icon="folder"
    :href="route('department.index')"
    :current="request()->routeIs('department.index')"
    wire:navigate>
    {{ __('Departments') }}
</flux:sidebar.item>
@endcan

{{-- Employees --}}
@can('employees.view')
<flux:sidebar.item icon="users"
    :href="route('employee.index')"
    :current="request()->routeIs('employee.index')"
    wire:navigate>
    {{ __('Employees') }}
</flux:sidebar.item>
@endcan

{{-- Positions --}}
@can('positions.view')
<flux:sidebar.item icon="briefcase"
    :href="route('position.index')"
    :current="request()->routeIs('position.index')"
    wire:navigate>
    {{ __('Positions') }}
</flux:sidebar.item>
@endcan

{{-- Roles --}}
@can('role.view')
<flux:sidebar.item icon="document"
    :href="route('role.index')"
    :current="request()->routeIs('role.index')"
    wire:navigate>
    {{ __('Roles') }}
</flux:sidebar.item>
@endcan

{{-- Permissions (Admin only) --}}
@role('Admin')
<flux:sidebar.item icon="key"
    :href="route('permission.index')"
    :current="request()->routeIs('permission.index')"
    wire:navigate>
    {{ __('Permission') }}
</flux:sidebar.item>
@endrole


                </flux:sidebar.group>
            </flux:sidebar.nav>



            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                    {{ __('Repository') }}
                </flux:sidebar.item>

                <flux:sidebar.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
                    {{ __('Documentation') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
