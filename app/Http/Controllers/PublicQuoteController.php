<?php

namespace App\Http\Controllers;

use App\Mail\PublicQuoteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PublicQuoteController
{
    public function __invoke(Request $request): RedirectResponse
    {
        $locale = $request->route('locale');
        app()->setLocale($locale);

        // Validation and delivery both return to the design that submitted the form.
        $form = $request->route('routeFamily').'.'.$locale.'.quote';
        $data = $request->validate([
            'company' => ['required', 'string', 'max:160'],
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:255'],
            'sector' => ['nullable', 'string', 'max:160'],
            'location' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:160'],
            'details' => ['required', 'string', 'max:5000'],
            'quantity' => ['nullable', 'string', 'max:100'],
            'delivery_date' => ['nullable', 'date_format:Y-m-d'],
            'standards' => ['nullable', 'string', 'max:1000'],
            'comments' => ['nullable', 'string', 'max:2000'],
            'attachments' => ['nullable', 'array', 'max:3'],
            'attachments.*' => ['file', 'mimes:pdf,jpg,jpeg,png,webp,docx,xlsx,csv,txt', 'max:4096'],
        ], [], __('public_site.fields'));

        if (in_array(config('mail.default'), ['log', 'array'], true)) {
            return redirect()->route($form)->withInput()->withErrors(['quote' => __('public_site.delivery_unavailable')]);
        }

        try {
            Mail::to(config('services.smartways.quote_to'))->send(
                new PublicQuoteRequest(Arr::except($data, ['attachments']), $data['attachments'] ?? []),
            );
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return redirect()->route($form)->withInput()->withErrors(['quote' => __('public_site.delivery_unavailable')]);
        }

        return redirect()->route($form)->with('public_quote_status', __('public_site.sent'));
    }
}
