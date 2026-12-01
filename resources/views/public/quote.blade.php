<section class="container py-5">
    <div id="public-quote" class="site-quote border rounded p-4 p-lg-5 bg-white"></div>
    <noscript><a href="mailto:{{ config('services.smartways.quote_to') }}">{{ $copy['fallback_mail'] }}</a></noscript>
</section>

@push('scripts')
    <script>
        window.smartwaysQuote = {{ \Illuminate\Support\Js::from([
            // Use the current design's route for React form submission.
            'action' => $link('quote.send'),
            'csrf' => csrf_token(),
            'errors' => $errors->toArray(),
            'status' => session('public_quote_status'),
            'values' => array_replace(
                ['category' => is_string(request()->query('category')) ? request()->query('category') : ''],
                \Illuminate\Support\Arr::only(session()->getOldInput(), array_keys($copy['fields'])),
            ),
            'fields' => $copy['fields'],
            'submit' => $copy['submit'],
            'sending' => $copy['sending'],
            'errorSummary' => $copy['form_errors'],
            'deliveryError' => $errors->first('quote'),
            'contactEmail' => config('services.smartways.quote_to'),
            'contactLabel' => $copy['fallback_mail'],
            'attachmentHelp' => $copy['attachment_help'],
        ]) }};
    </script>
    @viteReactRefresh
    @vite('resources/js/public-site.jsx')
@endpush
