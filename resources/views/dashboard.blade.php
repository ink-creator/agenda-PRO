<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold leading-tight text-gray-800">
            {{ __('📊 Painel de Controle') }}
        </h2>
    </x-slot>

    <div class="bg-gray-50 py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h3 class="mb-6 text-lg font-bold text-gray-700">Resumo da sua agenda</h3>

            <div class="mb-12 grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-5">
                <article class="flex items-center rounded-3xl border border-gray-100 bg-white p-6 shadow-sm transition-transform hover:scale-105">
                    <div aria-hidden="true" class="mr-4 rounded-2xl bg-indigo-100 p-4 text-2xl text-indigo-600">📁</div>
                    <div>
                        <p class="text-sm font-bold uppercase text-gray-500">Total</p>
                        <p class="text-2xl font-black text-gray-800">{{ $stats['total_contacts'] }}</p>
                    </div>
                </article>

                <article class="flex items-center rounded-3xl border border-gray-100 bg-white p-6 shadow-sm transition-transform hover:scale-105">
                    <div aria-hidden="true" class="mr-4 rounded-2xl bg-green-100 p-4 text-2xl text-green-600">🏠</div>
                    <div>
                        <p class="text-sm font-bold uppercase text-gray-500">Pessoal</p>
                        <p class="text-2xl font-black text-gray-800">{{ $stats['pessoal'] }}</p>
                    </div>
                </article>

                <article class="flex items-center rounded-3xl border border-gray-100 bg-white p-6 shadow-sm transition-transform hover:scale-105">
                    <div aria-hidden="true" class="mr-4 rounded-2xl bg-blue-100 p-4 text-2xl text-blue-600">💼</div>
                    <div>
                        <p class="text-sm font-bold uppercase text-gray-500">Trabalho</p>
                        <p class="text-2xl font-black text-gray-800">{{ $stats['trabalho'] }}</p>
                    </div>
                </article>

                <article class="flex items-center rounded-3xl border border-gray-100 bg-white p-6 shadow-sm transition-transform hover:scale-105">
                    <div aria-hidden="true" class="mr-4 rounded-2xl bg-amber-100 p-4 text-2xl text-amber-600">📍</div>
                    <div>
                        <p class="text-sm font-bold uppercase text-gray-500">Outros</p>
                        <p class="text-2xl font-black text-gray-800">{{ $stats['outros'] }}</p>
                    </div>
                </article>

                <a href="{{ route('contacts.create') }}" class="group flex items-center justify-center rounded-3xl bg-indigo-600 p-6 text-white shadow-lg transition-all hover:scale-105 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <span aria-hidden="true" class="mr-2 text-2xl transition-transform group-hover:rotate-12">+</span>
                    <span class="font-bold">Novo contato</span>
                </a>
            </div>

            @if (auth()->user()->role === 'admin')
                <h3 class="mb-6 text-lg font-bold text-gray-700">Administração do sistema</h3>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <article class="rounded-3xl bg-indigo-900 p-6 text-white shadow-xl">
                        <p class="text-xs font-bold uppercase opacity-70">Usuários totais</p>
                        <p class="text-4xl font-black">{{ $stats['total_users'] }}</p>
                    </article>

                    <article class="rounded-3xl border border-emerald-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-bold uppercase text-emerald-600">Usuários ativos</p>
                        <p class="text-4xl font-black text-gray-800">{{ $stats['active_users'] }}</p>
                    </article>

                    <article class="rounded-3xl border border-orange-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-bold uppercase text-orange-500">Aguardando ativação</p>
                        <p class="text-4xl font-black text-gray-800">{{ $stats['pending_users'] }}</p>
                        <a href="{{ route('admin.users') }}" class="mt-2 inline-block text-sm font-bold text-indigo-600 hover:underline">Ver usuários →</a>
                    </article>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
