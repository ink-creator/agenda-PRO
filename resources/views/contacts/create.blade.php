<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold leading-tight text-gray-900">{{ __('Novo contato') }}</h2>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-10 sm:py-12">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white p-6 shadow-xl sm:p-8">
                <div class="mb-8 border-b border-gray-100 pb-6">
                    <p class="text-sm font-semibold uppercase text-indigo-700">Agenda pessoal</p>
                    <h3 class="mt-2 text-xl font-bold text-gray-900">Adicione alguém à sua agenda</h3>
                    <p class="mt-1 text-sm text-gray-600">Preencha as informações abaixo. Você poderá atualizá-las depois.</p>
                </div>
                <form method="POST" action="{{ route('contacts.store') }}" enctype="multipart/form-data">
                    @include('contacts._form', ['submitLabel' => 'Salvar contato'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
