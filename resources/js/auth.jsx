import React, { useState } from 'react';
import { createRoot } from 'react-dom/client';

const page = window.smartwaysAuth;
const { screen, text, fields, errors } = page;
const current = text.screens[screen];

function ErrorMessages({ messages, id }) {
    if (!messages?.length) return null;

    return <div id={id} className="invalid-feedback d-block" role="alert">
        {messages.map((message, index) => <div key={index}>{message}</div>)}
    </div>;
}

function Field({ name, type = 'text', autoComplete, autoFocus = false, required = true }) {
    const [visible, setVisible] = useState(false);
    const password = type === 'password';
    const invalid = Boolean(errors[name]?.length);
    const errorId = name + '-error';
    const input = <input
        className={'form-control' + (invalid ? ' is-invalid' : '')}
        id={name}
        name={name}
        type={password && visible ? 'text' : type}
        defaultValue={password ? undefined : page.values[name] ?? ''}
        autoComplete={autoComplete}
        inputMode={name === 'token' ? 'numeric' : undefined}
        maxLength={name === 'token' ? 6 : undefined}
        autoFocus={autoFocus}
        aria-invalid={invalid}
        aria-describedby={invalid ? errorId : undefined}
        placeholder={password ? '············' : undefined}
        required={required}
    />;

    return <div className="mb-6">
        <div className="d-flex justify-content-between align-items-baseline">
            <label className="form-label" htmlFor={name}>{fields[name] ?? text[name === 'identifier' ? 'login_identifier' : name]}</label>
            {password && screen === 'login' && <a href={page.forgotUrl}><small>{text.forgot}</small></a>}
        </div>
        {password ? <div className="input-group input-group-merge">
            {input}
            <button type="button" className="input-group-text" onClick={() => setVisible(!visible)}
                aria-label={visible ? text.hide_password : text.show_password}>
                <span className={'icon-base bx ' + (visible ? 'bx-show' : 'bx-hide')} aria-hidden="true" />
            </button>
        </div> : input}
        <ErrorMessages messages={errors[name]} id={errorId} />
    </div>;
}

function Authentication() {
    const [submitting, setSubmitting] = useState(false);
    const credentials = screen !== 'forgot';
    const newPassword = screen === 'register' || screen === 'reset';
    const remainingErrors = Object.entries(errors)
        .filter(([name]) => !['identifier', 'email', 'firstname', 'lastname', 'surname', 'token', 'password', 'password_confirmation'].includes(name))
        .flatMap(([, messages]) => messages);

    return <>
        <h1 className="h4 mb-1">{current.title}</h1>
        <p className="mb-6">{current.description}</p>
        {page.status && <div className="alert alert-success" role="status">{page.status}</div>}
        {remainingErrors.length > 0 && <div className="alert alert-danger" role="alert">
            {remainingErrors.map((message, index) => <div key={index}>{message}</div>)}
        </div>}
        <form className="mb-6" action={page.action} method="post" noValidate onSubmit={() => setSubmitting(true)}>
            <input name="_token" type="hidden" value={page.csrf} />
            {screen === 'register' && <>
                <Field name="firstname" autoComplete="given-name" autoFocus />
                <Field name="lastname" autoComplete="family-name" />
                <Field name="surname" autoComplete="additional-name" required={false} />
            </>}
            {screen === 'login'
                ? <Field name="identifier" autoComplete="username" autoFocus />
                : <Field name="email" type="email" autoComplete="email" autoFocus={screen !== 'register'} />}
            {screen === 'reset' && <Field name="token" autoComplete="one-time-code" />}
            {credentials && <Field name="password" type="password" autoComplete={newPassword ? 'new-password' : 'current-password'} />}
            {newPassword && <Field name="password_confirmation" type="password" autoComplete="new-password" />}
            {screen === 'login' && <div className="form-check mb-6">
                <input name="remember" id="remember" type="checkbox" className="form-check-input" value="1" defaultChecked={Boolean(page.values.remember)} />
                <label className="form-check-label" htmlFor="remember">{text.remember}</label>
            </div>}
            <button className="btn btn-primary d-grid w-100" disabled={submitting}>{current.submit}</button>
        </form>
        {page.registrationUrl && <p className="text-center mb-0"><a href={page.registrationUrl}>{text.create_account}</a></p>}
        {screen !== 'login' && <p className="text-center mb-0"><a href={page.loginUrl}>{text.back_to_login}</a></p>}
    </>;
}

createRoot(document.getElementById('auth-panel')).render(<Authentication />);
