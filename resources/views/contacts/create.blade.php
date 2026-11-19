<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ __('Adicionar contato') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl border-t-4 border-indigo-500 bg-white p-6 shadow-xl sm:p-8">
                <form method="POST" action="{{ route('contacts.store') }}">
                    @include('contacts._form', ['submitLabel' => 'Salvar contato'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
