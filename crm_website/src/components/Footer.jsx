import React from 'react';

export default function Footer() {
  const year = new Date().getFullYear();
  return (
    <footer className="border-t border-[var(--asca-border)] py-6 text-center text-xs text-[var(--asca-muted)]">
      <p>
        {year} &copy; All Rights Reserved. | Designed &amp; Developed By{' '}
        <span className="font-semibold text-[var(--asca-ink)]">Web-Team, GASCKK</span>
      </p>
    </footer>
  );
}
