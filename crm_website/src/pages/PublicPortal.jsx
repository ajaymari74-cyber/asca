import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import {
  ArrowRight,
  Award,
  BookOpen,
  Briefcase,
  Calendar,
  CheckCircle2,
  ExternalLink,
  Globe,
  LogIn,
  Mail,
  MapPin,
  Send,
  Sparkles,
  Users,
  X,
} from 'lucide-react';
import { api, checkHealth } from '../lib/api';
import BrandLogo from '../components/BrandLogo';
import ThemeToggle from '../components/ThemeToggle';
import Footer from '../components/Footer';
import HealthBanner from '../components/HealthBanner';

export default function PublicPortal() {
  const [home, setHome] = useState(null);
  const [activities, setActivities] = useState([]);
  const [health, setHealth] = useState(null);
  const [loading, setLoading] = useState(true);
  const [selectedActivity, setSelectedActivity] = useState(null);
  const [slideIdx, setSlideIdx] = useState(0);

  const [contact, setContact] = useState({ name: '', email: '', mobile: '', subject: '', message: '' });
  const [contactStatus, setContactStatus] = useState(null);
  const [sending, setSending] = useState(false);

  async function loadAll() {
    setLoading(true);
    const [h, homeRes, actRes] = await Promise.all([
      checkHealth(),
      api.get('/home', { auth: false }),
      api.get('/activities', { auth: false }),
    ]);
    setHealth(h);
    if (homeRes.ok) setHome(homeRes.data);
    if (actRes.ok) setActivities(actRes.data?.activities || []);
    setLoading(false);
  }

  useEffect(() => {
    loadAll();
  }, []);

  const slides = home?.slider || [];
  const marquee = home?.marquee || [];
  const stats = home?.stats || {};
  const partners = home?.partners || [];
  const testimonials = home?.testimonials || [];
  const socialLinks = home?.social_links || [];
  const announcements = home?.announcements || [];

  async function handleContactSubmit(e) {
    e.preventDefault();
    setSending(true);
    setContactStatus(null);
    const res = await api.post('/contact', contact, { auth: false });
    setSending(false);
    if (res.ok) {
      setContactStatus({ ok: true, text: res.message || 'Message submitted successfully!' });
      setContact({ name: '', email: '', mobile: '', subject: '', message: '' });
    } else {
      setContactStatus({ ok: false, text: res.message || 'Could not submit message.' });
    }
  }

  const statCards = [
    { label: 'Members', value: stats.members ?? 0, icon: Users, color: 'text-indigo-500 bg-indigo-500/10' },
    { label: 'Placements', value: stats.placements ?? 0, icon: Briefcase, color: 'text-emerald-500 bg-emerald-500/10' },
    { label: 'Events', value: stats.activities ?? activities.length, icon: Calendar, color: 'text-cyan-500 bg-cyan-500/10' },
    { label: 'Question Bank', value: stats.bca_question_papers ?? 0, icon: BookOpen, color: 'text-violet-500 bg-violet-500/10' },
    { label: 'Awards', value: stats.awards ?? 0, icon: Award, color: 'text-amber-500 bg-amber-500/10' },
  ];

  return (
    <div className="min-h-screen bg-[var(--asca-bg)] text-[var(--asca-ink)]">
      {/* Sticky Glass Navbar */}
      <header className="sticky top-0 z-40 border-b border-[var(--asca-border)] asca-glass">
        <div className="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
          <a href="#top" className="flex items-center gap-3">
            <BrandLogo size={42} />
            <div className="leading-tight">
              <p className="font-display text-lg font-bold tracking-tight">ASCA</p>
              <p className="hidden text-[11px] text-[var(--asca-muted)] sm:block">
                Association of Computer Application
              </p>
            </div>
          </a>

          <nav className="hidden items-center gap-6 text-sm font-medium text-[var(--asca-muted)] md:flex">
            <a href="#activities" className="transition hover:text-[var(--asca-ink)]">Activities</a>
            <a href="#announcements" className="transition hover:text-[var(--asca-ink)]">Notices</a>
            <a href="#partners" className="transition hover:text-[var(--asca-ink)]">Partners</a>
            <a href="#contact" className="transition hover:text-[var(--asca-ink)]">Contact</a>
          </nav>

          <div className="flex items-center gap-2.5">
            <div className="hidden sm:block">
              <HealthBanner health={health} compact />
            </div>
            <ThemeToggle />
            <Link
              to="/admin"
              className="asca-btn-gradient inline-flex items-center gap-1.5 rounded-xl px-4 py-2.5 text-sm font-semibold shadow-md transition"
            >
              <LogIn className="h-4 w-4" />
              CRM Admin
            </Link>
          </div>
        </div>
      </header>

      {/* Hero Section */}
      <section id="top" className="asca-hero-gradient relative overflow-hidden">
        <div className="mx-auto max-w-7xl px-4 pb-16 pt-12 sm:px-6 sm:pt-20">
          {health && !health.healthy && (
            <div className="mb-8">
              <HealthBanner health={health} onRefresh={loadAll} loading={loading} />
            </div>
          )}

          <div className="grid items-center gap-10 lg:grid-cols-12">
            <div className="space-y-6 lg:col-span-7">
              <div className="inline-flex items-center gap-2 rounded-full border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3.5 py-1.5 text-xs font-semibold text-[var(--asca-primary)]">
                <Sparkles className="h-3.5 w-3.5" />
                GASCKK • Department of Computer Applications (BCA)
              </div>
              <h1 className="font-display text-4xl font-bold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                ASCA Digital Hub &amp;{' '}
                <span className="bg-gradient-to-r from-indigo-500 via-violet-500 to-cyan-400 bg-clip-text text-transparent">
                  Unified CRM
                </span>
              </h1>
              <p className="max-w-xl text-base leading-relaxed text-[var(--asca-muted)] sm:text-lg">
                Real-time portal managing events, committees, placements, media gallery, and BCA Question Bank — synced directly with the ASCA mobile application via Zoho Catalyst.
              </p>
              <div className="flex flex-wrap gap-3">
                <Link
                  to="/admin"
                  className="asca-btn-gradient inline-flex items-center gap-2 rounded-2xl px-6 py-3.5 text-sm font-semibold shadow-lg transition"
                >
                  Open Admin CRM
                  <ArrowRight className="h-4 w-4" />
                </Link>
                <a
                  href="#activities"
                  className="inline-flex items-center gap-2 rounded-2xl border border-[var(--asca-border)] bg-[var(--asca-surface)] px-6 py-3.5 text-sm font-semibold text-[var(--asca-ink)] transition hover:border-[var(--asca-primary)]"
                >
                  Explore Activities
                </a>
              </div>
            </div>

            {/* Hero Media Card */}
            <div className="lg:col-span-5">
              <div className="asca-card overflow-hidden rounded-3xl p-4">
                {slides.length > 0 ? (
                  <div className="space-y-3">
                    <div className="relative aspect-video overflow-hidden rounded-2xl bg-slate-950">
                      {slides[slideIdx]?.media_type === 'video' ? (
                        <video
                          src={slides[slideIdx].media_url}
                          controls
                          poster={slides[slideIdx].thumbnail_url || undefined}
                          className="h-full w-full object-contain"
                        />
                      ) : (
                        <img
                          src={slides[slideIdx]?.media_url}
                          alt={slides[slideIdx]?.title_caption || 'ASCA Highlight'}
                          className="h-full w-full object-cover"
                        />
                      )}
                    </div>
                    <div className="flex items-center justify-between gap-2 px-1">
                      <p className="truncate text-sm font-semibold">{slides[slideIdx]?.title_caption || 'ASCA Campus Highlight'}</p>
                      <div className="flex gap-1.5">
                        {slides.map((s, i) => (
                          <button
                            key={s.slider_id || i}
                            type="button"
                            onClick={() => setSlideIdx(i)}
                            aria-label={`Slide ${i + 1}`}
                            className={`h-2 rounded-full transition-all ${
                              i === slideIdx ? 'w-6 bg-[var(--asca-primary)]' : 'w-2 bg-[var(--asca-border)]'
                            }`}
                          />
                        ))}
                      </div>
                    </div>
                  </div>
                ) : (
                  <div className="flex flex-col items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500/10 via-violet-500/10 to-cyan-500/10 py-14 text-center">
                    <BrandLogo size={108} className="mb-4" />
                    <h2 className="font-display text-xl font-bold">ASCA 2026</h2>
                    <p className="mt-1 text-xs text-[var(--asca-muted)]">
                      Government Arts &amp; Science College, Palkulam
                    </p>
                  </div>
                )}
              </div>
            </div>
          </div>

          {/* Live Bento Stats */}
          <div className="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
            {statCards.map((s) => {
              const Icon = s.icon;
              return (
                <div key={s.label} className="asca-card rounded-2xl p-5 transition hover:-translate-y-0.5">
                  <div className={`mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl ${s.color}`}>
                    <Icon className="h-5 w-5" />
                  </div>
                  <p className="font-display text-2xl font-bold">{s.value}</p>
                  <p className="text-xs font-medium text-[var(--asca-muted)]">{s.label}</p>
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* Marquee Ticker */}
      {marquee.length > 0 && (
        <div className="overflow-hidden border-y border-[var(--asca-border)] bg-[var(--asca-surface)] py-3">
          <div className="animate-asca-marquee gap-12 text-xs font-semibold tracking-wide text-[var(--asca-primary)]">
            {[...marquee, ...marquee].map((m, i) => (
              <span key={`${m.marquee_id}-${i}`} className="whitespace-nowrap">
                • {m.text_content}
              </span>
            ))}
          </div>
        </div>
      )}

      {/* Activities */}
      <section id="activities" className="mx-auto max-w-7xl px-4 py-16 sm:px-6">
        <div className="mb-8 flex flex-wrap items-end justify-between gap-4">
          <div>
            <h2 className="font-display text-3xl font-bold">Association Activities</h2>
            <p className="text-sm text-[var(--asca-muted)]">Annual events, banners, invitations &amp; full reports</p>
          </div>
        </div>
        {activities.length === 0 ? (
          <div className="asca-card rounded-2xl p-12 text-center text-sm text-[var(--asca-muted)]">
            {health && !health.healthy
              ? 'Activities will appear here automatically once Hostinger Remote MySQL is enabled.'
              : 'No activities published yet.'}
          </div>
        ) : (
          <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {activities.slice(0, 6).map((act) => (
              <div key={act.activity_id} className="asca-card flex flex-col overflow-hidden rounded-3xl">
                {act.banner_url ? (
                  <div className="flex h-48 items-center justify-center bg-[var(--asca-bg)] p-2">
                    <img src={act.banner_url} alt={act.title} className="h-full w-full object-contain" />
                  </div>
                ) : (
                  <div className="flex h-36 items-center justify-center bg-gradient-to-br from-indigo-600 to-cyan-500 text-white">
                    <Calendar className="h-10 w-10 opacity-80" />
                  </div>
                )}
                <div className="flex flex-1 flex-col p-5">
                  <div className="mb-2 flex items-center gap-2 text-[11px] font-semibold">
                    {act.academic_year && (
                      <span className="rounded-full bg-[var(--asca-surface-2)] px-2.5 py-0.5 text-[var(--asca-primary)]">
                        {act.academic_year}
                      </span>
                    )}
                    {act.event_date && <span className="text-[var(--asca-muted)]">{act.event_date}</span>}
                  </div>
                  <h3 className="font-display text-lg font-bold">{act.title}</h3>
                  {act.venue && <p className="mt-1 text-xs text-[var(--asca-muted)]">{act.venue}</p>}
                  <p className="mt-2 line-clamp-2 text-sm text-[var(--asca-muted)]">{act.description}</p>
                  <button
                    type="button"
                    onClick={() => setSelectedActivity(act)}
                    className="mt-auto inline-flex items-center gap-1 pt-4 text-xs font-semibold text-[var(--asca-primary)] hover:underline"
                  >
                    View Report &amp; Gallery <ArrowRight className="h-3.5 w-3.5" />
                  </button>
                </div>
              </div>
            ))}
          </div>
        )}
      </section>

      {/* Announcements */}
      {announcements.length > 0 && (
        <section id="announcements" className="mx-auto max-w-7xl px-4 pb-16 sm:px-6">
          <h2 className="font-display mb-6 text-3xl font-bold">Latest Notices</h2>
          <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            {announcements.map((a) => (
              <div key={a.announcement_id} className="asca-card rounded-2xl p-5">
                <div className="mb-2 flex items-center justify-between text-xs">
                  <span className="rounded-lg bg-[var(--asca-surface-2)] px-2 py-0.5 font-semibold text-[var(--asca-primary)]">
                    {a.category}
                  </span>
                  <span className="text-[var(--asca-muted)]">{a.posted_date}</span>
                </div>
                <h3 className="font-display text-base font-bold">{a.title}</h3>
                <p className="mt-1.5 text-sm text-[var(--asca-muted)]">{a.description}</p>
              </div>
            ))}
          </div>
        </section>
      )}

      {/* Partners & Testimonials */}
      {(partners.length > 0 || testimonials.length > 0) && (
        <section id="partners" className="mx-auto max-w-7xl space-y-12 px-4 pb-16 sm:px-6">
          {partners.length > 0 && (
            <div>
              <h2 className="font-display mb-6 text-3xl font-bold">Our Partners</h2>
              <div className="grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
                {partners.map((p) => (
                  <div key={p.partner_id} className="asca-card flex flex-col items-center justify-center rounded-2xl p-4">
                    <div className="flex h-14 w-full items-center justify-center rounded-xl bg-white p-1.5">
                      <img src={p.logo_url} alt={p.name} className="h-full w-full object-contain" />
                    </div>
                    <p className="mt-2 truncate text-center text-xs font-semibold">{p.name}</p>
                  </div>
                ))}
              </div>
            </div>
          )}
          {testimonials.length > 0 && (
            <div>
              <h2 className="font-display mb-6 text-3xl font-bold">Alumni Voices</h2>
              <div className="grid gap-4 md:grid-cols-3">
                {testimonials.slice(0, 6).map((t) => (
                  <div key={t.testimonial_id} className="asca-card rounded-2xl p-5">
                    <p className="text-sm leading-relaxed text-[var(--asca-muted)]">“{t.quote}”</p>
                    <div className="mt-4">
                      <p className="text-sm font-bold">{t.name}</p>
                      <p className="text-xs text-[var(--asca-muted)]">{t.role} {t.batch ? `• ${t.batch}` : ''}</p>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          )}
        </section>
      )}

      {/* Contact Section */}
      <section id="contact" className="mx-auto max-w-7xl px-4 pb-16 sm:px-6">
        <div className="grid gap-8 lg:grid-cols-12">
          <div className="space-y-4 lg:col-span-5">
            <h2 className="font-display text-3xl font-bold">Get in Touch</h2>
            <p className="text-sm leading-relaxed text-[var(--asca-muted)]">
              Messages submitted here go straight into the ASCA CRM Contact Inbox.
            </p>
            <div className="asca-card space-y-3 rounded-2xl p-5 text-sm">
              <div className="flex items-start gap-3">
                <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-[var(--asca-primary)]" />
                <span>Government Arts and Science College, Palkulam, Kanyakumari District - 629401.</span>
              </div>
              <div className="flex items-center gap-3">
                <Mail className="h-4 w-4 text-[var(--asca-primary)]" />
                <span>gasckk01@gmail.com</span>
              </div>
              {socialLinks.length > 0 && (
                <div className="flex flex-wrap gap-2 pt-2">
                  {socialLinks.map((l) => (
                    <a
                      key={l.social_id}
                      href={l.url}
                      target="_blank"
                      rel="noreferrer"
                      className="inline-flex items-center gap-1 rounded-lg border border-[var(--asca-border)] px-3 py-1.5 text-xs font-semibold hover:border-[var(--asca-primary)]"
                    >
                      <Globe className="h-3.5 w-3.5" />
                      {l.platform}
                    </a>
                  ))}
                </div>
              )}
            </div>
          </div>

          <form onSubmit={handleContactSubmit} className="asca-card space-y-4 rounded-3xl p-6 lg:col-span-7">
            <div className="grid gap-4 sm:grid-cols-2">
              <input
                required
                placeholder="Your Full Name"
                value={contact.name}
                onChange={(e) => setContact({ ...contact, name: e.target.value })}
                className="rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-4 py-3 text-sm focus:border-[var(--asca-primary)] focus:outline-none"
              />
              <input
                required
                type="email"
                placeholder="Email Address"
                value={contact.email}
                onChange={(e) => setContact({ ...contact, email: e.target.value })}
                className="rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-4 py-3 text-sm focus:border-[var(--asca-primary)] focus:outline-none"
              />
              <input
                placeholder="Mobile Number"
                value={contact.mobile}
                onChange={(e) => setContact({ ...contact, mobile: e.target.value })}
                className="rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-4 py-3 text-sm focus:border-[var(--asca-primary)] focus:outline-none"
              />
              <input
                placeholder="Subject"
                value={contact.subject}
                onChange={(e) => setContact({ ...contact, subject: e.target.value })}
                className="rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-4 py-3 text-sm focus:border-[var(--asca-primary)] focus:outline-none"
              />
            </div>
            <textarea
              required
              rows={4}
              placeholder="Write your message..."
              value={contact.message}
              onChange={(e) => setContact({ ...contact, message: e.target.value })}
              className="w-full rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-4 py-3 text-sm focus:border-[var(--asca-primary)] focus:outline-none"
            />
            {contactStatus && (
              <div
                className={`flex items-center gap-2 rounded-xl px-3.5 py-2.5 text-sm font-medium ${
                  contactStatus.ok
                    ? 'bg-emerald-500/10 text-emerald-500'
                    : 'bg-rose-500/10 text-rose-500'
                }`}
              >
                {contactStatus.ok && <CheckCircle2 className="h-4 w-4" />}
                {contactStatus.text}
              </div>
            )}
            <button
              type="submit"
              disabled={sending}
              className="asca-btn-gradient inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold shadow-md disabled:opacity-60"
            >
              <Send className="h-4 w-4" />
              {sending ? 'Sending...' : 'Send Message'}
            </button>
          </form>
        </div>
      </section>

      <Footer />

      {/* Activity Report Modal */}
      {selectedActivity && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm">
          <div className="asca-card max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-3xl p-6">
            <div className="mb-4 flex items-start justify-between gap-4">
              <div>
                <p className="text-xs font-semibold text-[var(--asca-primary)]">{selectedActivity.academic_year}</p>
                <h3 className="font-display text-2xl font-bold">{selectedActivity.title}</h3>
              </div>
              <button
                type="button"
                onClick={() => setSelectedActivity(null)}
                className="rounded-xl p-2 text-[var(--asca-muted)] hover:bg-[var(--asca-bg)]"
              >
                <X className="h-5 w-5" />
              </button>
            </div>
            <div className="space-y-4">
              {selectedActivity.banner_url && (
                <img src={selectedActivity.banner_url} alt="Banner" className="max-h-72 w-full rounded-2xl bg-[var(--asca-bg)] object-contain p-2" />
              )}
              {selectedActivity.invitation_url && (
                <div>
                  <h4 className="mb-2 text-xs font-semibold uppercase text-[var(--asca-muted)]">Invitation</h4>
                  <img src={selectedActivity.invitation_url} alt="Invitation" className="max-h-80 w-full rounded-2xl bg-[var(--asca-bg)] object-contain p-2" />
                </div>
              )}
              <p className="whitespace-pre-wrap text-sm leading-relaxed text-[var(--asca-muted)]">
                {selectedActivity.report_content || selectedActivity.description}
              </p>
              {selectedActivity.report_pdf_url && (
                <a
                  href={selectedActivity.report_pdf_url}
                  target="_blank"
                  rel="noreferrer"
                  className="asca-btn-gradient inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold"
                >
                  Open PDF Report <ExternalLink className="h-4 w-4" />
                </a>
              )}
              {Array.isArray(selectedActivity.report_gallery) && selectedActivity.report_gallery.length > 0 && (
                <div>
                  <h4 className="mb-2 text-xs font-semibold uppercase text-[var(--asca-muted)]">Event Gallery</h4>
                  <div className="grid grid-cols-2 gap-3 sm:grid-cols-3">
                    {selectedActivity.report_gallery.map((u, idx) => (
                      <img key={idx} src={u} alt={`Event ${idx + 1}`} className="h-32 w-full rounded-xl object-cover" />
                    ))}
                  </div>
                </div>
              )}
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
