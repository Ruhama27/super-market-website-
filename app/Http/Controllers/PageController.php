<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display the About Us page.
     */
    public function about(): View
    {
        return view('pages.about');
    }

    /**
     * Display the Contact Us page.
     */
    public function contact(): View
    {
        return view('pages.contact', [
            'contact' => config('hulumart.contact'),
        ]);
    }

    /**
     * Handle a validated Contact Us form submission.
     */
    public function submitContact(ContactMessageRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Log::info('Hulu Mart contact inquiry received.', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
        ]);

        return redirect()
            ->route('contact')
            ->with('contact_success', 'Thank you for reaching out to Hulu Mart. Your message has been received.');
    }
}
