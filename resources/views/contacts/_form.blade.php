@csrf

<div class="space-y-6">
    <div>
        <x-input-label for="photo" value="Foto do contato (opcional)" class="mb-2 font-bold text-gray-700" />
        @isset($contact)
            @if ($contact->photo)
                <img src="{{ asset('storage/' . $contact->photo) }}" alt="Foto atual de {{ $contact->name }}" class="mb-4 h-20 w-20 rounded-xl object-cover shadow-sm">
            @endif
        @endisset
        <input id="photo" name="photo" type="file" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-full file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:font-semibold file:text-indigo-700 transition-all hover:file:bg-indigo-100">
        <p class="mt-2 text-sm text-gray-500">Envie uma imagem de até 2 MB. Ao editar, deixe vazio para manter a foto atual.</p>
        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="name" value="Nome completo" class="mb-2 font-bold text-gray-700" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-lg border-gray-200 py-3 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500" :value="old('name', $contact->name ?? '')" placeholder="Nome do contato" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div>
            <x-input-label for="phone" value="Telefone" class="mb-2 font-bold text-gray-700" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full rounded-lg border-gray-200 py-3 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500" :value="old('phone', $contact->phone ?? '')" placeholder="(00) 00000-0000" required />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="type" value="Categoria" class="mb-2 font-bold text-gray-700" />
            <select id="type" name="type" class="mt-1 block w-full rounded-lg border-gray-200 py-3 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500" required>
                @foreach (['Pessoal', 'Trabalho', 'Outros'] as $type)
                    <option value="{{ $type }}" @selected(old('type', $contact->type ?? 'Pessoal') === $type)>{{ $type }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('type')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label for="email" value="E-mail (opcional)" class="mb-2 font-bold text-gray-700" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-lg border-gray-200 py-3 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500" :value="old('email', $contact->email ?? '')" placeholder="contato@email.com" />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="notes" value="Notas rápidas (opcional)" class="mb-2 font-bold text-gray-700" />
        <textarea id="notes" name="notes" rows="4" placeholder="Alguma observação importante?" class="mt-1 block w-full rounded-lg border-gray-200 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes', $contact->notes ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
    </div>
</div>

<div class="mt-10 flex flex-col-reverse items-stretch justify-between gap-4 border-t border-gray-100 pt-6 sm:flex-row sm:items-center">
    <a href="{{ route('contacts.index') }}" class="py-2 text-center text-sm font-bold text-gray-500 transition-colors hover:text-gray-800 sm:text-left">Voltar à agenda</a>
    <button type="submit" class="rounded-lg bg-indigo-600 px-8 py-3 font-bold text-white shadow-md transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-lg active:translate-y-0 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
        {{ $submitLabel }}
    </button>
</div>
