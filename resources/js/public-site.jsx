import { useState } from 'react';
import { createRoot } from 'react-dom/client';

const quote = window.smartwaysQuote;
const inputs = [
    { name: 'company', required: true, autoComplete: 'organization', max: 160 },
    { name: 'name', required: true, autoComplete: 'name', max: 160 },
    { name: 'email', required: true, type: 'email', autoComplete: 'email', max: 255 },
    { name: 'sector', max: 160 },
    { name: 'location', required: true, max: 255 },
    { name: 'category', max: 160 },
    { name: 'details', required: true, multiline: true, max: 5000 },
    { name: 'quantity', max: 100 },
    { name: 'delivery_date', type: 'date' },
    { name: 'standards', multiline: true, max: 1000 },
    { name: 'comments', multiline: true, max: 2000 },
    { name: 'attachments', type: 'file' },
];

function QuoteField({ field }) {
    const { name, required, type = 'text', autoComplete, max, multiline } = field;
    const isFile = type === 'file';
    const id = 'rfq-' + name;
    const feedbackId = id + '-errors';
    const errors = Object.entries(quote.errors).flatMap(([key, messages]) =>
        key === name || key.startsWith(name + '.') ? messages : [],
    );
    const props = {
        id,
        name: isFile ? 'attachments[]' : name,
        className: 'form-control' + (errors.length ? ' is-invalid' : ''),
        required,
        maxLength: max,
        'aria-invalid': errors.length > 0,
        'aria-describedby': [errors.length && feedbackId, isFile && id + '-help'].filter(Boolean).join(' ') || undefined,
    };
    const value = typeof quote.values[name] === 'string' ? quote.values[name] : '';

    return <div className={multiline || isFile ? 'col-12' : 'col-md-6'}>
        <label className="form-label fw-semibold" htmlFor={id}>{quote.fields[name]}{required ? ' *' : ''}</label>
        {multiline ? <textarea {...props} rows={name === 'details' ? 5 : 3} defaultValue={value} /> : (
            <input {...props} type={type} autoComplete={autoComplete} multiple={isFile}
                accept={isFile ? '.pdf,.jpg,.jpeg,.png,.webp,.docx,.xlsx,.csv,.txt' : undefined}
                defaultValue={isFile ? undefined : value} />
        )}
        {isFile && <div className="form-text" id={id + '-help'}>{quote.attachmentHelp}</div>}
        {errors.length > 0 && <div className="invalid-feedback" id={feedbackId}>{errors.join(' ')}</div>}
    </div>;
}

function QuoteForm() {
    const [submitting, setSubmitting] = useState(false);

    return <>
        {quote.status && <p className="alert alert-success" role="status">{quote.status}</p>}
        {quote.deliveryError ? <div className="alert alert-danger" role="alert">
            {quote.deliveryError} <a className="alert-link" href={'mailto:' + quote.contactEmail}>{quote.contactLabel}</a>
        </div> : Object.keys(quote.errors).length > 0 && <p className="alert alert-danger" role="alert">{quote.errorSummary}</p>}
        <form className="row g-4" action={quote.action} method="post" encType="multipart/form-data"
            onSubmit={() => setSubmitting(true)}>
            <input type="hidden" name="_token" value={quote.csrf} />
            {inputs.map((field) => <QuoteField key={field.name} field={field} />)}
            <div className="col-12">
                <button type="submit" className="btn btn-primary rounded-pill py-3 px-4" disabled={submitting}>
                    {submitting ? quote.sending : quote.submit}
                </button>
            </div>
        </form>
    </>;
}

const root = document.getElementById('public-quote');
if (root) createRoot(root).render(<QuoteForm />);
