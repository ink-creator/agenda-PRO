<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold leading-tight text-gray-800">
            {{ __('⚙️ Minhas Configurações') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-12">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                <div class="space-y-8">
                    <div class="rounded-3xl border border-gray-100 bg-white p-8 shadow-xl transition-all hover:shadow-2xl">
                        <div class="mb-6 flex items-center">
                            <span aria-hidden="true" class="mr-3 text-3xl">👤</span>
                            <h3 class="text-xl font-bold text-gray-800">Informações do Perfil</h3>
                        </div>
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    <div class="rounded-3xl border border-gray-100 bg-white p-8 shadow-xl transition-all hover:shadow-2xl">
                        <div class="mb-6 flex items-center">
                            <span aria-hidden="true" class="mr-3 text-3xl">🔐</span>
                            <h3 class="text-xl font-bold text-gray-800">Segurança da Conta</h3>
                        </div>
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="space-y-8">
                    <div class="rounded-3xl bg-indigo-900 p-8 text-white shadow-xl">
                        <h3 class="mb-4 text-xl font-bold">Status da sua Conta</h3>
                        <div class="flex items-center space-x-4">
                            <div class="rounded-xl bg-white bg-opacity-20 px-4 py-2 text-xs font-bold uppercase tracking-widest">
                                Nível: {{ auth()->user()->role }}
                            </div>
                            <div class="rounded-xl bg-green-500 px-4 py-2 text-xs font-bold uppercase tracking-widest">
                                Status: Ativo
                            </div>
                        </div>
                        <p class="mt-6 text-sm italic text-indigo-200">
                            Membro desde: {{ auth()->user()->created_at->format('d/m/Y') }}
                        </p>
                    </div>

                    <div class="rounded-3xl border-l-8 border-red-500 bg-white p-8 shadow-xl transition-all hover:shadow-2xl">
                        <div class="mb-6 flex items-center">
                            <span aria-hidden="true" class="mr-3 text-3xl">⚠️</span>
                            <h3 class="text-xl font-bold text-red-600">Zona de Perigo</h3>
                        </div>
                        <p class="mb-6 text-sm text-gray-500">Uma vez excluída, sua conta e todos os seus contatos serão removidos permanentemente.</p>
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
