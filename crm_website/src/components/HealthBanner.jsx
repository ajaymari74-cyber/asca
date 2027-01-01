import React from 'react';
import { AlertTriangle, CheckCircle2, RefreshCw } from 'lucide-react';

export default function HealthBanner({ health, onRefresh, loading, compact = false }) {
  if (!health) return null;

  const isHealthy = health.healthy;
  const dbOk = health.db === 'connected';
  const qbOk = health.qb_db === 'connected';

  if (compact) {
    return (
      <div
        className={`inline-flex items-center gap-2 rounded-md border px-2.5 py-1 text-[11px] font-medium ${
          isHealthy
            ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/50 dark:text-emerald-300'
            : 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900 dark:bg-amber-950/50 dark:text-amber-300'
        }`}
      >
        <span
          className={`h-1.5 w-1.5 rounded-full ${
            isHealthy ? 'bg-emerald-600 dark:bg-emerald-400' : 'bg-amber-500'
          }`}
        />
        <span>{isHealthy ? 'System operational' : health.reachable ? 'Primary DB check needed' : 'API unreachable'}</span>
      </div>
    );
  }

  return (
    <div
      className={`rounded-lg border px-4 py-3.5 ${
        isHealthy
          ? 'border-emerald-200 bg-emerald-50/70 dark:border-emerald-900/70 dark:bg-emerald-950/30'
          : 'border-amber-200 bg-amber-50/70 dark:border-amber-900/70 dark:bg-amber-950/30'
      }`}
    >
      <div className="flex flex-wrap items-center justify-between gap-3">
        <div className="flex items-start gap-2.5">
          {isHealthy ? (
            <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-emerald-600 dark:text-emerald-400" />
          ) : (
            <AlertTriangle className="mt-0.5 h-4 w-4 shrink-0 text-amber-600 dark:text-amber-400" />
          )}
          <div>
            <p className="text-xs font-semibold text-[var(--asca-ink)]">
              {isHealthy ? 'All services connected' : 'Database configuration attention required'}
            </p>
            <p className="mt-0.5 text-[11px] text-[var(--asca-muted)]">
              API: <span className="font-mono font-medium">{health.reachable ? 'online' : 'offline'}</span>
              {' · '}
              Primary DB: <span className={`font-mono font-medium ${dbOk ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600'}`}>{health.db}</span>
              {' · '}
              Question Bank DB: <span className={`font-mono font-medium ${qbOk ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400'}`}>{health.qb_db}</span>
            </p>
            {!isHealthy && health.error && (
              <p className="mt-1 font-mono text-[11px] text-[var(--asca-muted)]">{health.error}</p>
            )}
          </div>
        </div>
        {onRefresh && (
          <button
            type="button"
            onClick={onRefresh}
            disabled={loading}
            className="inline-flex items-center gap-1.5 rounded-md border border-[var(--asca-border)] bg-[var(--asca-surface)] px-2.5 py-1.5 text-[11px] font-medium text-[var(--asca-ink)] hover:bg-[var(--asca-bg)] disabled:opacity-50"
          >
            <RefreshCw className={`h-3 w-3 ${loading ? 'animate-spin' : ''}`} />
            Recheck
          </button>
        )}
      </div>
    </div>
  );
}
