<x-layout>
    <x-slot:title>{{ $title ?? 'Onecare' }}</x-slot:title>

    <!-- Main Container -->
    <div class="min-h-screen flex items-center justify-center px-4">
        {{-- login form --}}
        <div class="bg-white p-8 rounded-3xl shadow-md w-full max-w-md">
            <h1 class="text-2xl font-bold mb-2 text-center">One<span class="text-primary">Care</span></h1>
            <p class="text-neutral-600 mb-6 text-center">Masuk untuk mengelola keluhan gedung</p>

            {{-- login fields --}}
            <form method="POST" action="{{ route('login.authenticate') }}">
                @csrf

                {{-- email --}}
                <label for="email" class="block mb-2 text-sm">Email</label>
                <div class="relative mb-4">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400 pointer-events-none">email</span>
                    <input type="email" id="email" name="email" placeholder="Masukkan email" value="{{ old('email') }}"
                        class="w-full pl-11 pr-4 py-2 bg-neutral-50 rounded focus:outline-none focus:ring-2 focus:ring-primary"
                        required>

                    @error('email')
                        <p class="text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- password --}}
                <label for="password" class="block mb-2 text-sm ">Password</label>
                <div class="relative mb-4">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400 pointer-events-none">lock</span>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password"
                        class="w-full pl-11 pr-4 py-2 bg-neutral-50 rounded focus:outline-none focus:ring-2 focus:ring-primary"
                        required>

                    @error('password')
                        <p class="text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- remember me --}}
                <div class="flex items-center mb-6">
                    <input type="checkbox" id="remember" name="remember" class="mr-2" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember" class="text-sm">Remember me</label>
                </div>

                <button type="submit"
                    class="w-full bg-tertiary text-white py-2 px-4 rounded-xl hover:opacity-90 transition-colors">
                    Login <i class="material-symbols-outlined align-middle">login</i>
                </button>
            </form>
        </div>
    </div>
</x-layout>