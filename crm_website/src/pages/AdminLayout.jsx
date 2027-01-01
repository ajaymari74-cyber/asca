import React, { useEffect, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import {
  Award,
  BookOpen,
  Briefcase,
  Calendar,
  ExternalLink,
  FolderOpen,
  Globe,
  Handshake,
  Image as ImageIcon,
  LayoutDashboard,
  LogOut,
  Mail,
  Megaphone,
  Menu,
  MessageSquareQuote,
  Palette,
  ScrollText,
  Settings,
  Shield,
  SlidersHorizontal,
  UserCheck,
  Users,
  X,
} from 'lucide-react';
import { useAuth } from '../lib/auth';
import { checkHealth } from '../lib/api';
import { CRM_MODULES } from '../lib/modules';
import BrandLogo from '../components/BrandLogo';
import ThemeToggle from '../components/ThemeToggle';
import HealthBanner from '../components/HealthBanner';
import CrudManager from '../components/CrudManager';
import Footer from '../components/Footer';
import { ContactInbox, DashboardHome, SettingsPage, UsersPage } from './SpecialPages';
import FileManager from './FileManager';

const NAV_GROUPS = [
  {
    label: 'Workspace',
    items: [
      { key: 'dashboard', label: 'Overview', icon: LayoutDashboard },
      { key: 'files', label: 'File Manager', icon: FolderOpen },
      { key: 'contact', label: 'Inbox', icon: Mail },
    ],
  },
  {
    label: 'People & Academics',
    items: [
      { key: 'master', label: 'Members Directory', icon: Users },
      { key: 'committees', label: 'Committees', icon: UserCheck },
      { key: 'questionbank', label: 'Question Bank', icon: BookOpen },
      { key: 'placements', label: 'Placements', icon: Briefcase },
      { key: 'mentors', label: 'Faculty Mentors', icon: Shield },
      { key: 'chief-guests', label: 'Chief Guests', icon: Award },
    ],
  },
  {
    label: 'Content & Media',
    items: [
      { key: 'activities', label: 'Activities & Reports', icon: Calendar },
      { key: 'announcements', label: 'Announcements', icon: Megaphone },
      { key: 'marquee', label: 'Marquee Ticker', icon: ScrollText },
      { key: 'gallery', label: 'Media Gallery', icon: ImageIcon },
      { key: 'intro-slider', label: 'Intro Slider', icon: SlidersHorizontal },
      { key: 'awards', label: 'Awards & Honors', icon: Award },
      { key: 'partners', label: 'Partners', icon: Handshake },
      { key: 'testimonials', label: 'Alumni Voices', icon: MessageSquareQuote },
    ],
  },
  {
    label: 'System',
    items: [
      { key: 'brand-logos', label: 'Brand Logos', icon: Palette },
      { key: 'social-links', label: 'Social Links', icon: Globe },
      { key: 'settings', label: 'Settings', icon: Settings },
      { key: 'users', label: 'Administrators', icon: Shield },
    ],
  },
];

export default function AdminLayout() {
  const { user, isAuthenticated, logout } = useAuth();
  const navigate = useNavigate();
  const [active, setActive] = useState('dashboard');
  const [drawerOpen, setDrawerOpen] = useState(false);
  const [health, setHealth] = useState(null);

  useEffect(() => {
    if (!isAuthenticated) {
      navigate('/login', { replace: true });
      return;
    }
    checkHealth().then(setHealth);
  }, [isAuthenticated, navigate]);

  if (!isAuthenticated) return null;

  function selectTab(key) {
    setActive(key);
    setDrawerOpen(false);
  }

  function renderContent() {
    if (active === 'dashboard') return <DashboardHome onNavigate={selectTab} />;
    if (active === 'files') return <FileManager />;
    if (active === 'contact') return <ContactInbox />;
    if (active === 'settings') return <SettingsPage />;
    if (active === 'users') return <UsersPage />;
    const mod = CRM_MODULES[active];
    if (mod) return <CrudManager moduleConfig={mod} />;
    return <DashboardHome onNavigate={selectTab} />;
  }

  const activeLabel =
    NAV_GROUPS.flatMap((g) => g.items).find((i) => i.key === active)?.label || 'Overview';

  const sidebarContent = (
    <div className="flex h-full flex-col">
      <div className="flex items-center justify-between border-b border-[var(--asca-border)] px-4 py-3.5">
        <Link to="/" className="flex items-center gap-2.5">
          <BrandLogo size={32} />
          <div className="leading-none">
            <p className="text-sm font-semibold text-[var(--asca-ink)]">ASCA Console</p>
            <p className="mt-0.5 text-[11px] text-[var(--asca-muted)]">GASCKK • BCA</p>
          </div>
        </Link>
        <button
          type="button"
          onClick={() => setDrawerOpen(false)}
          className="rounded-md p-1 text-[var(--asca-muted)] hover:bg-[var(--asca-bg)] lg:hidden"
        >
          <X className="h-4 w-4" />
        </button>
      </div>

      <nav className="flex-1 space-y-5 overflow-y-auto px-2.5 py-4">
        {NAV_GROUPS.map((g) => (
          <div key={g.label}>
            <p className="mb-1 px-2.5 text-[11px] font-medium text-[var(--asca-muted)]">
              {g.label}
            </p>
            <div className="space-y-0.5">
              {g.items.map((item) => {
                const Icon = item.icon;
                const isAct = active === item.key;
                return (
                  <button
                    key={item.key}
                    type="button"
                    onClick={() => selectTab(item.key)}
                    className={`flex w-full items-center gap-2.5 rounded-md px-2.5 py-1.5 text-left text-[13px] transition ${
                      isAct
                        ? 'bg-[var(--asca-surface-2)] font-semibold text-[var(--asca-primary)]'
                        : 'font-medium text-[var(--asca-muted)] hover:bg-[var(--asca-bg)] hover:text-[var(--asca-ink)]'
                    }`}
                  >
                    <Icon className={`h-4 w-4 shrink-0 ${isAct ? 'text-[var(--asca-primary)]' : 'opacity-75'}`} />
                    <span className="truncate">{item.label}</span>
                  </button>
                );
              })}
            </div>
          </div>
        ))}
      </nav>

      <div className="border-t border-[var(--asca-border)] p-3">
        <div className="mb-2.5 flex items-center justify-between gap-2 px-1.5">
          <div className="min-w-0">
            <p className="truncate text-xs font-semibold text-[var(--asca-ink)]">{user?.username || 'Admin'}</p>
            <p className="truncate text-[11px] capitalize text-[var(--asca-muted)]">{user?.role || 'staff'}</p>
          </div>
          <button
            type="button"
            onClick={() => {
              logout();
              navigate('/login');
            }}
            title="Sign out"
            className="inline-flex h-8 items-center gap-1.5 rounded-md border border-[var(--asca-border)] px-2.5 text-xs font-medium text-[var(--asca-muted)] transition hover:border-rose-500/40 hover:bg-rose-500/10 hover:text-rose-600 dark:hover:text-rose-400"
          >
            <LogOut className="h-3.5 w-3.5" />
            Exit
          </button>
        </div>
      </div>
    </div>
  );

  return (
    <div className="flex min-h-screen bg-[var(--asca-bg)] text-[var(--asca-ink)]">
      <aside className="sticky top-0 hidden h-screen w-60 shrink-0 border-r border-[var(--asca-border)] bg-[var(--asca-surface)] lg:block">
        {sidebarContent}
      </aside>

      {drawerOpen && (
        <div className="fixed inset-0 z-50 flex lg:hidden">
          <div className="fixed inset-0 bg-slate-950/50" onClick={() => setDrawerOpen(false)} />
          <aside className="relative z-10 h-full w-64 border-r border-[var(--asca-border)] bg-[var(--asca-surface)] shadow-xl">
            {sidebarContent}
          </aside>
        </div>
      )}

      <div className="flex min-w-0 flex-1 flex-col">
        <header className="sticky top-0 z-30 flex h-14 items-center justify-between gap-4 border-b border-[var(--asca-border)] bg-[var(--asca-surface)] px-4 sm:px-6">
          <div className="flex items-center gap-3">
            <button
              type="button"
              onClick={() => setDrawerOpen(true)}
              aria-label="Open navigation"
              className="inline-flex h-9 w-9 items-center justify-center rounded-md border border-[var(--asca-border)] lg:hidden"
            >
              <Menu className="h-4 w-4" />
            </button>
            <div className="flex items-center gap-2 text-xs text-[var(--asca-muted)]">
              <span className="hidden sm:inline">Console</span>
              <span className="hidden sm:inline">/</span>
              <span className="font-semibold text-[var(--asca-ink)]">{activeLabel}</span>
            </div>
          </div>

          <div className="flex items-center gap-2.5">
            <HealthBanner health={health} compact />
            <Link
              to="/"
              className="hidden items-center gap-1.5 rounded-md border border-[var(--asca-border)] px-2.5 py-1.5 text-xs font-medium text-[var(--asca-muted)] transition hover:bg-[var(--asca-bg)] hover:text-[var(--asca-ink)] sm:inline-flex"
            >
              Portal
              <ExternalLink className="h-3 w-3" />
            </Link>
            <ThemeToggle />
          </div>
        </header>

        <main className="mx-auto w-full max-w-[1400px] flex-1 p-4 sm:p-6">
          {renderContent()}
        </main>
        <Footer />
      </div>
    </div>
  );
}
