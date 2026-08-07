<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the contacts.
     */
    public function index()
    {
        $contacts = Contact::where('user_id', Auth::id())
            ->orderBy('name', 'asc')
            ->get();

        return view('contacts', compact('contacts'));
    }

    /**
     * Store a newly created contact.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'label' => 'nullable|string|max:50',
        ]);

        $normalizedPhone = $this->normalizePhone($request->phone);

        // Check if contact already exists for this user
        $exists = Contact::where('user_id', Auth::id())
            ->where('phone', $normalizedPhone)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Kontak dengan nomor ini sudah terdaftar.');
        }

        Contact::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'phone' => $normalizedPhone,
            'label' => $request->label,
        ]);

        return redirect()->route('contacts.index')->with('success', 'Kontak berhasil ditambahkan.');
    }

    /**
     * Update the specified contact.
     */
    public function update(Request $request, Contact $contact)
    {
        if ($contact->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'label' => 'nullable|string|max:50',
        ]);

        $normalizedPhone = $this->normalizePhone($request->phone);

        // Check if phone belongs to another contact
        $exists = Contact::where('user_id', Auth::id())
            ->where('phone', $normalizedPhone)
            ->where('id', '!=', $contact->id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Nomor ini sudah digunakan oleh kontak lain.');
        }

        $contact->update([
            'name' => $request->name,
            'phone' => $normalizedPhone,
            'label' => $request->label,
        ]);

        return redirect()->route('contacts.index')->with('success', 'Kontak berhasil diupdate.');
    }

    /**
     * Remove the specified contact.
     */
    public function destroy(Contact $contact)
    {
        if ($contact->user_id !== Auth::id()) {
            abort(403);
        }

        $contact->delete();

        return redirect()->route('contacts.index')->with('success', 'Kontak berhasil dihapus.');
    }

    /**
     * Normalize phone numbers to the format 62...
     */
    private function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }
        return $phone;
    }
}
