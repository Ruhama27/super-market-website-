<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Services\ContactMessageService;
use Illuminate\Http\RedirectResponse;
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
    public function submitContact(ContactMessageRequest $request, ContactMessageService $contactMessages): RedirectResponse
    {
        $contactMessages->store($request->validated(), $request->ip());

        return redirect()
            ->route('contact')
            ->with('contact_success', 'Thank you for reaching out to Hulu Mart. Your message has been received.');
    }
}
