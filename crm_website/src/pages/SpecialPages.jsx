import React, { useEffect, useState } from 'react';
import {
  Award,
  BookOpen,
  Briefcase,
  Calendar,
  CheckCircle2,
  ExternalLink,
  Mail,
  Plus,
  RefreshCw,
  Save,
  Trash2,
  UserPlus,
  Users,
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
    setCacheMsg(res.ok ? 'Mobile app cache cleared — fresh data synced!' : res.message);
    setTimeout(() => setCacheMsg(''), 3500);
  }

  const kpis = [
    { key: 'master', label: 'Members', value: stats.members ?? 0, icon: Users, color: 'from-indigo-500 to-violet-500' },
    { key: 'activities', label: 'Activities', value: stats.activities ?? 0, icon: Calendar, color: 'from-emerald-500 to-teal-500' },
    { key: 'placements', label: 'Placements', value: stats.placements ?? 0, icon: Briefcase, color: 'from-cyan-500 to-sky-500' },
    { key: 'questionbank', label: 'BCA Question Bank', value: stats.bca_question_papers ?? 0, icon: BookOpen, color: 'from-violet-500 to-fuchsia-500' },
    { key: 'awards', label: 'Awards & Honors', value: stats.awards ?? 0, icon: Award, color: 'from-amber-500 to-orange-500' },
  ];

  return (
    <div className="animate-fade-up space-y-6">
      <div className="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h1 className="font-display text-2xl font-bold text-[var(--asca-ink)]">Dashboard Overview</h1>
          <p className="text-sm text-[var(--asca-muted)]">Real-time control center for ASCA Portal &amp; Flutter Mobile App</p>
        </div>
        <div className="flex flex-wrap gap-2">
          <button
            type="button"
            onClick={invalidateCache}
            className="inline-flex items-center gap-1.5 rounded-xl border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3.5 py-2.5 text-xs font-semibold transition hover:border-[var(--asca-primary)]"
          >
            <RefreshCw className="h-3.5 w-3.5" />
            Sync Mobile App Cache
          </button>
          <a
            href="/"
            target="_blank"
            rel="noreferrer"
            className="inline-flex items-center gap-1.5 rounded-xl border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3.5 py-2.5 text-xs font-semibold transition hover:border-[var(--asca-primary)]"
          >
            View Live Portal <ExternalLink className="h-3.5 w-3.5" />
          </a>
        </div>
      </div>

      {cacheMsg && (
        <div className="flex items-center gap-2 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-2.5 text-xs font-semibold text-emerald-500">
          <CheckCircle2 className="h-4 w-4" />
          {cacheMsg}
        </div>
      )}

      <HealthBanner health={health} onRefresh={refresh} loading={loading} />

      <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
        {kpis.map((k) => {
          const Icon = k.icon;
          return (
            <button
              key={k.key}
              type="button"
              onClick={() => onNavigate(k.key)}
              className="asca-card group flex flex-col items-start rounded-2xl p-5 text-left transition hover:-translate-y-0.5 hover:border-[var(--asca-primary)]"
            >
              <div className={`mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br text-white shadow-md ${k.color}`}>
                <Icon className="h-5 w-5" />
              </div>
              <p className="font-display text-3xl font-bold text-[var(--asca-ink)]">{k.value}</p>
              <p className="mt-0.5 text-xs font-semibold text-[var(--asca-muted)]">{k.label}</p>
            </button>
          );
        })}
      </div>

      <div className="grid gap-4 lg:grid-cols-2">
        <div className="asca-card rounded-2xl p-5">
          <h2 className="font-display mb-3 text-base font-bold">Quick Manage</h2>
          <div className="flex flex-wrap gap-2">
            {['activities', 'announcements', 'questionbank', 'gallery', 'master', 'brand-logos', 'contact', 'settings'].map((k) => (
              <button
                key={k}
                type="button"
                onClick={() => onNavigate(k)}
                className="rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3.5 py-2 text-xs font-semibold capitalize text-[var(--asca-ink)] transition hover:border-[var(--asca-primary)] hover:text-[var(--asca-primary)]"
              >
                {k.replace('-', ' ')}
              </button>
            ))}
          </div>
        </div>
        <div className="asca-card rounded-2xl p-5">
          <h2 className="font-display mb-2 text-base font-bold">Connected Endpoints</h2>
          <div className="space-y-1.5 text-xs text-[var(--asca-muted)]">
            <p><strong className="text-[var(--asca-ink)]">API Base:</strong> <code className="break-all">{api.baseUrl}</code></p>
            <p><strong className="text-[var(--asca-ink)]">Health Check:</strong> <code className="break-all">{api.healthUrl}</code></p>
            <p><strong className="text-[var(--asca-ink)]">Question Bank DB:</strong> <code>u671259361_question_bank</code> (Mobile: BCA Only)</p>
          </div>
        </div>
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
      <div className="flex items-center justify-between">
        <div>
          <h1 className="font-display text-2xl font-bold">Contact Inbox</h1>
          <p className="text-sm text-[var(--asca-muted)]">Messages received from mobile app &amp; web portal</p>
        </div>
        <button type="button" onClick={load} className="inline-flex items-center gap-1.5 rounded-xl border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3.5 py-2 text-xs font-semibold">
          <RefreshCw className={`h-3.5 w-3.5 ${loading ? 'animate-spin' : ''}`} /> Refresh
        </button>
      </div>
      {error && <div className="rounded-xl bg-rose-500/10 p-4 text-sm text-rose-500">{error}</div>}
      <div className="space-y-3">
        {items.length === 0 && !loading && (
          <div className="asca-card rounded-2xl p-12 text-center text-sm text-[var(--asca-muted)]">No contact messages yet.</div>
        )}
        {items.map((m) => (
          <div key={m.id} className="asca-card rounded-2xl p-5">
            <div className="flex flex-wrap items-start justify-between gap-3">
              <div>
                <div className="flex items-center gap-2">
                  <Mail className="h-4 w-4 text-[var(--asca-primary)]" />
                  <h3 className="font-semibold">{m.subject || 'Inquiry'}</h3>
                  <span className="rounded-full bg-[var(--asca-surface-2)] px-2.5 py-0.5 text-[11px] font-semibold capitalize text-[var(--asca-primary)]">
                    {m.status || 'new'}
                  </span>
                </div>
                <p className="mt-1 text-xs text-[var(--asca-muted)]">{m.name} • {m.email} {m.mobile ? `• ${m.mobile}` : ''}</p>
              </div>
              <div className="flex items-center gap-1.5">
                {['new', 'read', 'replied'].map((st) => (
                  <button
                    key={st}
                    type="button"
                    onClick={() => setStatus(m.id, st)}
                    className={`rounded-lg px-2.5 py-1 text-[11px] font-semibold capitalize transition ${
                      m.status === st
                        ? 'bg-[var(--asca-primary)] text-white'
                        : 'border border-[var(--asca-border)] text-[var(--asca-muted)] hover:text-[var(--asca-ink)]'
                    }`}
                  >
                    {st}
                  </button>
                ))}
                <button type="button" onClick={() => remove(m.id)} className="rounded-lg border border-[var(--asca-border)] p-1.5 text-rose-500 hover:bg-rose-500/10">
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
    setMsg(res.ok ? 'Settings saved & synced to mobile app!' : res.message);
    setTimeout(() => setMsg(''), 3500);
  }

  return (
    <form onSubmit={save} className="animate-fade-up space-y-5">
      <div className="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h1 className="font-display text-2xl font-bold">App Settings</h1>
          <p className="text-sm text-[var(--asca-muted)]">Live branding, college contact &amp; legal texts reflected in the mobile app</p>
        </div>
        <button type="submit" disabled={saving} className="asca-btn-gradient inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold shadow-md">
          <Save className="h-4 w-4" />
          {saving ? 'Saving...' : 'Save All Settings'}
        </button>
      </div>
      {msg && <div className="rounded-xl bg-emerald-500/10 px-4 py-3 text-sm font-semibold text-emerald-500">{msg}</div>}
      <div className="asca-card grid gap-4 rounded-2xl p-6 md:grid-cols-2">
        {loading ? (
          <p className="text-sm text-[var(--asca-muted)]">Loading settings...</p>
        ) : Object.keys(settings).length === 0 ? (
          <p className="text-sm text-[var(--asca-muted)]">No settings available yet (check DB connection).</p>
        ) : (
          Object.entries(settings).map(([k, v]) => (
            <div key={k}>
              <label className="mb-1 block text-xs font-semibold uppercase tracking-wide text-[var(--asca-muted)]">
                {k.replace(/_/g, ' ')}
              </label>
              <input
                value={v ?? ''}
                onChange={(e) => setSettings((prev) => ({ ...prev, [k]: e.target.value }))}
                className="w-full rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3.5 py-2.5 text-sm focus:border-[var(--asca-primary)] focus:outline-none"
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
    setMsg(res.ok ? 'User created!' : res.message);
    if (res.ok) {
      setForm({ username: '', email: '', password: '', role: 'staff' });
      load();
    }
  }

  async function remove(id) {
    if (!window.confirm('Delete this CRM user?')) return;
    await api.del(`/users/${id}`);
    load();
  }

  return (
    <div className="animate-fade-up space-y-5">
      <div>
        <h1 className="font-display text-2xl font-bold">CRM Admin Users</h1>
        <p className="text-sm text-[var(--asca-muted)]">Manage admin &amp; staff accounts for this CRM</p>
      </div>
      {msg && <div className="rounded-xl bg-[var(--asca-surface-2)] px-4 py-2.5 text-sm font-medium text-[var(--asca-primary)]">{msg}</div>}
      <form onSubmit={create} className="asca-card grid gap-3 rounded-2xl p-5 sm:grid-cols-5">
        <input required placeholder="Username" value={form.username} onChange={(e) => setForm({ ...form, username: e.target.value })} className="rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3 py-2 text-sm" />
        <input type="email" placeholder="Email" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} className="rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3 py-2 text-sm" />
        <input required type="password" minLength={6} placeholder="Password (6+ chars)" value={form.password} onChange={(e) => setForm({ ...form, password: e.target.value })} className="rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3 py-2 text-sm" />
        <select value={form.role} onChange={(e) => setForm({ ...form, role: e.target.value })} className="rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3 py-2 text-sm">
          <option value="staff">Staff</option>
          <option value="admin">Admin</option>
        </select>
        <button type="submit" className="asca-btn-gradient inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm font-semibold">
          <UserPlus className="h-4 w-4" /> Add User
        </button>
      </form>
      <div className="asca-card overflow-hidden rounded-2xl">
        <table className="w-full text-left text-sm">
          <thead>
            <tr className="border-b border-[var(--asca-border)] text-xs uppercase text-[var(--asca-muted)]">
              <th className="px-4 py-3">Username</th>
              <th className="px-4 py-3">Email</th>
              <th className="px-4 py-3">Role</th>
              <th className="px-4 py-3 text-right">Action</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-[var(--asca-border)]">
            {users.map((u) => (
              <tr key={u.user_id}>
                <td className="px-4 py-3 font-semibold">{u.username}</td>
                <td className="px-4 py-3 text-[var(--asca-muted)]">{u.email || '—'}</td>
                <td className="px-4 py-3"><span className="rounded-lg bg-[var(--asca-surface-2)] px-2 py-0.5 text-xs font-semibold capitalize text-[var(--asca-primary)]">{u.role}</span></td>
                <td className="px-4 py-3 text-right">
                  <button type="button" onClick={() => remove(u.user_id)} className="rounded-lg p-1.5 text-rose-500 hover:bg-rose-500/10">
                    <Trash2 className="h-4 w-4" />
                  </button>
                </td>
              </tr>
            ))}
            {users.length === 0 && (
              <tr><td colSpan={4} className="px-4 py-8 text-center text-[var(--asca-muted)]"><Plus className="mx-auto mb-1 h-4 w-4" />No users loaded</td></tr>
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
}
