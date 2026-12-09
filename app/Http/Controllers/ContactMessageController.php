<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Http\Resources\ContactMessageResource;
use App\Models\ContactMessage;

class ContactMessageController extends Controller
{
    public function create()
    {
        return view('pages.contact', [
            'theme' => [
                'name' => 'forest',
                'background' => 'linear-gradient(160deg, #052e16 0%, #15803d 50%, #84cc16 100%)',
                'surface' => '#14532d',
                'card' => 'rgba(255,255,255,0.08)',
                'text' => '#f0fdf4',
                'muted' => '#dcfce7',
                'accent' => '#fde68a',
            ],
        ]);
    }

    public function store(StoreContactMessageRequest $request)
    {
        $message = ContactMessage::create([
            'name' => $request->string('name'),
            'email' => $request->string('email')->toString() ?: null,
            'phone' => $request->string('phone')->toString() ?: null,
            'subject' => $request->string('subject')->toString() ?: null,
            'message' => $request->string('message'),
            'source_page' => $request->string('source_page')->toString() ?: 'contact',
            'status' => 'new',
        ]);

        return redirect()
            ->route('contact.create')
            ->with('success', 'Thanks, we have received your message and will respond shortly.')
            ->with('latest_message', ContactMessageResource::make($message)->resolve());
    }
}