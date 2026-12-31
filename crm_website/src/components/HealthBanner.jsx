import React from 'react';
import { AlertTriangle, CheckCircle2, Database, RefreshCw, Server } from 'lucide-react';

export default function HealthBanner({ health, onRefresh, loading, compact = false }) {
  if (!health) return null;

  const isHealthy = health.healthy;
  const dbOk = health.db === 'connected';
  const qbOk = health.qb_db === 'connected';

  if (compact) {
    return (
      <div
        className={`inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-semibold ${
          isHealthy
            ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400'
            : 'border-amber-500/30 bg-amber-500/10 text-amber-700 dark:text-amber-300'
        }`}
      >
        <span
          className={`h-2 w-2 rounded-full ${
            isHealthy ? 'bg-emerald-500' : 'animate-pulse bg-amber-500'
          }`}
        />
        <span>{isHealthy ? 'API & DB Live' : health.reachable ? 'API Live · DB Blocked' : 'API Unreachable'}</span>
      </div>
    );
  }

  return (
    <div
      className={`rounded-2xl border p-4 ${
        isHealthy
          ? 'border-emerald-500/25 bg-emerald-500/8'
          : 'border-amber-500/30 bg-amber-500/10'
      }`}
    >
      <div className="flex flex-wrap items-start justify-between gap-3">
        <div className="flex items-start gap-3">
          {isHealthy ? (
            <CheckCircle2 className="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" />
          ) : (
            <AlertTriangle className="mt-0.5 h-5 w-5 shrink-0 text-amber-500" />
          )}
          <div className="space-y-1">
            <p className="text-sm font-semibold text-[var(--asca-ink)]">
              {isHealthy
                ? 'Zoho Catalyst API & Hostinger Databases Connected'
                : 'Catalyst API is Live — Hostinger MySQL Access Required'}
            </p>
            <div className="flex flex-wrap gap-2 text-xs">
              <span className="inline-flex items-center gap-1 rounded-lg bg-[var(--asca-surface)] px-2.5 py-1 text-[var(--asca-muted)] ring-1 ring-[var(--asca-border)]">
                <Server className="h-3.5 w-3.5 text-indigo-500" />
                API: <strong className={health.reachable ? 'text-emerald-500' : 'text-rose-500'}>{health.reachable ? 'Online' : 'Offline'}</strong>
              </span>
              <span className="inline-flex items-center gap-1 rounded-lg bg-[var(--asca-surface)] px-2.5 py-1 text-[var(--asca-muted)] ring-1 ring-[var(--asca-border)]">
                <Database className="h-3.5 w-3.5 text-violet-500" />
                Primary DB: <strong className={dbOk ? 'text-emerald-500' : 'text-rose-500'}>{health.db}</strong>
              </span>
              <span className="inline-flex items-center gap-1 rounded-lg bg-[var(--asca-surface)] px-2.5 py-1 text-[var(--asca-muted)] ring-1 ring-[var(--asca-border)]">
                <Database className="h-3.5 w-3.5 text-cyan-500" />
                Question Bank DB: <strong className={qbOk ? 'text-emerald-500' : 'text-amber-500'}>{health.qb_db}</strong>
              </span>
            </div>
            {!isHealthy && (
              <p className="pt-1 text-xs leading-relaxed text-[var(--asca-muted)]">
                {health.error ? (
                  <>
                    <strong className="text-[var(--asca-ink)]">Error:</strong>{' '}
                    <code className="rounded bg-[var(--asca-surface)] px-1.5 py-0.5 text-[11px]">{health.error}</code>.{' '}
                  </>
                ) : null}
                Open <strong>Hostinger hPanel → Databases → Remote MySQL</strong> and add{' '}
                <code className="rounded bg-[var(--asca-surface)] px-1.5 py-0.5 text-[11px]">%</code> (or{' '}
                <code className="rounded bg-[var(--asca-surface)] px-1.5 py-0.5 text-[11px]">103.89.74.25</code>) for both{' '}
                <code>u671259361_Astra2k26</code> and <code>u671259361_question_bank</code>.
              </p>
            )}
          </div>
        </div>
        {onRefresh && (
          <button
            type="button"
            onClick={onRefresh}
            disabled={loading}
            className="inline-flex items-center gap-1.5 rounded-xl border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3 py-2 text-xs font-semibold text-[var(--asca-ink)] transition hover:border-[var(--asca-primary)] disabled:opacity-50"
          >
            <RefreshCw className={`h-3.5 w-3.5 ${loading ? 'animate-spin' : ''}`} />
            Recheck
          </button>
        )}
      </div>
    </div>
  );
}
