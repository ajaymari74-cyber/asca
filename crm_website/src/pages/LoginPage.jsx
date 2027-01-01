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
    <div className="flex min-h-screen flex-col bg-[var(--asca-bg)] text-[var(--asca-ink)]">
      {/* Top Bar */}
      <header className="flex items-center justify-between border-b border-[var(--asca-border)] bg-[var(--asca-surface)] px-6 py-3">
        <Link
          to="/"
          className="inline-flex items-center gap-2 text-xs font-medium text-[var(--asca-muted)] transition hover:text-[var(--asca-ink)]"
        >
          <ArrowLeft className="h-3.5 w-3.5" />
          Back to Department Portal
        </Link>
        <ThemeToggle />
      </header>

      {/* Main Centered Split Panel */}
      <main className="mx-auto flex w-full max-w-4xl flex-1 items-center px-4 py-12">
        <div className="grid w-full overflow-hidden rounded-xl border border-[var(--asca-border)] bg-[var(--asca-surface)] shadow-sm lg:grid-cols-12">
          {/* Left Institutional Info Column */}
          <div className="flex flex-col justify-between border-b border-[var(--asca-border)] bg-slate-900 p-8 text-slate-100 lg:col-span-5 lg:border-b-0 lg:border-r lg:border-slate-800 lg:p-9">
            <div>
              <BrandLogo size={52} className="mb-6 border-white/10" />
              <p className="text-[11px] font-semibold uppercase tracking-widest text-blue-400">
                GASCKK • BCA Department
              </p>
              <h1 className="mt-2 text-2xl font-semibold leading-snug tracking-tight text-white">
                ASCA Administration Console
              </h1>
              <p className="mt-3 text-sm leading-relaxed text-slate-400">
                Central workspace for managing department records, activities, committees, member access, media uploads, and the BCA Question Bank.
              </p>
            </div>

            <div className="mt-8 border-t border-slate-800 pt-5">
              <div className="flex items-start gap-2.5 text-xs text-slate-400">
                <ShieldCheck className="mt-0.5 h-4 w-4 shrink-0 text-blue-400" />
                <span>Authorized faculty and Web-Team administrators only. All actions sync to the live database.</span>
              </div>
            </div>
          </div>

          {/* Right Form Column */}
          <div className="flex flex-col justify-center space-y-6 p-8 lg:col-span-7 lg:p-10">
            <div>
              <h2 className="text-xl font-semibold text-[var(--asca-ink)]">Sign in</h2>
              <p className="mt-1 text-sm text-[var(--asca-muted)]">
                Enter your administrator credentials to continue.
              </p>
            </div>

            {health && !health.healthy && (
              <HealthBanner health={health} onRefresh={() => checkHealth().then(setHealth)} />
            )}

            <form onSubmit={handleSubmit} className="space-y-4">
              <div>
                <label className="mb-1.5 block text-xs font-medium text-[var(--asca-ink)]">
                  Username
                </label>
                <div className="relative">
                  <User className="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[var(--asca-muted)]" />
                  <input
                    required
                    autoComplete="username"
                    value={username}
                    onChange={(e) => setUsername(e.target.value)}
                    placeholder="Enter username"
                    className="w-full rounded-md border border-[var(--asca-border)] bg-[var(--asca-bg)] py-2.5 pl-9 pr-3 text-sm text-[var(--asca-ink)] transition focus:border-[var(--asca-primary)] focus:bg-[var(--asca-surface)] focus:outline-none focus:ring-2 focus:ring-[var(--asca-primary)]/15"
                  />
                </div>
              </div>

              <div>
                <label className="mb-1.5 block text-xs font-medium text-[var(--asca-ink)]">
                  Password
                </label>
                <div className="relative">
                  <Lock className="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[var(--asca-muted)]" />
                  <input
                    required
                    type="password"
                    autoComplete="current-password"
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    placeholder="Enter password"
                    className="w-full rounded-md border border-[var(--asca-border)] bg-[var(--asca-bg)] py-2.5 pl-9 pr-3 text-sm text-[var(--asca-ink)] transition focus:border-[var(--asca-primary)] focus:bg-[var(--asca-surface)] focus:outline-none focus:ring-2 focus:ring-[var(--asca-primary)]/15"
                  />
                </div>
              </div>

              {error && (
                <div className="flex items-start gap-2 rounded-md border border-rose-500/30 bg-rose-500/8 px-3 py-2.5 text-xs font-medium text-rose-600 dark:text-rose-400">
                  <AlertCircle className="mt-0.5 h-4 w-4 shrink-0" />
                  <span>{error}</span>
                </div>
              )}

              <button
                type="submit"
                disabled={submitting}
                className="asca-btn-gradient w-full rounded-md py-2.5 text-sm font-medium transition disabled:opacity-60"
              >
                {submitting ? 'Signing in…' : 'Sign in to console'}
              </button>
            </form>
          </div>
        </div>
      </main>
      <Footer />
    </div>
  );
}
