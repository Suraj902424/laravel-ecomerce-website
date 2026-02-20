<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Admin ke liye messages ki list dikhana.
     */
    public function index(): View
    {
        $messages = Contact::latest()->get();
        return view('admin.messages.index', compact('messages'));
    }

    /**
     * Form data save karna.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validation: 'validated()' function ka use karke sirf sahi data filter karein
        $validatedData = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // Database Entry: Mass assignment ka use karein (Clean & Fast)
        Contact::create($validatedData);

        return back()->with('success', 'Thank you! Your message has been received.');
    }

    /**
     * Message delete karna.
     */
    public function destroy(int $id): RedirectResponse
    {
        $message = Contact::findOrFail($id);
        $message->delete();

        return back()->with('success', 'Message deleted successfully!');
    }
}