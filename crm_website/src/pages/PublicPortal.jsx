import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import {
  ArrowRight,
  Calendar,
  CheckCircle2,
  ExternalLink,
  Globe,
  Mail,
  MapPin,
  Send,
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
      setContactStatus({ ok: true, text: res.message || 'Your message has been submitted.' });
      setContact({ name: '', email: '', mobile: '', subject: '', message: '' });
    } else {
      setContactStatus({ ok: false, text: res.message || 'Unable to submit message.' });
    }
  }

  const statItems = [
    { label: 'Members', value: stats.members ?? 0 },
    { label: 'Placements', value: stats.placements ?? 0 },
    { label: 'Events', value: stats.activities ?? activities.length },
    { label: 'BCA Papers', value: stats.bca_question_papers ?? 0 },
    { label: 'Awards', value: stats.awards ?? 0 },
  ];

  return (
    <div className="min-h-screen bg-[var(--asca-bg)] text-[var(--asca-ink)]">
      {/* Institutional Top Navigation */}
      <header className="sticky top-0 z-40 border-b border-[var(--asca-border)] bg-[var(--asca-surface)]">
        <div className="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
          <a href="#top" className="flex items-center gap-3">
            <BrandLogo size={38} />
            <div className="leading-tight">
              <p className="text-sm font-semibold tracking-tight">ASCA</p>
              <p className="hidden text-[11px] text-[var(--asca-muted)] sm:block">
                Association of Computer Application
              </p>
            </div>
          </a>

          <nav className="hidden items-center gap-6 text-[13px] font-medium text-[var(--asca-muted)] md:flex">
            <a href="#activities" className="transition hover:text-[var(--asca-ink)]">Activities</a>
            <a href="#announcements" className="transition hover:text-[var(--asca-ink)]">Notices</a>
            <a href="#partners" className="transition hover:text-[var(--asca-ink)]">Partners</a>
            <a href="#contact" className="transition hover:text-[var(--asca-ink)]">Contact</a>
          </nav>

          <div className="flex items-center gap-2">
            <ThemeToggle />
            <Link
              to="/admin"
              className="asca-btn-gradient inline-flex h-9 items-center rounded-md px-3.5 text-xs font-medium"
            >
              Admin console
            </Link>
          </div>
        </div>
      </header>

      {/* Editorial Hero */}
      <section id="top" className="border-b border-[var(--asca-border)] bg-[var(--asca-surface)]">
        <div className="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
          {health && !health.healthy && (
            <div className="mb-8">
              <HealthBanner health={health} onRefresh={loadAll} loading={loading} />
            </div>
          )}

          <div className="grid items-center gap-10 lg:grid-cols-12">
            <div className="space-y-5 lg:col-span-6">
              <p className="text-xs font-semibold uppercase tracking-widest text-[var(--asca-primary)]">
                Government Arts &amp; Science College, Palkulam
              </p>
              <h1 className="text-3xl font-semibold leading-tight tracking-tight text-[var(--asca-ink)] sm:text-4xl lg:text-[42px]">
                Association of Computer Application
              </h1>
              <p className="max-w-lg text-[15px] leading-relaxed text-[var(--asca-muted)]">
                Official portal of the BCA Department association — publishing annual events, committees, placement records, media archives, and previous-year question papers.
              </p>
              <div className="flex flex-wrap gap-2.5 pt-1">
                <a
                  href="#activities"
                  className="asca-btn-gradient inline-flex items-center gap-2 rounded-md px-4 py-2.5 text-sm font-medium"
                >
                  View activities
                  <ArrowRight className="h-4 w-4" />
                </a>
                <Link
                  to="/admin"
                  className="inline-flex items-center gap-2 rounded-md border border-[var(--asca-border)] bg-[var(--asca-surface)] px-4 py-2.5 text-sm font-medium text-[var(--asca-ink)] transition hover:bg-[var(--asca-bg)]"
                >
                  Sign in to CRM
                </Link>
              </div>
            </div>

            <div className="lg:col-span-6">
              <div className="overflow-hidden rounded-lg border border-[var(--asca-border)] bg-[var(--asca-bg)]">
                {slides.length > 0 ? (
                  <div>
                    <div className="relative aspect-video bg-slate-950">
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
                    <div className="flex items-center justify-between gap-2 border-t border-[var(--asca-border)] bg-[var(--asca-surface)] px-4 py-2.5">
                      <p className="truncate text-xs font-medium text-[var(--asca-ink)]">
                        {slides[slideIdx]?.title_caption || 'Department Highlight'}
                      </p>
                      <div className="flex gap-1.5">
                        {slides.map((s, i) => (
                          <button
                            key={s.slider_id || i}
                            type="button"
                            onClick={() => setSlideIdx(i)}
                            aria-label={`Slide ${i + 1}`}
                            className={`h-1.5 rounded-full transition-all ${
                              i === slideIdx ? 'w-5 bg-[var(--asca-primary)]' : 'w-1.5 bg-slate-300 dark:bg-slate-600'
                            }`}
                          />
                        ))}
                      </div>
                    </div>
                  </div>
                ) : (
                  <div className="flex flex-col items-center justify-center py-16 text-center">
                    <BrandLogo size={96} className="mb-4" />
                    <p className="text-sm font-semibold">Department of Computer Applications</p>
                    <p className="mt-1 text-xs text-[var(--asca-muted)]">GASCKK · Kanyakumari</p>
                  </div>
                )}
              </div>
            </div>
          </div>

          {/* Crisp Tabular Stat Strip */}
          <div className="mt-12 grid grid-cols-2 divide-y divide-[var(--asca-border)] overflow-hidden rounded-lg border border-[var(--asca-border)] sm:grid-cols-3 lg:grid-cols-5 lg:divide-x lg:divide-y-0">
            {statItems.map((s) => (
              <div key={s.label} className="bg-[var(--asca-bg)]/50 px-5 py-4">
                <p className="tabular-nums text-2xl font-semibold text-[var(--asca-ink)]">{s.value}</p>
                <p className="mt-0.5 text-xs font-medium text-[var(--asca-muted)]">{s.label}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Notice Ticker */}
      {marquee.length > 0 && (
        <div className="overflow-hidden border-b border-[var(--asca-border)] bg-slate-900 py-2.5 text-slate-200">
          <div className="animate-asca-marquee gap-12 text-xs font-medium">
            {[...marquee, ...marquee].map((m, i) => (
              <span key={`${m.marquee_id}-${i}`} className="whitespace-nowrap">
                {m.text_content}
              </span>
            ))}
          </div>
        </div>
      )}

      {/* Activities */}
      <section id="activities" className="mx-auto max-w-6xl px-4 py-14 sm:px-6">
        <div className="mb-7 border-b border-[var(--asca-border)] pb-4">
          <h2 className="text-2xl font-semibold">Activities &amp; Reports</h2>
          <p className="mt-1 text-sm text-[var(--asca-muted)]">Seminars, workshops, and annual department programs.</p>
        </div>
        {activities.length === 0 ? (
          <div className="asca-card rounded-lg p-12 text-center text-sm text-[var(--asca-muted)]">
            No activities published yet.
          </div>
        ) : (
          <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            {activities.slice(0, 6).map((act) => (
              <article key={act.activity_id} className="asca-card flex flex-col overflow-hidden rounded-lg">
                {act.banner_url ? (
                  <div className="flex h-44 items-center justify-center border-b border-[var(--asca-border)] bg-[var(--asca-bg)] p-2">
                    <img src={act.banner_url} alt={act.title} className="h-full w-full object-contain" />
                  </div>
                ) : (
                  <div className="flex h-36 items-center justify-center border-b border-[var(--asca-border)] bg-[var(--asca-bg)] text-[var(--asca-muted)]">
                    <Calendar className="h-8 w-8" />
                  </div>
                )}
                <div className="flex flex-1 flex-col p-4">
                  <div className="mb-2 flex items-center gap-2 text-[11px] font-medium text-[var(--asca-muted)]">
                    {act.academic_year && <span className="rounded border border-[var(--asca-border)] px-1.5 py-0.5 font-mono">{act.academic_year}</span>}
                    {act.event_date && <span>{act.event_date}</span>}
                  </div>
                  <h3 className="text-[15px] font-semibold leading-snug">{act.title}</h3>
                  {act.venue && <p className="mt-1 text-xs text-[var(--asca-muted)]">{act.venue}</p>}
                  <p className="mt-2 line-clamp-2 text-xs leading-relaxed text-[var(--asca-muted)]">{act.description}</p>
                  <button
                    type="button"
                    onClick={() => setSelectedActivity(act)}
                    className="mt-auto inline-flex items-center gap-1 pt-4 text-xs font-medium text-[var(--asca-primary)] hover:underline"
                  >
                    Read report <ArrowRight className="h-3 w-3" />
                  </button>
                </div>
              </article>
            ))}
          </div>
        )}
      </section>

      {/* Announcements */}
      {announcements.length > 0 && (
        <section id="announcements" className="mx-auto max-w-6xl px-4 pb-14 sm:px-6">
          <div className="mb-6 border-b border-[var(--asca-border)] pb-4">
            <h2 className="text-2xl font-semibold">Notices</h2>
          </div>
          <div className="divide-y divide-[var(--asca-border)] overflow-hidden rounded-lg border border-[var(--asca-border)] bg-[var(--asca-surface)]">
            {announcements.map((a) => (
              <div key={a.announcement_id} className="flex flex-col gap-1 p-4 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                <div>
                  <div className="flex items-center gap-2">
                    <span className="rounded border border-[var(--asca-border)] bg-[var(--asca-bg)] px-2 py-0.5 text-[11px] font-medium text-[var(--asca-muted)]">
                      {a.category}
                    </span>
                    <h3 className="text-sm font-semibold">{a.title}</h3>
                  </div>
                  <p className="mt-1 text-xs text-[var(--asca-muted)]">{a.description}</p>
                </div>
                <span className="shrink-0 font-mono text-[11px] text-[var(--asca-muted)]">{a.posted_date}</span>
              </div>
            ))}
          </div>
        </section>
      )}

      {/* Partners & Testimonials */}
      {(partners.length > 0 || testimonials.length > 0) && (
        <section id="partners" className="mx-auto max-w-6xl space-y-12 px-4 pb-14 sm:px-6">
          {partners.length > 0 && (
            <div>
              <div className="mb-6 border-b border-[var(--asca-border)] pb-4">
                <h2 className="text-2xl font-semibold">Industry &amp; Academic Partners</h2>
              </div>
              <div className="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-6">
                {partners.map((p) => (
                  <div key={p.partner_id} className="asca-card flex flex-col items-center justify-center rounded-lg p-3">
                    <div className="flex h-12 w-full items-center justify-center rounded bg-white p-1">
                      <img src={p.logo_url} alt={p.name} className="h-full w-full object-contain" />
                    </div>
                    <p className="mt-2 truncate text-center text-[11px] font-medium">{p.name}</p>
                  </div>
                ))}
              </div>
            </div>
          )}
          {testimonials.length > 0 && (
            <div>
              <div className="mb-6 border-b border-[var(--asca-border)] pb-4">
                <h2 className="text-2xl font-semibold">Alumni Voices</h2>
              </div>
              <div className="grid gap-4 md:grid-cols-3">
                {testimonials.slice(0, 6).map((t) => (
                  <blockquote key={t.testimonial_id} className="asca-card flex flex-col rounded-lg p-5">
                    <p className="text-sm leading-relaxed text-[var(--asca-muted)]">“{t.quote}”</p>
                    <footer className="mt-auto border-t border-[var(--asca-border)] pt-3 text-xs">
                      <p className="font-semibold text-[var(--asca-ink)]">{t.name}</p>
                      <p className="text-[var(--asca-muted)]">{t.role} {t.batch ? `· ${t.batch}` : ''}</p>
                    </footer>
                  </blockquote>
                ))}
              </div>
            </div>
          )}
        </section>
      )}

      {/* Contact */}
      <section id="contact" className="border-t border-[var(--asca-border)] bg-[var(--asca-surface)]">
        <div className="mx-auto grid max-w-6xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-12">
          <div className="space-y-4 lg:col-span-5">
            <h2 className="text-2xl font-semibold">Contact Department</h2>
            <p className="text-sm leading-relaxed text-[var(--asca-muted)]">
              Reach out to the Department of Computer Applications. Inquiries go straight to the console inbox.
            </p>
            <div className="space-y-3 pt-2 text-sm text-[var(--asca-muted)]">
              <div className="flex items-start gap-2.5">
                <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-[var(--asca-ink)]" />
                <span>Government Arts and Science College, Palkulam, Kanyakumari District - 629401.</span>
              </div>
              <div className="flex items-center gap-2.5">
                <Mail className="h-4 w-4 text-[var(--asca-ink)]" />
                <span>gasckk01@gmail.com</span>
              </div>
            </div>
            {socialLinks.length > 0 && (
              <div className="flex flex-wrap gap-2 pt-2">
                {socialLinks.map((l) => (
                  <a
                    key={l.social_id}
                    href={l.url}
                    target="_blank"
                    rel="noreferrer"
                    className="inline-flex items-center gap-1.5 rounded-md border border-[var(--asca-border)] px-3 py-1.5 text-xs font-medium hover:bg-[var(--asca-bg)]"
                  >
                    <Globe className="h-3.5 w-3.5" />
                    {l.platform}
                  </a>
                ))}
              </div>
            )}
          </div>

          <form onSubmit={handleContactSubmit} className="space-y-3.5 lg:col-span-7">
            <div className="grid gap-3.5 sm:grid-cols-2">
              <input
                required
                placeholder="Full name"
                value={contact.name}
                onChange={(e) => setContact({ ...contact, name: e.target.value })}
                className="rounded-md border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3.5 py-2.5 text-sm focus:border-[var(--asca-primary)] focus:bg-[var(--asca-surface)] focus:outline-none"
              />
              <input
                required
                type="email"
                placeholder="Email address"
                value={contact.email}
                onChange={(e) => setContact({ ...contact, email: e.target.value })}
                className="rounded-md border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3.5 py-2.5 text-sm focus:border-[var(--asca-primary)] focus:bg-[var(--asca-surface)] focus:outline-none"
              />
              <input
                placeholder="Mobile number"
                value={contact.mobile}
                onChange={(e) => setContact({ ...contact, mobile: e.target.value })}
                className="rounded-md border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3.5 py-2.5 text-sm focus:border-[var(--asca-primary)] focus:bg-[var(--asca-surface)] focus:outline-none"
              />
              <input
                placeholder="Subject"
                value={contact.subject}
                onChange={(e) => setContact({ ...contact, subject: e.target.value })}
                className="rounded-md border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3.5 py-2.5 text-sm focus:border-[var(--asca-primary)] focus:bg-[var(--asca-surface)] focus:outline-none"
              />
            </div>
            <textarea
              required
              rows={4}
              placeholder="Write your message…"
              value={contact.message}
              onChange={(e) => setContact({ ...contact, message: e.target.value })}
              className="w-full rounded-md border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3.5 py-2.5 text-sm focus:border-[var(--asca-primary)] focus:bg-[var(--asca-surface)] focus:outline-none"
            />
            {contactStatus && (
              <div className={`flex items-center gap-2 rounded-md border px-3 py-2 text-xs font-medium ${contactStatus.ok ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700'}`}>
                {contactStatus.ok && <CheckCircle2 className="h-4 w-4" />}
                {contactStatus.text}
              </div>
            )}
            <button
              type="submit"
              disabled={sending}
              className="asca-btn-gradient inline-flex items-center gap-2 rounded-md px-5 py-2.5 text-sm font-medium disabled:opacity-60"
            >
              <Send className="h-4 w-4" />
              {sending ? 'Sending…' : 'Send message'}
            </button>
          </form>
        </div>
      </section>

      <Footer />

      {/* Activity Report Modal */}
      {selectedActivity && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
          <div className="asca-card max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-lg p-6">
            <div className="mb-4 flex items-start justify-between gap-4 border-b border-[var(--asca-border)] pb-4">
              <div>
                <p className="font-mono text-xs text-[var(--asca-muted)]">{selectedActivity.academic_year}</p>
                <h3 className="mt-1 text-xl font-semibold">{selectedActivity.title}</h3>
              </div>
              <button type="button" onClick={() => setSelectedActivity(null)} className="rounded p-1.5 text-[var(--asca-muted)] hover:bg-[var(--asca-bg)]">
                <X className="h-5 w-5" />
              </button>
            </div>
            <div className="space-y-4">
              {selectedActivity.banner_url && (
                <img src={selectedActivity.banner_url} alt="Banner" className="max-h-72 w-full rounded border border-[var(--asca-border)] bg-[var(--asca-bg)] object-contain p-2" />
              )}
              {selectedActivity.invitation_url && (
                <div>
                  <h4 className="mb-2 text-xs font-semibold uppercase tracking-wide text-[var(--asca-muted)]">Invitation</h4>
                  <img src={selectedActivity.invitation_url} alt="Invitation" className="max-h-80 w-full rounded border border-[var(--asca-border)] bg-[var(--asca-bg)] object-contain p-2" />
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
                  className="asca-btn-gradient inline-flex items-center gap-2 rounded-md px-4 py-2 text-xs font-medium"
                >
                  Open PDF report <ExternalLink className="h-3.5 w-3.5" />
                </a>
              )}
              {Array.isArray(selectedActivity.report_gallery) && selectedActivity.report_gallery.length > 0 && (
                <div>
                  <h4 className="mb-2 text-xs font-semibold uppercase tracking-wide text-[var(--asca-muted)]">Event gallery</h4>
                  <div className="grid grid-cols-2 gap-3 sm:grid-cols-3">
                    {selectedActivity.report_gallery.map((u, idx) => (
                      <img key={idx} src={u} alt={`Event ${idx + 1}`} className="h-32 w-full rounded border border-[var(--asca-border)] object-cover" />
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
