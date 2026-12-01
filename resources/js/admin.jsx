import React, { useEffect, useId, useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';

const page = window.smartwaysAdmin;
const { text, locale, section, base, csrf } = page;
const url = (name, id) => base + '/' + name + (id ? '/' + id : '');
const label = (name) => text.fields[name] ?? name;
const enumLabel = (value) => {
    const translated = Object.hasOwn(text.enums, value) ? text.enums[value] : value;
    return translated ? translated.charAt(0).toUpperCase() + translated.slice(1) : '';
};

function Icon({ name }) {
    return <span className={'icon-base bx bx-' + name} aria-hidden="true" />;
}

function Pager({ pagination }) {
    if (!pagination || pagination.last < 2) return null;
    return <nav className="d-flex justify-content-end align-items-center gap-2 mt-4">
        {pagination.previous && <a className="btn btn-outline-secondary" href={pagination.previous}>{text.previous}</a>}
        <span>{pagination.current} / {pagination.last}</span>
        {pagination.next && <a className="btn btn-outline-secondary" href={pagination.next}>{text.next}</a>}
    </nav>;
}

function Csrf({ method }) {
    return <>
        <input name="_token" type="hidden" value={csrf} />
        {method && <input name="_method" type="hidden" value={method} />}
    </>;
}

function TextValue({ name, value, fields = page.fields }) {
    const field = fields?.[name];
    if (value == null || value === '') return '—';
    if (['select', 'radio'].includes(field?.type)) return enumLabel(value);
    if (['country', 'currency'].includes(field?.type)) return field.choices[value] ?? value;
    if (field?.type === 'relation') return field.choices[value] ?? '#' + value;
    if (field?.type === 'roles') return value.map((id) => field.choices[id]).filter(Boolean).join(', ') || '—';
    if (field?.type === 'file' || field?.type === 'crop') {
        return <img className="img-fluid rounded" src={value} width="160" alt={label(name)} />;
    }
    if (field?.type === 'color') return <><input className="form-control form-control-color d-inline-block me-2" type="color" value={/^#[a-f\d]{6}$/i.test(value) ? value : '#000000'} disabled />{value}</>;
    if (typeof value === 'object') return value[locale] || value[locale === 'fr' ? 'en' : 'fr'] || '—';
    if (typeof value === 'boolean') return value ? text.yes : text.no;
    return value;
}

function RecordTable({ rows, columns, actions, fields = page.fields }) {
    return <div className="card">
        <div className="table-responsive">
            <table className="table table-hover">
                <thead><tr>{columns.map((name) => <th key={name} scope="col">{label(name)}</th>)}{actions && <th scope="col">{text.actions}</th>}</tr></thead>
                <tbody>
                    {rows.map((row) => <tr key={row.id}>
                        {columns.map((name) => <td key={name}><TextValue name={name} value={row[name]} fields={fields} /></td>)}
                        {actions && <td className="text-nowrap">{actions(row)}</td>}
                    </tr>)}
                    {!rows.length && <tr><td colSpan={columns.length + (actions ? 1 : 0)}>{text.empty}</td></tr>}
                </tbody>
            </table>
        </div>
    </div>;
}

function Dashboard() {
    const icons = { category: 'category', product: 'package', user: 'user' };
    return <>
        <div className="row g-4 mb-6">
            {Object.entries(page.counts).map(([name, count]) => <div className="col-md-4" key={name}>
                <a className="card h-100" href={url(name)}>
                    <div className="card-body d-flex align-items-center gap-4">
                        <span className="avatar avatar-initial rounded bg-label-primary"><Icon name={icons[name]} /></span>
                        <div><div className="text-body">{text.pages[name]}</div><strong className="h4 mb-0">{count}</strong></div>
                    </div>
                </a>
            </div>)}
        </div>
        {page.groups.map((group) => <section className="mb-6" key={group.section}>
            <h2 className="h5">{({ product: text.latest_products, user: text.latest_users })[group.section] ?? text.pages.payment}</h2>
            <RecordTable {...group} actions={(row) => <a className="btn btn-sm btn-icon btn-text-primary" href={url(group.section, row.id)} title={text.view} aria-label={text.view}><Icon name="show" /></a>} />
            <Pager pagination={group.pagination} />
        </section>)}
    </>;
}

function Notifications() {
    return <>
        <div className="list-group">
            {!page.rows.length && <div className="list-group-item">{text.empty}</div>}
            {page.rows.map((row) => {
                const className = 'list-group-item d-flex justify-content-between gap-3' + (row.read ? '' : ' fw-semibold');
                const content = <><span>{row.message}</span><time className="text-body-secondary text-nowrap">{row.date}</time></>;
                return row.url
                    ? <a key={row.id} className={className + ' list-group-item-action'} href={row.url}>{content}</a>
                    : <div key={row.id} className={className}>{content}</div>;
            })}
        </div>
        <Pager pagination={page.pagination} />
    </>;
}

function Modal({ title, close, children, footer }) {
    const ref = useRef(null);
    const titleId = useId();
    useEffect(() => {
        const element = ref.current;
        const modal = new window.bootstrap.Modal(element);
        const onHidden = () => close();
        element.addEventListener('hidden.bs.modal', onHidden);
        modal.show();
        return () => {
            element.removeEventListener('hidden.bs.modal', onHidden);
            modal.dispose();
        };
    }, [close]);
    return <div ref={ref} className="modal" tabIndex="-1" aria-labelledby={titleId}>
        <div className="modal-dialog modal-lg modal-dialog-scrollable">
            <div className="modal-content">
                <div className="modal-header"><h2 id={titleId} className="modal-title h5">{title}</h2><button className="btn-close" type="button" aria-label={text.close} data-bs-dismiss="modal" /></div>
                <div className="modal-body">{children}</div>
                {footer && <div className="modal-footer">{footer}</div>}
            </div>
        </div>
    </div>;
}

function CropField({ name, id, value }) {
    const input = useRef(null);
    const canvas = useRef(null);
    const revision = useRef(0);
    const [image, setImage] = useState(null);
    const [zoom, setZoom] = useState(1);
    const [horizontal, setHorizontal] = useState(0.5);
    const [vertical, setVertical] = useState(0.5);
    const [error, setError] = useState(false);
    const [loading, setLoading] = useState(false);
    const cover = name === 'cover_url';
    const width = cover ? 960 : 480;
    const height = cover ? 360 : 480;

    useEffect(() => {
        if (!image) return;
        const scale = Math.max(width / image.width, height / image.height) * zoom;
        const drawWidth = image.width * scale;
        const drawHeight = image.height * scale;
        const context = canvas.current.getContext('2d');
        context.fillStyle = '#fff';
        context.fillRect(0, 0, width, height);
        context.drawImage(image, (width - drawWidth) * horizontal, (height - drawHeight) * vertical, drawWidth, drawHeight);
        const data = atob(canvas.current.toDataURL('image/jpeg', 0.9).split(',')[1]);
        const bytes = Uint8Array.from(data, (character) => character.charCodeAt(0));
        const transfer = new DataTransfer();
        transfer.items.add(new File([bytes], name + '.jpg', { type: 'image/jpeg' }));
        input.current.files = transfer.files;
        input.current.setCustomValidity('');
    }, [image, zoom, horizontal, vertical, width, height, name]);

    async function load(event) {
        const file = event.target.files[0];
        const currentRevision = ++revision.current;
        setImage(null);
        setError(false);
        input.current.setCustomValidity('');
        if (!file) {
            setLoading(false);
            return;
        }
        input.current.setCustomValidity(text.crop_loading);
        setLoading(true);
        const source = URL.createObjectURL(file);
        try {
            const next = new Image();
            next.src = source;
            await next.decode();
            if (currentRevision !== revision.current || !input.current) return;
            setZoom(1);
            setHorizontal(0.5);
            setVertical(0.5);
            setImage(next);
        } catch {
            if (currentRevision !== revision.current || !input.current) return;
            setError(true);
            input.current.value = '';
            input.current.setCustomValidity('');
        } finally {
            URL.revokeObjectURL(source);
            if (currentRevision === revision.current && input.current) setLoading(false);
        }
    }

    return <>
        <input ref={input} id={id} className="form-control" name={name} type="file" accept="image/jpeg,image/png,image/webp" onChange={load} />
        {error && <p className="text-danger mt-2" role="alert">{text.crop_error}</p>}
        {loading && <progress className="mt-2" aria-label={label(name)} />}
        {!image && value && <img className="img-fluid rounded mt-3" width={cover ? 320 : 120} src={value} alt={label(name)} />}
        {image && <>
            <canvas className="img-fluid rounded my-3 d-block" ref={canvas} width={width} height={height} aria-label={label(name)} />
            {[
                ['zoom', zoom, 1, 3, setZoom],
                ['horizontal', horizontal, 0, 1, setHorizontal],
                ['vertical', vertical, 0, 1, setVertical],
            ].map(([key, current, min, max, setter]) => <label key={key} className="form-label d-block">
                {text[key]}<input className="form-range" type="range" min={min} max={max} step="0.01" value={current} onChange={(event) => setter(Number(event.target.value))} />
            </label>)}
        </>}
    </>;
}

function Field({ name, field, value, group, errorGroup, onChange, prefix }) {
    const id = useId();
    const fieldName = group ? group + '[' + name + ']' : name;
    const errorKey = errorGroup ? errorGroup + '.' + name : name;
    const current = value ?? field.default ?? '';
    const common = { id, name: fieldName, required: field.required, maxLength: field.max };
    let control;

    switch (field.type) {
        case 'translated':
            return <fieldset className="mb-4">
                <legend className="form-label">{label(name)}</legend>
                <div className="row g-3">
                    {Object.entries({ fr: 'Français', en: 'English' }).map(([code, language]) => <div className="col-md-6" key={code}>
                        <label className="form-label" htmlFor={id + code} lang={code}>{language}</label>
                        <textarea id={id + code} className="form-control" name={fieldName + '[' + code + ']'} required={field.required} defaultValue={current?.[code] ?? ''} rows={name.includes('name') || name.includes('title') ? 1 : 3} />
                    </div>)}
                </div>
                <FieldErrors prefix={errorKey} />
            </fieldset>;
        case 'radio':
            return <fieldset className="mb-4">
                <legend className="form-label">{label(name)}</legend>
                {field.options.map((option) => <div className="form-check form-check-inline" key={option}>
                    <input className="form-check-input" type="radio" name={fieldName} id={id + option} value={option} defaultChecked={current === option} />
                    <label className="form-check-label" htmlFor={id + option}>{enumLabel(option)}</label>
                </div>)}
                <FieldErrors prefix={errorKey} />
            </fieldset>;
        case 'country':
        case 'currency':
        case 'select':
        case 'relation':
        case 'roles': {
            const multiple = field.type === 'roles';
            const options = field.type === 'select' ? field.options.map((key) => [key, enumLabel(key)]) : Object.entries(field.choices);
            if (['country', 'currency'].includes(field.type) && current && !Object.hasOwn(field.choices, current)) {
                options.unshift([current, current]);
            }
            control = <select {...common} onChange={onChange} className="form-select" multiple={multiple} name={multiple ? fieldName + '[]' : fieldName} defaultValue={multiple ? (current || []).map(String) : current}>
                {!multiple && !field.required && field.default == null && <option value="">—</option>}
                {options.map(([key, title]) => <option key={key} value={key}>{field.type === 'currency' ? key + ' — ' + title : (title || '#' + key)}</option>)}
            </select>;
            break;
        }
        case 'tel':
            control = <div className="input-group">
                {prefix && <span className="input-group-text">{prefix}</span>}
                <input {...common} type="tel" className="form-control" defaultValue={current} onChange={onChange} autoComplete="tel" />
            </div>;
            break;
        case 'checkbox':
            control = <><input name={fieldName} type="hidden" value="0" /><input id={id} className="form-check-input ms-2" name={fieldName} type="checkbox" value="1" defaultChecked={Boolean(Number(current))} /></>;
            break;
        case 'textarea':
            control = <textarea {...common} className="form-control" defaultValue={current} rows="3" />;
            break;
        case 'crop':
            control = <CropField name={fieldName} id={id} value={current} />;
            break;
        case 'file':
            control = <><input {...common} className="form-control" type="file" accept="image/jpeg,image/png,image/webp" />{current && <img className="img-fluid rounded mt-3" width="160" src={current} alt={label(name)} />}</>;
            break;
        default:
            control = <input {...common} className={'form-control' + (field.type === 'color' ? ' form-control-color' : '')} type={field.type}
                defaultValue={field.type === 'color' ? (/^#[a-f\d]{6}$/i.test(current) ? current : '#696cff') : current}
                step={field.step} pattern={name === 'username' ? '[A-Za-z0-9]+' : undefined}
                autoComplete={field.type === 'password' ? 'new-password' : undefined}
                minLength={field.type === 'password' ? 8 : undefined} />;
    }

    return <div className="mb-4"><label htmlFor={id} className="form-label">{label(name)}</label>{control}<FieldErrors prefix={errorKey} /></div>;
}

function FieldErrors({ prefix }) {
    return Object.entries(page.errors).filter(([key]) => key === prefix || key.startsWith(prefix + '.'))
        .flatMap(([key, messages]) => messages.map((message, index) => <p key={key + index} className="text-danger small mt-1 mb-0">{message}</p>));
}

function Descriptions({ values }) {
    const nextKey = useRef(values?.length ?? 1);
    const [items, setItems] = useState(() => (values?.length ? Array.from(values) : [{}]).map((value, key) => ({ value, key })));

    return <fieldset className="mb-4">
        <legend className="h6">{text.descriptions}</legend>
        {items.map(({ value, key }) => <div key={key} className="border rounded p-3 mb-3">
            {value.id && <input type="hidden" name={'descriptions[' + key + '][id]'} value={value.id} />}
            {Object.entries(page.descriptionFields).map(([name, field]) => <Field key={name} name={name} field={field} value={value[name]} group={'descriptions[' + key + ']'} errorGroup={'descriptions.' + key} />)}
            {items.length > 1 && <button type="button" className="btn btn-sm btn-outline-danger" onClick={() => setItems(items.filter((item) => item.key !== key))}>{text.remove_description}</button>}
        </div>)}
        <button type="button" className="btn btn-outline-primary" onClick={() => setItems([...items, { value: {}, key: nextKey.current++ }])}><Icon name="plus" /> {text.add_description}</button>
    </fieldset>;
}

function EditForm({ row, id, mode }) {
    const isSelf = section === 'user' && Number(row?.id) === Number(page.self);
    const values = page.intent === mode && Object.keys(page.errors).length ? { ...row, ...page.old } : row;
    const [country, setCountry] = useState(values?.country ?? '');
    const [phone, setPhone] = useState(values?.phone ?? '');
    return <form id={id} method="post" action={url(section, row?.id && section !== 'account' ? row.id : null)} encType="multipart/form-data">
        <Csrf method={row ? 'PATCH' : null} />
        <input name="_admin_intent" type="hidden" value={mode} />
        {page.errors.descriptions?.map((message) => <p key={message} className="text-danger">{message}</p>)}
        {Object.entries(page.fields).filter(([name]) => !(isSelf && ['roles', 'status'].includes(name))).map(([name, field]) => <Field key={name} name={name} field={field} value={values?.[name]}
            onChange={name === 'country' ? (event) => setCountry(event.target.value) : name === 'phone' ? (event) => setPhone(event.target.value) : undefined}
            prefix={name === 'phone' && !phone.trimStart().startsWith('+') ? page.fields.phone?.prefixes?.[country] : undefined} />)}
        {section === 'pricing' && <Descriptions values={values?.descriptions ? Object.values(values.descriptions) : null} />}
        {section === 'account' && <button className="btn btn-primary">{text.save}</button>}
    </form>;
}

function Details({ row, fields = page.fields }) {
    return <dl className="row mb-0">
        {Object.entries(fields).filter(([name]) => name !== 'password').map(([name, field]) => <React.Fragment key={name}>
            <dt className="col-sm-4">{label(name)}</dt>
            <dd className="col-sm-8 text-break">
                {field.type === 'translated'
                    ? ['fr', 'en'].map((code) => <div key={code} lang={code}><strong>{code.toUpperCase()}</strong> {row[name]?.[code] ?? '—'}</div>)
                    : <TextValue name={name} value={row[name]} fields={fields} />}
            </dd>
        </React.Fragment>)}
        {row.descriptions && <>
            <dt className="col-12 h6 mt-3">{text.descriptions}</dt>
            <dd className="col-12">
                {row.descriptions.map((entry) => <div className="border rounded p-3 mb-3" key={entry.id}><Details row={entry} fields={page.descriptionFields} /></div>)}
            </dd>
        </>}
    </dl>;
}

function Filters() {
    if (!page.filter && section !== 'user') return null;
    return <form className="d-flex flex-wrap gap-3" action={url(section)}>
        {section === 'user' && <select className="form-select w-auto" name="role" aria-label={label('roles')} defaultValue={page.filters.role ?? ''} onChange={(event) => event.currentTarget.form.requestSubmit()}>
            <option value="">{text.all_roles}</option>
            {Object.entries(page.fields.roles.choices).map(([id, role]) => <option key={id} value={id}>{role}</option>)}
        </select>}
        {page.filter && <select className="form-select w-auto" name={page.filter} aria-label={label(page.filter)} defaultValue={page.filters[page.filter] ?? ''} onChange={(event) => event.currentTarget.form.requestSubmit()}>
            <option value="">{text.all}</option>
            {page.fields[page.filter].options.map((option) => <option value={option} key={option}>{enumLabel(option)}</option>)}
        </select>}
    </form>;
}

function Records() {
    const [active, setActive] = useState(() => {
        if (page.intent === 'create' && Object.keys(page.errors).length) return { mode: 'create' };
        if (page.intent?.startsWith('edit:') && Object.keys(page.errors).length) {
            const id = Number(page.intent.split(':')[1]);
            const row = [page.selected, ...page.rows].find((item) => item?.id === id);
            if (row) return { mode: 'edit', row };
        }
        return page.selected ? { mode: 'view', row: page.selected } : null;
    });
    const close = React.useCallback(() => {
        setActive(null);
        if (page.selected) window.history.replaceState({}, '', url(section) + window.location.search);
    }, []);
    const actions = (row) => <>
        <button type="button" className="btn btn-sm btn-icon btn-text-primary" title={text.view} aria-label={text.view} onClick={() => setActive({ mode: 'view', row })}><Icon name="show" /></button>
        {!page.readOnly && <>
            <button type="button" className="btn btn-sm btn-icon btn-text-secondary" title={text.edit} aria-label={text.edit} onClick={() => setActive({ mode: 'edit', row })}><Icon name="edit" /></button>
            {!(section === 'user' && Number(row.id) === Number(page.self)) && <button type="button" className="btn btn-sm btn-icon btn-text-danger" title={text.delete} aria-label={text.delete} onClick={() => setActive({ mode: 'delete', row })}><Icon name="trash" /></button>}
        </>}
    </>;
    let modal;
    if (active) {
        const { mode, row } = active;
        const formId = 'admin-record-form';
        const footer = <>
            <button type="button" className="btn btn-outline-secondary" data-bs-dismiss="modal">{mode === 'view' ? text.close : text.cancel}</button>
            {mode !== 'view' && <button className={'btn ' + (mode === 'delete' ? 'btn-danger' : 'btn-primary')} form={formId}>{mode === 'delete' ? text.delete : text.save}</button>}
            {mode === 'view' && !page.readOnly && <button className="btn btn-primary" type="button" onClick={() => setActive({ mode: 'edit', row })}>{text.edit}</button>}
        </>;
        modal = <Modal title={text[mode === 'create' ? 'add' : mode]} close={close} footer={footer}>
            {mode === 'view' && <Details row={row} />}
            {mode === 'delete' && <form id={formId} method="post" action={url(section, row.id)}><Csrf method="DELETE" />{text.confirm_delete}</form>}
            {['create', 'edit'].includes(mode) && <EditForm row={row} id={formId} mode={row ? 'edit:' + row.id : 'create'} />}
        </Modal>;
    }
    return <>
        <div className="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <Filters />
            {!page.readOnly && <button type="button" className="btn btn-primary ms-auto" onClick={() => setActive({ mode: 'create' })}><Icon name="plus" /> {text.add}</button>}
        </div>
        {section === 'post'
            ? <div className="row g-4">{page.rows.length ? page.rows.map((row) => <div key={row.id} className="col-md-6 col-xl-4">
                <article className="card h-100"><div className="card-body">
                    <span className="badge bg-label-primary mb-3">{enumLabel(row.type)}</span>
                    <h2 className="h5 text-break">{row.post_title || '—'}</h2>
                    <p className="text-break">{row.post_content?.length > 280 ? row.post_content.slice(0, 280) + '…' : row.post_content}</p>
                    {actions(row)}
                </div></article>
            </div>) : <p>{text.empty}</p>}</div>
            : <RecordTable rows={page.rows} columns={page.columns} actions={actions} />}
        <Pager pagination={page.pagination} />
        {modal}
    </>;
}

function Account() {
    return <div className="card"><div className="card-body"><EditForm row={page.selected} mode="account" /></div></div>;
}

const Component = { dashboard: Dashboard, notifications: Notifications, account: Account }[section] ?? Records;
createRoot(document.getElementById('admin-panel')).render(<Component />);
