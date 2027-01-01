import React, { useEffect, useMemo, useState } from 'react';
import {
  AlertCircle,
  CheckCircle2,
  KeyRound,
  Pencil,
  Plus,
  RefreshCw,
  Search,
  Trash2,
  X,
} from 'lucide-react';
import { api } from '../lib/api';
import MediaPickerField from './MediaPickerField';
import FileManager from '../pages/FileManager';

function isMediaField(field) {
  return /(_url|file_link|logo_url|img_url|banner_url|invitation_url|thumbnail_url|pdf_url)$/i.test(
    field.name
  );
}

function buildInitialValues(fields, row = null) {
  const out = {};
  for (const f of fields) {
    if (row && row[f.name] !== undefined && row[f.name] !== null) {
      if (f.type === 'stringArray') {
        out[f.name] = Array.isArray(row[f.name]) ? row[f.name].join('\n') : String(row[f.name]);
      } else if (f.type === 'date' && String(row[f.name]).length > 10 && row[`${f.name}_raw`]) {
        out[f.name] = row[`${f.name}_raw`];
      } else if (f.type === 'checkbox') {
        out[f.name] = Boolean(row[f.name]) ? 1 : 0;
      } else {
        out[f.name] = row[f.name];
      }
    } else {
      out[f.name] = f.defaultValue ?? (f.type === 'checkbox' ? 0 : '');
    }
  }
  return out;
}

export default function CrudManager({ moduleConfig }) {
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [toast, setToast] = useState(null);
  const [search, setSearch] = useState('');

  const [drawerOpen, setDrawerOpen] = useState(false);
  const [editingRow, setEditingRow] = useState(null);
  const [formValues, setFormValues] = useState({});
  const [formError, setFormError] = useState('');
  const [saving, setSaving] = useState(false);

  const [pwTarget, setPwTarget] = useState(null);
  const [pwValue, setPwValue] = useState('');
  const [pwEnabled, setPwEnabled] = useState(true);
  const [browser, setBrowser] = useState(null); // { folder, onPick }
  const [cacheBust, setCacheBust] = useState(() => Date.now());

  const showToast = (text, kind = 'success') => {
    setToast({ text, kind });
    setTimeout(() => setToast(null), 3500);
  };

  async function loadData() {
    setLoading(true);
    setError('');
    const res = await api.get(moduleConfig.getPath);
    setLoading(false);
    if (res.ok) {
      const list = Array.isArray(res.data)
        ? res.data
        : res.data?.[moduleConfig.listKey] || [];
      setRows(list);
    } else {
      setRows([]);
      setError(res.message || 'Unable to load records from database.');
    }
  }

  useEffect(() => {
    setSearch('');
    setDrawerOpen(false);
    loadData();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [moduleConfig.key]);

  const filtered = useMemo(() => {
    const q = search.trim().toLowerCase();
    if (!q) return rows;
    return rows.filter((r) => JSON.stringify(r).toLowerCase().includes(q));
  }, [rows, search]);

  function openCreate() {
    setEditingRow(null);
    setFormValues(buildInitialValues(moduleConfig.fields));
    setFormError('');
    setDrawerOpen(true);
  }

  function openEdit(row) {
    setEditingRow(row);
    setFormValues(buildInitialValues(moduleConfig.fields, row));
    setFormError('');
    setDrawerOpen(true);
  }

  async function handleSave(e) {
    e.preventDefault();
    setSaving(true);
    setFormError('');

    const payload = {};
    for (const f of moduleConfig.fields) {
      const v = formValues[f.name];
      if (f.type === 'stringArray') {
        const trimmed = String(v || '').trim();
        if (!trimmed) payload[f.name] = [];
        else if (trimmed.startsWith('[')) {
          try {
            payload[f.name] = JSON.parse(trimmed);
          } catch {
            payload[f.name] = trimmed.split('\n').map((s) => s.trim()).filter(Boolean);
          }
        } else {
          payload[f.name] = trimmed.split('\n').map((s) => s.trim()).filter(Boolean);
        }
      } else if (f.type === 'number') {
        payload[f.name] = v === '' ? 0 : Number(v);
      } else if (f.type === 'checkbox') {
        payload[f.name] = v ? 1 : 0;
      } else {
        payload[f.name] = v;
      }
    }

    const res = editingRow
      ? await api.put(`${moduleConfig.endpoint}/${encodeURIComponent(editingRow[moduleConfig.pk])}`, payload)
      : await api.post(moduleConfig.endpoint, payload);

    setSaving(false);
    if (res.ok) {
      setDrawerOpen(false);
      setCacheBust(Date.now());
      showToast(editingRow ? 'Updated & synced to mobile app!' : 'Created & synced to mobile app!');
      loadData();
    } else {
      setFormError(res.message || 'Save failed. Please check required fields.');
    }
  }

  async function handleDelete(row) {
    const id = row[moduleConfig.pk];
    if (!window.confirm(`Delete this record (${id})?`)) return;
    const res = await api.del(`${moduleConfig.endpoint}/${encodeURIComponent(id)}`);
    if (res.ok) {
      showToast('Deleted successfully.');
      loadData();
    } else {
      showToast(res.message || 'Delete failed.', 'error');
    }
  }

  async function handleSetPassword(e) {
    e.preventDefault();
    if (!pwTarget) return;
    const res = await api.post('/app-auth/set-password', {
      asso_id: pwTarget.asso_id,
      password: pwValue,
      is_login_enabled: pwEnabled,
    });
    if (res.ok) {
      setPwTarget(null);
      setPwValue('');
      showToast(`Login updated for ${pwTarget.asso_id}.`);
    } else {
      showToast(res.message || 'Failed to update login.', 'error');
    }
  }

  return (
    <div className="animate-fade-up space-y-5">
      {/* Header */}
      <div className="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h1 className="font-display text-2xl font-bold text-[var(--asca-ink)]">{moduleConfig.title}</h1>
          <p className="text-sm text-[var(--asca-muted)]">{moduleConfig.subtitle}</p>
        </div>
        <div className="flex items-center gap-2.5">
          <button
            type="button"
            onClick={loadData}
            className="inline-flex items-center gap-1.5 rounded-md border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3 py-1.5 text-xs font-medium text-[var(--asca-ink)] transition hover:bg-[var(--asca-bg)]"
          >
            <RefreshCw className={`h-4 w-4 ${loading ? 'animate-spin' : ''}`} />
            Refresh
          </button>
          <button
            type="button"
            onClick={openCreate}
            className="asca-btn-gradient inline-flex items-center gap-1.5 rounded-md px-3.5 py-1.5 text-xs font-medium transition"
          >
            <Plus className="h-4 w-4" />
            Add New
          </button>
        </div>
      </div>

      {toast && (
        <div
          className={`flex items-center gap-2 rounded-xl border px-4 py-3 text-sm font-medium ${
            toast.kind === 'error'
              ? 'border-rose-500/30 bg-rose-500/10 text-rose-500'
              : 'border-emerald-500/30 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400'
          }`}
        >
          {toast.kind === 'error' ? <AlertCircle className="h-4 w-4" /> : <CheckCircle2 className="h-4 w-4" />}
          {toast.text}
        </div>
      )}

      {/* Search & Count */}
      <div className="asca-card overflow-hidden rounded-lg">
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-[var(--asca-border)] px-4 py-3.5">
          <div className="relative w-full max-w-sm">
            <Search className="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[var(--asca-muted)]" />
            <input
              type="search"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              placeholder={`Search ${moduleConfig.title.toLowerCase()}...`}
              className="w-full rounded-md border border-[var(--asca-border)] bg-[var(--asca-bg)] py-1.5 pl-9 pr-3 text-sm text-[var(--asca-ink)] placeholder:text-[var(--asca-muted)] focus:border-[var(--asca-primary)] focus:bg-[var(--asca-surface)] focus:outline-none"
            />
          </div>
          <span className="rounded-full bg-[var(--asca-surface-2)] px-3 py-1 text-xs font-semibold text-[var(--asca-primary)]">
            {filtered.length} record{filtered.length === 1 ? '' : 's'}
          </span>
        </div>

        {/* Table */}
        <div className="overflow-x-auto">
          {loading ? (
            <div className="flex items-center justify-center py-16 text-sm text-[var(--asca-muted)]">
              <RefreshCw className="mr-2 h-4 w-4 animate-spin text-[var(--asca-primary)]" />
              Loading from Catalyst API...
            </div>
          ) : error ? (
            <div className="flex flex-col items-center justify-center gap-3 px-6 py-14 text-center">
              <AlertCircle className="h-9 w-9 text-rose-500" />
              <p className="text-sm font-semibold text-[var(--asca-ink)]">{error}</p>
              <button
                type="button"
                onClick={loadData}
                className="rounded-xl bg-[var(--asca-primary)] px-4 py-2 text-xs font-semibold text-white"
              >
                Try Again
              </button>
            </div>
          ) : filtered.length === 0 ? (
            <div className="py-16 text-center text-sm text-[var(--asca-muted)]">
              No records found. Click <strong>Add New</strong> to create one.
            </div>
          ) : (
            <table className="w-full border-collapse text-left text-sm">
              <thead>
                <tr className="border-b border-[var(--asca-border)] bg-[var(--asca-bg)]/60 text-xs font-semibold uppercase tracking-wide text-[var(--asca-muted)]">
                  {moduleConfig.columns.map((c) => (
                    <th key={c.key} className="whitespace-nowrap px-4 py-3">
                      {c.label}
                    </th>
                  ))}
                  <th className="whitespace-nowrap px-4 py-3 text-right">Actions</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-[var(--asca-border)]">
                {filtered.map((row, idx) => (
                  <tr
                    key={row[moduleConfig.pk] ?? idx}
                    className="transition hover:bg-[var(--asca-surface-2)]/40"
                  >
                    {moduleConfig.columns.map((c) => {
                      const val = row[c.key];
                      if (c.type === 'image') {
                        const rawSrc = val ? String(val).trim() : '';
                        const fullSrc = rawSrc
                          ? /^https?:\/\//i.test(rawSrc)
                            ? `${rawSrc}${rawSrc.includes('?') ? '&' : '?'}v=${cacheBust}`
                            : `/${rawSrc.replace(/^\/+/, '')}?v=${cacheBust}`
                          : '';
                        return (
                          <td key={c.key} className="px-4 py-2.5">
                            {fullSrc ? (
                              <div className="flex h-12 w-12 items-center justify-center overflow-hidden rounded-xl border border-[var(--asca-border)] bg-white p-0.5">
                                <img
                                  key={fullSrc}
                                  src={fullSrc}
                                  alt=""
                                  className="h-full w-full object-contain"
                                  loading="lazy"
                                  onError={(e) => {
                                    e.currentTarget.style.visibility = 'hidden';
                                  }}
                                />
                              </div>
                            ) : (
                              <div className="flex h-12 w-12 items-center justify-center rounded-xl bg-[var(--asca-bg)] text-[10px] text-[var(--asca-muted)]">
                                None
                              </div>
                            )}
                          </td>
                        );
                      }
                      if (c.type === 'bool') {
                        const on = Boolean(val);
                        return (
                          <td key={c.key} className="px-4 py-2.5">
                            <span
                              className={`inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold ${
                                on
                                  ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400'
                                  : 'bg-slate-500/15 text-[var(--asca-muted)]'
                              }`}
                            >
                              {on ? 'Yes' : 'No'}
                            </span>
                          </td>
                        );
                      }
                      if (c.badge) {
                        return (
                          <td key={c.key} className="whitespace-nowrap px-4 py-2.5">
                            <span className="inline-flex rounded-lg bg-[var(--asca-surface-2)] px-2.5 py-1 text-xs font-semibold text-[var(--asca-primary)]">
                              {val || '—'}
                            </span>
                          </td>
                        );
                      }
                      return (
                        <td key={c.key} className="max-w-xs truncate px-4 py-2.5 text-[var(--asca-ink)]">
                          {val ?? '—'}
                        </td>
                      );
                    })}
                    <td className="whitespace-nowrap px-4 py-2.5 text-right">
                      <div className="inline-flex items-center gap-1.5">
                        {moduleConfig.allowPasswordReset && (
                          <button
                            type="button"
                            onClick={() => {
                              setPwTarget(row);
                              setPwValue('');
                              setPwEnabled(true);
                            }}
                            title="Set app login password"
                            className="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[var(--asca-border)] text-amber-500 transition hover:bg-amber-500/10"
                          >
                            <KeyRound className="h-3.5 w-3.5" />
                          </button>
                        )}
                        {!moduleConfig.readOnlyEdit && (
                          <button
                            type="button"
                            onClick={() => openEdit(row)}
                            title="Edit"
                            className="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[var(--asca-border)] text-[var(--asca-primary)] transition hover:bg-[var(--asca-surface-2)]"
                          >
                            <Pencil className="h-3.5 w-3.5" />
                          </button>
                        )}
                        {!moduleConfig.readOnlyDelete && (
                          <button
                            type="button"
                            onClick={() => handleDelete(row)}
                            title="Delete"
                            className="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[var(--asca-border)] text-rose-500 transition hover:bg-rose-500/10"
                          >
                            <Trash2 className="h-3.5 w-3.5" />
                          </button>
                        )}
                      </div>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          )}
        </div>
      </div>

      {/* Add / Edit Slide-Over Drawer */}
      {drawerOpen && (
        <div className="fixed inset-0 z-50 flex justify-end bg-slate-950/60 backdrop-blur-sm">
          <div className="flex h-full w-full max-w-xl flex-col border-l border-[var(--asca-border)] bg-[var(--asca-surface)] shadow-2xl">
            <div className="flex items-center justify-between border-b border-[var(--asca-border)] px-6 py-4">
              <h2 className="font-display text-lg font-bold text-[var(--asca-ink)]">
                {editingRow ? `Edit ${moduleConfig.title}` : `Add ${moduleConfig.title}`}
              </h2>
              <button
                type="button"
                onClick={() => setDrawerOpen(false)}
                className="inline-flex h-9 w-9 items-center justify-center rounded-xl text-[var(--asca-muted)] hover:bg-[var(--asca-bg)]"
              >
                <X className="h-5 w-5" />
              </button>
            </div>
            <form onSubmit={handleSave} className="flex-1 space-y-4 overflow-y-auto p-6">
              {formError && (
                <div className="flex items-start gap-2 rounded-xl border border-rose-500/30 bg-rose-500/10 px-3.5 py-2.5 text-sm text-rose-500">
                  <AlertCircle className="mt-0.5 h-4 w-4 shrink-0" />
                  <span>{formError}</span>
                </div>
              )}
              <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                {moduleConfig.fields.map((f) => (
                  <div key={f.name} className={f.full ? 'sm:col-span-2' : ''}>
                    {f.type === 'checkbox' ? (
                      <label className="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3.5 py-3 text-sm font-medium text-[var(--asca-ink)]">
                        <input
                          type="checkbox"
                          checked={Boolean(formValues[f.name])}
                          onChange={(e) =>
                            setFormValues((prev) => ({ ...prev, [f.name]: e.target.checked ? 1 : 0 }))
                          }
                          className="h-4 w-4 rounded accent-indigo-600"
                        />
                        {f.label}
                      </label>
                    ) : isMediaField(f) ? (
                      <MediaPickerField
                        label={f.label}
                        required={f.required}
                        folder={moduleConfig.key}
                        value={formValues[f.name] ?? ''}
                        onChange={(val) =>
                          setFormValues((prev) => ({ ...prev, [f.name]: val }))
                        }
                        onBrowse={(folder, onPick) => setBrowser({ folder, onPick })}
                      />
                    ) : (
                      <>
                        <label className="mb-1.5 block text-xs font-semibold text-[var(--asca-muted)]">
                          {f.label} {f.required && <span className="text-rose-500">*</span>}
                        </label>
                        {f.type === 'textarea' || f.type === 'stringArray' ? (
                          <textarea
                            rows={f.type === 'stringArray' ? 3 : 4}
                            required={f.required}
                            placeholder={f.placeholder || ''}
                            value={formValues[f.name] ?? ''}
                            onChange={(e) =>
                              setFormValues((prev) => ({ ...prev, [f.name]: e.target.value }))
                            }
                            className="w-full rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3.5 py-2.5 text-sm text-[var(--asca-ink)] focus:border-[var(--asca-primary)] focus:outline-none"
                          />
                        ) : f.type === 'select' ? (
                          <select
                            required={f.required}
                            value={formValues[f.name] ?? ''}
                            onChange={(e) =>
                              setFormValues((prev) => ({ ...prev, [f.name]: e.target.value }))
                            }
                            className="w-full rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3.5 py-2.5 text-sm text-[var(--asca-ink)] focus:border-[var(--asca-primary)] focus:outline-none"
                          >
                            {f.options.map((opt) => (
                              <option key={opt} value={opt}>
                                {opt}
                              </option>
                            ))}
                          </select>
                        ) : (
                          <input
                            type={f.type || 'text'}
                            required={f.required}
                            placeholder={f.placeholder || ''}
                            value={formValues[f.name] ?? ''}
                            onChange={(e) =>
                              setFormValues((prev) => ({ ...prev, [f.name]: e.target.value }))
                            }
                            className="w-full rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3.5 py-2.5 text-sm text-[var(--asca-ink)] focus:border-[var(--asca-primary)] focus:outline-none"
                          />
                        )}
                      </>
                    )}
                  </div>
                ))}
              </div>
              <div className="flex justify-end gap-2.5 border-t border-[var(--asca-border)] pt-5">
                <button
                  type="button"
                  onClick={() => setDrawerOpen(false)}
                  className="rounded-xl border border-[var(--asca-border)] px-4 py-2.5 text-sm font-semibold text-[var(--asca-ink)]"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={saving}
                  className="asca-btn-gradient rounded-xl px-5 py-2.5 text-sm font-semibold shadow-md disabled:opacity-60"
                >
                  {saving ? 'Saving...' : editingRow ? 'Update & Sync' : 'Create & Sync'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Set Member Login Password Modal */}
      {pwTarget && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
          <form
            onSubmit={handleSetPassword}
            className="asca-card w-full max-w-md space-y-4 rounded-2xl p-6"
          >
            <div className="flex items-center justify-between">
              <h3 className="font-display text-lg font-bold text-[var(--asca-ink)]">
                App Login — {pwTarget.name}
              </h3>
              <button
                type="button"
                onClick={() => setPwTarget(null)}
                className="text-[var(--asca-muted)] hover:text-[var(--asca-ink)]"
              >
                <X className="h-5 w-5" />
              </button>
            </div>
            <p className="text-xs text-[var(--asca-muted)]">ID: {pwTarget.asso_id}</p>
            <label className="flex items-center gap-2 text-sm text-[var(--asca-ink)]">
              <input
                type="checkbox"
                checked={pwEnabled}
                onChange={(e) => setPwEnabled(e.target.checked)}
                className="h-4 w-4 accent-indigo-600"
              />
              Enable mobile app login for this member
            </label>
            <input
              type="password"
              value={pwValue}
              onChange={(e) => setPwValue(e.target.value)}
              placeholder="New password (min 6 characters)"
              minLength={pwEnabled ? 6 : 0}
              required={pwEnabled}
              className="w-full rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3.5 py-2.5 text-sm text-[var(--asca-ink)] focus:border-[var(--asca-primary)] focus:outline-none"
            />
            <div className="flex justify-end gap-2 pt-2">
              <button
                type="button"
                onClick={() => setPwTarget(null)}
                className="rounded-xl border border-[var(--asca-border)] px-4 py-2 text-sm font-medium"
              >
                Cancel
              </button>
              <button
                type="submit"
                className="asca-btn-gradient rounded-xl px-4 py-2 text-sm font-semibold"
              >
                Save Login
              </button>
            </div>
          </form>
        </div>
      )}
      {/* Media Manager Browser Modal */}
      {browser && (
        <div className="fixed inset-0 z-[60] flex items-center justify-center bg-slate-950/75 p-4 backdrop-blur-sm">
          <div className="max-h-[90vh] w-full max-w-5xl overflow-y-auto rounded-3xl border border-[var(--asca-border)] bg-[var(--asca-surface)] p-5 shadow-2xl">
            <FileManager
              initialPath={browser.folder}
              pickerMode
              onSelectFile={(relPath) => {
                browser.onPick(relPath);
                setBrowser(null);
              }}
              onClose={() => setBrowser(null)}
            />
          </div>
        </div>
      )}
    </div>
  );
}
