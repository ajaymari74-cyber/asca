import React, { useEffect, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { AlertCircle, ArrowLeft, Lock, ShieldCheck, User } from 'lucide-react';
import { useAuth } from '../lib/auth';
import { checkHealth } from '../lib/api';
import BrandLogo from '../components/BrandLogo';
import ThemeToggle from '../components/ThemeToggle';
import HealthBanner from '../components/HealthBanner';
import Footer from '../components/Footer';

export default function LoginPage() {
  const { login, isAuthenticated } = useAuth();
  const navigate = useNavigate();

  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState('');
  const [health, setHealth] = useState(null);

  useEffect(() => {
    if (isAuthenticated) navigate('/admin', { replace: true });
    checkHealth().then(setHealth);
  }, [isAuthenticated, navigate]);

  async function handleSubmit(e) {
    e.preventDefault();
    setSubmitting(true);
    setError('');
    const res = await login(username.trim(), password);
    setSubmitting(false);
    if (res.ok) {
      navigate('/admin', { replace: true });
    } else {
      setError(res.message || 'Sign in failed.');
    }
  }

  return (
    <div className="asca-hero-gradient flex min-h-screen flex-col">
      <div className="flex items-center justify-between px-6 py-4">
        <Link
          to="/"
          className="inline-flex items-center gap-2 rounded-xl border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3.5 py-2 text-xs font-semibold text-[var(--asca-ink)] transition hover:border-[var(--asca-primary)]"
        >
          <ArrowLeft className="h-3.5 w-3.5" />
          Back to Portal
        </Link>
        <ThemeToggle />
      </div>

      <main className="mx-auto flex w-full max-w-5xl flex-1 items-center px-4 py-8">
        <div className="grid w-full overflow-hidden rounded-3xl asca-card lg:grid-cols-12">
          {/* Left Branding Panel */}
          <div className="flex flex-col justify-between bg-gradient-to-br from-indigo-600 via-violet-600 to-cyan-600 p-8 text-white lg:col-span-5 lg:p-10">
            <div>
              <BrandLogo size={68} className="mb-6" />
              <h1 className="font-display text-3xl font-bold leading-tight">
                ASCA Admin CRM
              </h1>
              <p className="mt-3 text-sm leading-relaxed text-white/80">
                Manage activities, committees, member logins, gallery, brand logos, and the BCA Question Bank in real time — synced to the Flutter mobile app via Zoho Catalyst.
              </p>
            </div>
            <div className="mt-8 inline-flex items-center gap-2 rounded-2xl bg-white/15 px-4 py-3 text-xs font-medium backdrop-blur">
              <ShieldCheck className="h-4 w-4 shrink-0" />
              Protected with JWT authentication &amp; role-based access control.
            </div>
          </div>

          {/* Right Form Panel */}
          <div className="flex flex-col justify-center space-y-6 p-8 lg:col-span-7 lg:p-10">
            <div>
              <h2 className="font-display text-2xl font-bold text-[var(--asca-ink)]">Sign in to CRM</h2>
              <p className="mt-1 text-sm text-[var(--asca-muted)]">Enter your admin or staff username and password.</p>
            </div>

            {health && !health.healthy && (
              <HealthBanner health={health} onRefresh={() => checkHealth().then(setHealth)} />
            )}

            <form onSubmit={handleSubmit} className="space-y-4">
              <div>
                <label className="mb-1.5 block text-xs font-semibold text-[var(--asca-muted)]">Username</label>
                <div className="relative">
                  <User className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[var(--asca-muted)]" />
                  <input
                    required
                    autoComplete="username"
                    value={username}
                    onChange={(e) => setUsername(e.target.value)}
                    placeholder="admin"
                    className="w-full rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] py-3 pl-10 pr-4 text-sm text-[var(--asca-ink)] focus:border-[var(--asca-primary)] focus:outline-none"
                  />
                </div>
              </div>

              <div>
                <label className="mb-1.5 block text-xs font-semibold text-[var(--asca-muted)]">Password</label>
                <div className="relative">
                  <Lock className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[var(--asca-muted)]" />
                  <input
                    required
                    type="password"
                    autoComplete="current-password"
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    placeholder="••••••••"
                    className="w-full rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] py-3 pl-10 pr-4 text-sm text-[var(--asca-ink)] focus:border-[var(--asca-primary)] focus:outline-none"
                  />
                </div>
              </div>

              {error && (
                <div className="flex items-start gap-2 rounded-xl border border-rose-500/30 bg-rose-500/10 px-3.5 py-2.5 text-sm text-rose-500">
                  <AlertCircle className="mt-0.5 h-4 w-4 shrink-0" />
                  <span>{error}</span>
                </div>
              )}

              <button
                type="submit"
                disabled={submitting}
                className="asca-btn-gradient w-full rounded-xl py-3 text-sm font-semibold shadow-lg transition disabled:opacity-60"
              >
                {submitting ? 'Signing In...' : 'Sign In to Dashboard'}
              </button>
            </form>
          </div>
        </div>
      </main>
      <Footer />
    </div>
  );
}
