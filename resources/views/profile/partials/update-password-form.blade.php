<section>
    <header class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">
            {{ __('Actualizar Contraseña') }}
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            {{ __('Asegúrate de que tu cuenta esté protegida usando una contraseña larga y aleatoria.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div class="space-y-6 max-w-lg">
            <!-- Current Password -->
            <div>
                <label for="update_password_current_password" class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Contraseña Actual</label>
                <div class="relative">
                    <input type="password" name="current_password" id="update_password_current_password" autocomplete="current-password" class="block w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500 transition-all sm:text-sm placeholder-gray-400">
                </div>
                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
            </div>

            <!-- New Password -->
            <div>
                <label for="update_password_password" class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Nueva Contraseña</label>
                <div class="relative">
                    <input type="password" name="password" id="update_password_password" autocomplete="new-password" class="block w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500 transition-all sm:text-sm placeholder-gray-400">
                </div>
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="update_password_password_confirmation" class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Confirmar Contraseña</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="update_password_password_confirmation" autocomplete="new-password" class="block w-full px-4 py-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500 transition-all sm:text-sm placeholder-gray-400">
                </div>
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all transform hover:scale-105">
                {{ __('Guardar') }}
            </button>

            @if (session('status') === 'password-updated')
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="flex items-center text-sm font-medium text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full"
                >
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ __('Guardado') }}
                </div>
            @endif
        </div>
    </form>
</section>
