<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Minha Agenda') }}
            </h2>
            <a href="{{ route('contacts.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white shadow-sm transition hover:scale-105 hover:bg-indigo-700 active:scale-95">
                + Novo contato
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded border border-green-200 bg-green-100 px-4 py-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($contacts->isEmpty())
                <div class="rounded-xl bg-white px-6 py-12 text-center shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800">Nenhum contato encontrado</h3>
                    <p class="mt-2 text-gray-500">Adicione o primeiro contato à sua agenda.</p>
                    <a href="{{ route('contacts.create') }}" class="mt-6 inline-flex rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
                        Adicionar contato
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($contacts as $contact)
                        <article class="group rounded-xl border border-gray-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                            <div class="flex items-start gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xl font-bold uppercase text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white">
                                    {{ mb_substr($contact->name, 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="truncate text-lg font-bold text-gray-800">{{ $contact->name }}</h3>
                                    <span class="mt-1 inline-block rounded bg-gray-100 px-2 py-1 text-xs font-semibold uppercase tracking-wide text-gray-600">
                                        {{ $contact->type }}
                                    </span>
                                </div>
                            </div>

                            <dl class="mt-6 space-y-2 text-sm text-gray-600">
                                <div><dt class="sr-only">Telefone</dt><dd>{{ $contact->phone }}</dd></div>
                                @if ($contact->email)
                                    <div><dt class="sr-only">E-mail</dt><dd class="break-all">{{ $contact->email }}</dd></div>
                                @endif
                                @if ($contact->notes)
                                    <div><dt class="sr-only">Observações</dt><dd class="line-clamp-3">{{ $contact->notes }}</dd></div>
                                @endif
                            </dl>

                            <div class="mt-6 flex items-center justify-end gap-3 border-t border-gray-100 pt-4">
                                <a href="{{ route('contacts.edit', $contact) }}" class="rounded px-3 py-2 text-sm font-semibold text-indigo-600 transition hover:bg-indigo-50 hover:text-indigo-800">
                                    Editar
                                </a>
                                <form method="POST" action="{{ route('contacts.destroy', $contact) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded px-3 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50 hover:text-red-800" onclick="return confirm('Excluir este contato?')">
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
