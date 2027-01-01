import React, { useEffect, useState } from 'react';
import {
  ArrowRight,
  CheckCircle2,
  ExternalLink,
  Mail,
  RefreshCw,
  Save,
  Trash2,
  UserPlus,
} from 'lucide-react';
import { api, checkHealth } from '../lib/api';
import HealthBanner from '../components/HealthBanner';

export function DashboardHome({ onNavigate }) {
  const [stats, setStats] = useState({});
  const [health, setHealth] = useState(null);
  const [loading, setLoading] = useState(true);
  const [cacheMsg, setCacheMsg] = useState('');

  async function refresh() {
    setLoading(true);
    const [h, homeRes] = await Promise.all([
      checkHealth(),
      api.get('/home', { auth: false }),
    ]);
    setHealth(h);
    if (homeRes.ok) setStats(homeRes.data?.stats || {});
    setLoading(false);
  }

  useEffect(() => {
    refresh();
  }, []);

  async function invalidateCache() {
    const res = await api.post('/cache/invalidate', { prefixes: [] });
    setCacheMsg(res.ok ? 'API cache cleared. Mobile app will load fresh data.' : res.message);
    setTimeout(() => setCacheMsg(''), 3500);
  }

  const kpis = [
    { key: 'master', label: 'Registered Members', value: stats.members ?? 0, sub: 'Students, faculty & alumni' },
    { key: 'activities', label: 'Events & Activities', value: stats.activities ?? 0, sub: 'With reports & galleries' },
    { key: 'placements', label: 'Placements', value: stats.placements ?? 0, sub: 'Verified student offers' },
    { key: 'questionbank', label: 'BCA Question Papers', value: stats.bca_question_papers ?? 0, sub: 'Digital repository' },
    { key: 'awards', label: 'Awards & Honors', value: stats.awards ?? 0, sub: 'Department recognitions' },
  ];

  const shortcuts = [
    { key: 'master', label: 'Members Directory', desc: 'Edit faculty & student profiles, photos, and app logins' },
    { key: 'files', label: 'File Manager', desc: 'Bulk upload folders, re-upload images, and organize assets' },
    { key: 'activities', label: 'Activities & Reports', desc: 'Manage event banners, invitations, and PDF reports' },
    { key: 'questionbank', label: 'Question Bank', desc: 'Publish BCA examination papers for mobile access' },
    { key: 'brand-logos', label: 'Brand Logos', desc: 'Maintain v1, v2, and active v3 main emblem' },
    { key: 'settings', label: 'System Settings', desc: 'Update department contact details and app text' },
  ];

  return (
    <div className="animate-fade-up space-y-6">
      <div className="flex flex-wrap items-end justify-between gap-4 border-b border-[var(--asca-border)] pb-5">
        <div>
          <h1 className="text-xl font-semibold text-[var(--asca-ink)]">Overview</h1>
          <p className="mt-0.5 text-sm text-[var(--asca-muted)]">
            Live department metrics and system status for ASCA.
          </p>
        </div>
        <div className="flex flex-wrap items-center gap-2">
          <button
            type="button"
            onClick={invalidateCache}
            className="inline-flex items-center gap-1.5 rounded-md border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3 py-1.5 text-xs font-medium text-[var(--asca-ink)] transition hover:bg-[var(--asca-bg)]"
          >
            <RefreshCw className="h-3.5 w-3.5" />
            Sync app cache
          </button>
          <a
            href="/"
            target="_blank"
            rel="noreferrer"
            className="asca-btn-gradient inline-flex items-center gap-1.5 rounded-md px-3.5 py-1.5 text-xs font-medium"
          >
            Open public site
            <ExternalLink className="h-3 w-3" />
          </a>
        </div>
      </div>

      {cacheMsg && (
        <div className="flex items-center gap-2 rounded-md border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-2.5 text-xs font-medium text-emerald-700 dark:text-emerald-400">
          <CheckCircle2 className="h-4 w-4" />
          {cacheMsg}
        </div>
      )}

      <HealthBanner health={health} onRefresh={refresh} loading={loading} />

      {/* Clean Architectural KPI Strip */}
      <div className="grid grid-cols-2 divide-y divide-[var(--asca-border)] overflow-hidden rounded-lg border border-[var(--asca-border)] bg-[var(--asca-surface)] sm:grid-cols-3 lg:grid-cols-5 lg:divide-x lg:divide-y-0">
        {kpis.map((k) => (
          <button
            key={k.key}
            type="button"
            onClick={() => onNavigate(k.key)}
            className="p-5 text-left transition hover:bg-[var(--asca-bg)]"
          >
            <p className="text-xs font-medium text-[var(--asca-muted)]">{k.label}</p>
            <p className="tabular-nums mt-2 text-2xl font-semibold tracking-tight text-[var(--asca-ink)]">
              {k.value}
            </p>
            <p className="mt-1 text-[11px] text-[var(--asca-muted)]">{k.sub}</p>
          </button>
        ))}
      </div>

      {/* Shortcuts Table-like Grid */}
      <div className="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
        {shortcuts.map((s) => (
          <button
            key={s.key}
            type="button"
            onClick={() => onNavigate(s.key)}
            className="group asca-card flex items-start justify-between gap-3 rounded-lg p-4 text-left transition hover:border-[var(--asca-primary)]"
          >
            <div>
              <p className="text-sm font-semibold text-[var(--asca-ink)] group-hover:text-[var(--asca-primary)]">
                {s.label}
              </p>
              <p className="mt-1 text-xs leading-relaxed text-[var(--asca-muted)]">{s.desc}</p>
            </div>
            <ArrowRight className="mt-0.5 h-4 w-4 shrink-0 text-[var(--asca-muted)] transition group-hover:translate-x-0.5 group-hover:text-[var(--asca-primary)]" />
          </button>
        ))}
      </div>
    </div>
  );
}

export function ContactInbox() {
  const [items, setItems] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  async function load() {
    setLoading(true);
    setError('');
    const res = await api.get('/contact');
    setLoading(false);
    if (res.ok) setItems(res.data?.submissions || []);
    else setError(res.message);
  }

  useEffect(() => { load(); }, []);

  async function setStatus(id, status) {
    await api.patch(`/contact/${id}/status`, { status });
    load();
  }

  async function remove(id) {
    if (!window.confirm('Delete this message?')) return;
    await api.del(`/contact/${id}`);
    load();
  }

  return (
    <div className="animate-fade-up space-y-5">
      <div className="flex items-end justify-between border-b border-[var(--asca-border)] pb-4">
        <div>
          <h1 className="text-xl font-semibold">Inbox</h1>
          <p className="mt-0.5 text-sm text-[var(--asca-muted)]">Inquiries submitted via portal and mobile app.</p>
        </div>
        <button type="button" onClick={load} className="inline-flex items-center gap-1.5 rounded-md border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3 py-1.5 text-xs font-medium">
          <RefreshCw className={`h-3.5 w-3.5 ${loading ? 'animate-spin' : ''}`} /> Refresh
        </button>
      </div>
      {error && <div className="rounded-md border border-rose-500/30 bg-rose-500/10 p-3 text-xs text-rose-600">{error}</div>}
      <div className="divide-y divide-[var(--asca-border)] overflow-hidden rounded-lg border border-[var(--asca-border)] bg-[var(--asca-surface)]">
        {items.length === 0 && !loading && (
          <div className="p-12 text-center text-sm text-[var(--asca-muted)]">No messages yet.</div>
        )}
        {items.map((m) => (
          <div key={m.id} className="p-5">
            <div className="flex flex-wrap items-start justify-between gap-3">
              <div>
                <div className="flex items-center gap-2">
                  <Mail className="h-4 w-4 text-[var(--asca-muted)]" />
                  <h3 className="text-sm font-semibold">{m.subject || 'Inquiry'}</h3>
                  <span className="rounded border border-[var(--asca-border)] bg-[var(--asca-bg)] px-2 py-0.5 text-[11px] font-medium capitalize text-[var(--asca-muted)]">
                    {m.status || 'new'}
                  </span>
                </div>
                <p className="mt-1 text-xs text-[var(--asca-muted)]">{m.name} · {m.email} {m.mobile ? `· ${m.mobile}` : ''}</p>
              </div>
              <div className="flex items-center gap-1">
                {['new', 'read', 'replied'].map((st) => (
                  <button
                    key={st}
                    type="button"
                    onClick={() => setStatus(m.id, st)}
                    className={`rounded px-2.5 py-1 text-[11px] font-medium capitalize transition ${
                      m.status === st
                        ? 'bg-[var(--asca-primary)] text-white'
                        : 'border border-[var(--asca-border)] text-[var(--asca-muted)] hover:text-[var(--asca-ink)]'
                    }`}
                  >
                    {st}
                  </button>
                ))}
                <button type="button" onClick={() => remove(m.id)} className="ml-1 rounded border border-[var(--asca-border)] p-1.5 text-rose-500 hover:bg-rose-500/10">
                  <Trash2 className="h-3.5 w-3.5" />
                </button>
              </div>
            </div>
            <p className="mt-3 text-sm leading-relaxed text-[var(--asca-ink)]">{m.message}</p>
          </div>
        ))}
      </div>
    </div>
  );
}

export function SettingsPage() {
  const [settings, setSettings] = useState({});
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [msg, setMsg] = useState('');

  useEffect(() => {
    api.get('/settings').then((res) => {
      if (res.ok) setSettings(res.data?.settings || {});
      setLoading(false);
    });
  }, []);

  async function save(e) {
    e.preventDefault();
    setSaving(true);
    const res = await api.put('/settings', { settings });
    setSaving(false);
    setMsg(res.ok ? 'Settings saved and synced.' : res.message);
    setTimeout(() => setMsg(''), 3500);
  }

  return (
    <form onSubmit={save} className="animate-fade-up space-y-5">
      <div className="flex flex-wrap items-end justify-between gap-3 border-b border-[var(--asca-border)] pb-4">
        <div>
          <h1 className="text-xl font-semibold">Settings</h1>
          <p className="mt-0.5 text-sm text-[var(--asca-muted)]">Department metadata, branding, and legal content.</p>
        </div>
        <button type="submit" disabled={saving} className="asca-btn-gradient inline-flex items-center gap-1.5 rounded-md px-4 py-2 text-xs font-medium">
          <Save className="h-3.5 w-3.5" />
          {saving ? 'Saving…' : 'Save changes'}
        </button>
      </div>
      {msg && <div className="rounded-md border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-2.5 text-xs font-medium text-emerald-700 dark:text-emerald-400">{msg}</div>}
      <div className="asca-card grid gap-4 rounded-lg p-6 md:grid-cols-2">
        {loading ? (
          <p className="text-sm text-[var(--asca-muted)]">Loading settings…</p>
        ) : Object.keys(settings).length === 0 ? (
          <p className="text-sm text-[var(--asca-muted)]">No settings found.</p>
        ) : (
          Object.entries(settings).map(([k, v]) => (
            <div key={k}>
              <label className="mb-1 block text-xs font-medium text-[var(--asca-muted)]">
                {k.replace(/_/g, ' ')}
              </label>
              <input
                value={v ?? ''}
                onChange={(e) => setSettings((prev) => ({ ...prev, [k]: e.target.value }))}
                className="w-full rounded-md border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3 py-2 text-sm focus:border-[var(--asca-primary)] focus:bg-[var(--asca-surface)] focus:outline-none"
              />
            </div>
          ))
        )}
      </div>
    </form>
  );
}

export function UsersPage() {
  const [users, setUsers] = useState([]);
  const [form, setForm] = useState({ username: '', email: '', password: '', role: 'staff' });
  const [msg, setMsg] = useState('');

  async function load() {
    const res = await api.get('/users');
    if (res.ok) setUsers(res.data?.users || []);
    else setMsg(res.message);
  }

  useEffect(() => { load(); }, []);

  async function create(e) {
    e.preventDefault();
    const res = await api.post('/users', form);
    setMsg(res.ok ? 'Administrator created.' : res.message);
    if (res.ok) {
      setForm({ username: '', email: '', password: '', role: 'staff' });
      load();
    }
  }

  async function remove(id) {
    if (!window.confirm('Delete this administrator?')) return;
    await api.del(`/users/${id}`);
    load();
  }

  return (
    <div className="animate-fade-up space-y-5">
      <div className="border-b border-[var(--asca-border)] pb-4">
        <h1 className="text-xl font-semibold">Administrators</h1>
        <p className="mt-0.5 text-sm text-[var(--asca-muted)]">Manage console access accounts and roles.</p>
      </div>
      {msg && <div className="rounded-md border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3.5 py-2 text-xs font-medium">{msg}</div>}
      <form onSubmit={create} className="asca-card grid gap-3 rounded-lg p-4 sm:grid-cols-5">
        <input required placeholder="Username" value={form.username} onChange={(e) => setForm({ ...form, username: e.target.value })} className="rounded-md border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3 py-2 text-sm" />
        <input type="email" placeholder="Email" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} className="rounded-md border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3 py-2 text-sm" />
        <input required type="password" minLength={6} placeholder="Password (6+ chars)" value={form.password} onChange={(e) => setForm({ ...form, password: e.target.value })} className="rounded-md border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3 py-2 text-sm" />
        <select value={form.role} onChange={(e) => setForm({ ...form, role: e.target.value })} className="rounded-md border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3 py-2 text-sm">
          <option value="staff">Staff</option>
          <option value="admin">Admin</option>
        </select>
        <button type="submit" className="asca-btn-gradient inline-flex items-center justify-center gap-1.5 rounded-md px-4 py-2 text-xs font-medium">
          <UserPlus className="h-3.5 w-3.5" /> Add account
        </button>
      </form>
      <div className="asca-card overflow-hidden rounded-lg">
        <table className="w-full text-left text-sm">
          <thead>
            <tr className="border-b border-[var(--asca-border)] bg-[var(--asca-bg)] text-xs font-medium text-[var(--asca-muted)]">
              <th className="px-4 py-2.5">Username</th>
              <th className="px-4 py-2.5">Email</th>
              <th className="px-4 py-2.5">Role</th>
              <th className="px-4 py-2.5 text-right">Action</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-[var(--asca-border)]">
            {users.map((u) => (
              <tr key={u.user_id} className="hover:bg-[var(--asca-bg)]/60">
                <td className="px-4 py-2.5 font-medium">{u.username}</td>
                <td className="px-4 py-2.5 text-[var(--asca-muted)]">{u.email || '—'}</td>
                <td className="px-4 py-2.5"><span className="rounded border border-[var(--asca-border)] bg-[var(--asca-bg)] px-2 py-0.5 text-xs font-medium capitalize">{u.role}</span></td>
                <td className="px-4 py-2.5 text-right">
                  <button type="button" onClick={() => remove(u.user_id)} className="rounded p-1.5 text-rose-500 hover:bg-rose-500/10">
                    <Trash2 className="h-4 w-4" />
                  </button>
                </td>
              </tr>
            ))}
            {users.length === 0 && (
              <tr><td colSpan={4} className="px-4 py-8 text-center text-xs text-[var(--asca-muted)]">No accounts loaded.</td></tr>
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
}
