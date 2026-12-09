<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateContactMessageRequest;
use App\Models\ContactMessage;

class AdminContactMessageController extends Controller
{
    public function edit(ContactMessage $contactMessage)
    {
        return view('admin.contact-messages-edit', [
            'theme' => [
                'background' => 'linear-gradient(160deg, #052e16 0%, #15803d 50%, #84cc16 100%)',
                'surface' => '#14532d',
                'card' => 'rgba(20, 83, 45, 0.72)',
                'text' => '#f0fdf4',
                'muted' => '#dcfce7',
                'accent' => '#fde68a',
            ],
            'contactMessage' => $contactMessage,
        ]);
    }

    public function update(UpdateContactMessageRequest $request, ContactMessage $contactMessage)
    {
        $contactMessage->update($request->validated());

        return redirect()
            ->route('admin.contact-messages')
            ->with('success', 'Contact message updated successfully.');
    }
}