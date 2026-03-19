<x-layouts::auth :title="__('Log in')">

<div class="flex flex-col gap-6">

    <!-- TITLE -->
    <div class="text-center">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">
            Log in
        </h2>
    </div>

    <!-- CARD -->
    <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl shadow-md border border-gray-100 dark:border-zinc-700">

        <!-- Session Status -->
        <x-auth-session-status class="text-center mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
            @csrf

            <!-- Email -->
            <flux:input
                name="email"
                :label="__('Email')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 right-0 text-sm text-blue-600"
                        :href="route('password.request')" wire:navigate>
                        Forgot?
                    </flux:link>
                @endif
            </div>

            <!-- Remember -->
            <flux:checkbox
                name="remember"
                :label="__('Remember me')"
                :checked="old('remember')"
            />

            <!-- BUTTON -->
            <flux:button
                variant="primary"
                type="submit"
                class="w-full py-3 rounded-lg bg-gradient-to-r from-blue-500 to-blue-700 text-white hover:opacity-90 transition">
                Log in
            </flux:button>

        </form>

    </div>

    <!-- REGISTER -->
    @if (Route::has('register'))
        <div class="text-center text-sm text-gray-500">
            Don’t have an account?
            <flux:link :href="route('register')" wire:navigate class="text-blue-600">
                Sign up
            </flux:link>
        </div>
    @endif

</div>

</x-layouts::auth>
