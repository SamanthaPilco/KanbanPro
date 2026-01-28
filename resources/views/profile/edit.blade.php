<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
            <!-- Header -->
            <div class="flex items-center space-x-4 px-4 sm:px-0">
                <div class="p-3 bg-indigo-600 rounded-xl shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Mi Perfil</h2>
                    <p class="text-gray-500">Gestiona tu información personal y seguridad</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 px-4 sm:px-0">
                <!-- Left Column: Navigation / Summary (Optional enhancement, sticking to layout for now) -->
                
                <!-- Main Content Area -->
                <div class="lg:col-span-3 space-y-8">
                    <!-- Profile Information -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 transition-shadow hover:shadow-md">
                        <div class="max-w-xl">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <!-- Update Password -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 transition-shadow hover:shadow-md">
                        <div class="max-w-xl">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    <!-- Delete Account -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-rose-100 transition-shadow hover:shadow-md">
                        <div class="max-w-xl">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
