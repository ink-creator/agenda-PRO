<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <h2 class="text-2xl font-bold leading-tight text-gray-900">
                {{ __('Minha Agenda') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('contacts.pdf') }}"
                    class="inline-flex items-center rounded-full border border-transparent bg-red-600 px-6 py-3 font-bold uppercase tracking-widest text-white shadow-lg transition-all duration-300 hover:bg-red-700">
                    📄 PDF
                </a>
                <a href="{{ route('contacts.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-transparent bg-indigo-600 px-6 py-3 font-bold text-white shadow-md transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-lg active:translate-y-0 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <span aria-hidden="true" class="text-xl leading-none">+</span>
                    Adicionar contato
                </a>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div role="status" class="mb-6 flex items-center rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 shadow-sm">
                    <span aria-hidden="true" class="mr-3 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-100 font-bold">✓</span>
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-8">
                <form action="{{ route('contacts.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row">
                    <div class="group relative min-w-0 flex-1">
                        <label for="contact-search" class="sr-only">Buscar contatos por nome ou e-mail</label>
                        <input id="contact-search" type="search" name="search" value="{{ $search }}"
                            placeholder="Buscar por nome ou e-mail..."
                            class="w-full rounded-xl border-0 bg-white py-4 pl-12 pr-4 shadow-sm transition duration-300 focus:ring-2 focus:ring-indigo-500">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400 transition-colors group-focus-within:text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <button type="submit" class="flex-1 rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white shadow-md transition hover:bg-indigo-700 active:scale-95 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:flex-none">
                            Buscar
                        </button>
                        @if ($search !== '')
                            <a href="{{ route('contacts.index') }}" class="inline-flex items-center justify-center rounded-xl px-4 py-3 font-semibold text-gray-500 transition hover:bg-red-50 hover:text-red-600 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                Limpar
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($contacts->isEmpty())
                @if ($search !== '')
                    <div class="rounded-3xl bg-white p-10 text-center shadow-sm sm:p-12">
                        <div aria-hidden="true" class="mb-4 text-5xl">🔍</div>
                        <h3 class="text-xl font-bold text-gray-700">Nenhum contato encontrado</h3>
                        <p class="mt-2 text-gray-500">Não encontramos resultados para “{{ $search }}”.</p>
                        <a href="{{ route('contacts.index') }}" class="mt-4 inline-block font-bold text-indigo-600 hover:underline">Ver todos os contatos</a>
                    </div>
                @else
                    <div class="rounded-lg border border-dashed border-gray-300 bg-white px-6 py-14 text-center shadow-sm sm:px-12">
                        <div aria-hidden="true" class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-indigo-50 text-3xl font-light text-indigo-600">+</div>
                        <h3 class="mt-5 text-xl font-bold text-gray-900">Sua agenda está vazia</h3>
                        <p class="mx-auto mt-2 max-w-md text-gray-600">Guarde os dados importantes em um só lugar. Adicione seu primeiro contato para começar.</p>
                        <a href="{{ route('contacts.create') }}" class="mt-6 inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Adicionar primeiro contato
                        </a>
                    </div>
                @endif
            @else
                <p class="mb-5 text-sm font-medium text-gray-600">
                    {{ $contacts->count() }} {{ $contacts->count() === 1 ? 'contato' : 'contatos' }}
                </p>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($contacts as $contact)
                        <article class="group rounded-lg border border-gray-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-lg">
                            <div class="flex min-w-0 items-center gap-4">
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-indigo-600 text-2xl font-bold uppercase text-white shadow-sm transition duration-300 group-hover:rotate-3 group-hover:bg-indigo-700">
                                    @if ($contact->photo)
                                        <img src="{{ asset('storage/' . $contact->photo) }}" alt="Foto de {{ $contact->name }}" class="h-full w-full object-cover">
                                    @else
                                        {{ mb_substr($contact->name, 0, 1) }}
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h3 class="truncate text-lg font-bold text-gray-900 transition-colors group-hover:text-indigo-700">{{ $contact->name }}</h3>
                                    <span class="mt-1 inline-block rounded bg-gray-100 px-2 py-1 text-xs font-semibold uppercase text-gray-600">
                                        {{ $contact->type }}
                                    </span>
                                </div>
                            </div>

                            <dl class="mt-6 space-y-2 text-sm text-gray-600">
                                <div class="flex items-center gap-3 rounded-md px-2 py-2 transition-colors group-hover:bg-indigo-50">
                                    <dt class="w-16 shrink-0 text-xs font-semibold uppercase text-gray-400">Telefone</dt>
                                    <dd class="min-w-0 break-words font-medium">{{ $contact->phone }}</dd>
                                </div>
                                @if ($contact->email)
                                    <div class="flex items-center gap-3 rounded-md px-2 py-2 transition-colors group-hover:bg-indigo-50">
                                        <dt class="w-16 shrink-0 text-xs font-semibold uppercase text-gray-400">E-mail</dt>
                                        <dd class="min-w-0 break-all font-medium">{{ $contact->email }}</dd>
                                    </div>
                                @endif
                                @if ($contact->notes)
                                    <div class="border-t border-gray-100 pt-3">
                                        <dt class="text-xs font-semibold uppercase text-gray-400">Observações</dt>
                                        <dd class="mt-1 line-clamp-3 whitespace-pre-line">{{ $contact->notes }}</dd>
                                    </div>
                                @endif
                            </dl>

                            <div class="mt-6 flex items-center justify-between gap-3 border-t border-gray-100 pt-4">
                                <a href="{{ route('contacts.edit', $contact) }}" class="rounded-md px-3 py-2 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-50 hover:text-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    Editar contato
                                </a>
                                <form method="POST" action="{{ route('contacts.destroy', $contact) }}" onsubmit="return confirm('Excluir este contato?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md px-3 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50 hover:text-red-800 focus:outline-none focus:ring-2 focus:ring-red-500">
                                        Excluir
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
