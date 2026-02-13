<x-layout>
    <h1 class="my-16 text-center text-4xl font-semibold text-slate-700">
        Sign in to your account
      </h1>

      <x-card class="max-w-md mx-auto px-10 py-8 shadow-md border border-slate-200 rounded-xl">

        <form action="{{ route('auth.store') }}" method="POST" class="space-y-6">
          @csrf

          <!-- Email -->
          <div>
            <x-label for="email" :required="true">
              E-mail
            </x-label>
            <x-text-input id="email" name="email" type="email" class="w-full" />
          </div>

          <!-- Password -->
          <div>
            <x-label for="password" :required="true">
              Password
            </x-label>
            <x-text-input id="password" name="password" type="password" class="w-full" />
          </div>

          <!-- Remember Me & Forgot Password -->
          <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2 text-slate-600">
              <input type="checkbox" name="remember" class="rounded-sm border border-slate-400">
              Remember me
            </label>
            <a href="#" class="text-indigo-600 hover:underline">
              Forgot password?
            </a>
          </div>

          <!-- Submit Button -->
          <x-button class="w-full bg-green-600 hover:bg-green-700 text-white">
            Login
          </x-button>
        </form>


    </x-card>
</x-layout>
