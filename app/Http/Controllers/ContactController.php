<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['search'] ?? '');
        $query = $request->user()->contacts();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $contacts = $query->latest()->get();

        return view('contacts.index', compact('contacts', 'search'));
    }

    public function exportPdf()
    {
        $contacts = auth()->user()->contacts()->latest()->get();
        $pdf = Pdf::loadView('contacts.pdf', compact('contacts'));

        return $pdf->download('minha_agenda.pdf');
    }

    public function create(): View
    {
        return view('contacts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        unset($data['photo']);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('contacts', 'public');

            if (! $photoPath) {
                return back()
                    ->withInput($request->except('photo'))
                    ->withErrors(['photo' => 'Não foi possível salvar a foto. Tente novamente.']);
            }

            $data['photo'] = $photoPath;
        }

        $request->user()->contacts()->create($data);

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contato cadastrado com sucesso!');
    }

    public function edit(Request $request, Contact $contact): View
    {
        return view('contacts.edit', [
            'contact' => $this->ownedContact($request, $contact),
        ]);
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $contact = $this->ownedContact($request, $contact);
        $data = $this->validatedData($request);
        unset($data['photo']);

        $newPhotoPath = null;

        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')->store('contacts', 'public');

            if (! $newPhotoPath) {
                return back()
                    ->withInput($request->except('photo'))
                    ->withErrors(['photo' => 'Não foi possível salvar a foto. Tente novamente.']);
            }

            $data['photo'] = $newPhotoPath;
        }

        $oldPhotoPath = $contact->photo;
        $contact->update($data);

        if ($newPhotoPath && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()
            ->route('contacts.index')
            ->with('update', 'Contato atualizado com sucesso!');
    }

    public function destroy(Request $request, Contact $contact): RedirectResponse
    {
        $contact = $this->ownedContact($request, $contact);
        $photoPath = $contact->photo;
        $contact->delete();

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()
            ->route('contacts.index')
            ->with('delete', 'Contato removido com sucesso!');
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
            'photo' => ['nullable', 'image', 'max:2048'],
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
