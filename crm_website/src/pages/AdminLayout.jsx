import React, { useEffect, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import {
  Award,
  BookOpen,
  Briefcase,
  Calendar,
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
    label: 'Overview',
    items: [
      { key: 'dashboard', label: 'Dashboard', icon: LayoutDashboard },
      { key: 'files', label: 'File & Media Manager', icon: FolderOpen },
      { key: 'contact', label: 'Contact Inbox', icon: Mail },
    ],
  },
  {
    label: 'Academics & People',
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
    label: 'Branding & System',
    items: [
      { key: 'brand-logos', label: 'Brand Logos', icon: Palette },
      { key: 'social-links', label: 'Social Links', icon: Globe },
      { key: 'settings', label: 'App Settings', icon: Settings },
      { key: 'users', label: 'CRM Users', icon: Shield },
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

  const sidebarContent = (
    <div className="flex h-full flex-col">
      <div className="flex items-center justify-between border-b border-[var(--asca-border)] px-5 py-4">
        <Link to="/" className="flex items-center gap-3">
          <BrandLogo size={38} />
          <div className="leading-tight">
            <p className="font-display text-base font-bold">ASCA CRM</p>
            <p className="text-[10px] font-medium text-[var(--asca-muted)]">React Edition 2026</p>
          </div>
        </Link>
        <button
          type="button"
          onClick={() => setDrawerOpen(false)}
          className="rounded-lg p-1.5 text-[var(--asca-muted)] lg:hidden"
        >
          <X className="h-5 w-5" />
        </button>
      </div>

      <nav className="flex-1 space-y-5 overflow-y-auto px-3 py-4">
        {NAV_GROUPS.map((g) => (
          <div key={g.label}>
            <p className="mb-1.5 px-3 text-[10px] font-bold uppercase tracking-wider text-[var(--asca-muted)]">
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
                    className={`flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-sm font-medium transition ${
                      isAct
                        ? 'asca-btn-gradient shadow-sm'
                        : 'text-[var(--asca-muted)] hover:bg-[var(--asca-surface-2)]/60 hover:text-[var(--asca-ink)]'
                    }`}
                  >
                    <Icon className="h-4 w-4 shrink-0" />
                    <span className="truncate">{item.label}</span>
                  </button>
                );
              })}
            </div>
          </div>
        ))}
      </nav>

      <div className="border-t border-[var(--asca-border)] p-4">
        <div className="mb-3 rounded-xl bg-[var(--asca-bg)] px-3 py-2.5">
          <p className="truncate text-xs font-bold text-[var(--asca-ink)]">{user?.username || 'Admin'}</p>
          <p className="truncate text-[11px] capitalize text-[var(--asca-muted)]">{user?.role || 'staff'}</p>
        </div>
        <button
          type="button"
          onClick={() => {
            logout();
            navigate('/login');
          }}
          className="flex w-full items-center justify-center gap-2 rounded-xl border border-rose-500/25 bg-rose-500/10 py-2 text-xs font-semibold text-rose-500 transition hover:bg-rose-500/20"
        >
          <LogOut className="h-3.5 w-3.5" />
          Sign Out
        </button>
      </div>
    </div>
  );

  return (
    <div className="flex min-h-screen bg-[var(--asca-bg)] text-[var(--asca-ink)]">
      {/* Desktop Sidebar */}
      <aside className="sticky top-0 hidden h-screen w-64 shrink-0 border-r border-[var(--asca-border)] bg-[var(--asca-surface)] lg:block">
        {sidebarContent}
      </aside>

      {/* Mobile Drawer */}
      {drawerOpen && (
        <div className="fixed inset-0 z-50 flex lg:hidden">
          <div className="fixed inset-0 bg-slate-950/60 backdrop-blur-sm" onClick={() => setDrawerOpen(false)} />
          <aside className="relative z-10 h-full w-72 border-r border-[var(--asca-border)] bg-[var(--asca-surface)] shadow-2xl">
            {sidebarContent}
          </aside>
        </div>
      )}

      {/* Main Column */}
      <div className="flex min-w-0 flex-1 flex-col">
        <header className="sticky top-0 z-30 flex items-center justify-between gap-4 border-b border-[var(--asca-border)] asca-glass px-4 py-3 sm:px-6">
          <div className="flex items-center gap-3">
            <button
              type="button"
              onClick={() => setDrawerOpen(true)}
              aria-label="Open menu"
              className="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--asca-border)] bg-[var(--asca-surface)] lg:hidden"
            >
              <Menu className="h-5 w-5" />
            </button>
            <HealthBanner health={health} compact />
          </div>
          <div className="flex items-center gap-2.5">
            <Link
              to="/"
              className="hidden rounded-xl border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3 py-2 text-xs font-semibold hover:border-[var(--asca-primary)] sm:inline-flex"
            >
              Public Site
            </Link>
            <ThemeToggle />
          </div>
        </header>

        <main className="mx-auto w-full max-w-7xl flex-1 p-4 sm:p-6">
          {renderContent()}
        </main>
        <Footer />
      </div>
    </div>
  );
}
