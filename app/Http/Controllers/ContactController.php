<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $contacts = $request->user()->contacts()->latest()->get();

        return view('contacts.index', compact('contacts'));
    }

    public function create(): View
    {
        return view('contacts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->contacts()->create($this->validatedData($request));

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contato salvo com sucesso!');
    }

    public function edit(Request $request, Contact $contact): View
    {
        return view('contacts.edit', [
            'contact' => $this->ownedContact($request, $contact),
        ]);
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $this->ownedContact($request, $contact)->update($this->validatedData($request));

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contato atualizado com sucesso!');
    }

    public function destroy(Request $request, Contact $contact): RedirectResponse
    {
        $this->ownedContact($request, $contact)->delete();

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contato excluído com sucesso!');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'type' => ['required', 'in:Pessoal,Trabalho,Outros'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    private function ownedContact(Request $request, Contact $contact): Contact
    {
        abort_unless(
            (int) $contact->user_id === (int) $request->user()->getKey(),
            403,
            'Acesso negado.'
        );

        return $contact;
    }
}
