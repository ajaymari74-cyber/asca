import React, { useEffect, useRef, useState } from 'react';
import { CheckCircle2, FolderOpen, Image as ImageIcon, Loader2, Trash2, UploadCloud } from 'lucide-react';
import { mediaApi } from '../lib/mediaApi';

/**
 * Reusable Image / Media / PDF field with:
 * - Instant local preview on file select (zero delay!)
 * - Direct Re-upload to Hostinger public_html/uploads/<folder>/
 * - Cache-busted live server URL so re-uploading the same filename always updates immediately
 * - Browse Media Manager modal picker
 * - Clean React error fallback (never hides <img> permanently via inline display:none)
 */
export default function MediaPickerField({
  label,
  value = '',
  onChange,
  folder = 'general',
  accept = 'image/*,video/mp4,application/pdf',
  required = false,
  onBrowse,
}) {
  const inputRef = useRef(null);
  const [uploading, setUploading] = useState(false);
  const [status, setStatus] = useState(null); // { ok, text }
  const [localPreview, setLocalPreview] = useState('');
  const [cacheBust, setCacheBust] = useState(() => Date.now());
  const [imgError, setImgError] = useState(false);

  // Reset broken-image flag whenever value or cacheBust changes
  useEffect(() => {
    setImgError(false);
  }, [value, cacheBust]);

  // Clean up object URL on unmount or replacement
  useEffect(() => {
    return () => {
      if (localPreview) URL.revokeObjectURL(localPreview);
    };
  }, [localPreview]);

  const cleanVal = String(value || '').trim();
  const isVideo = /\.(mp4|webm)(\?|$)/i.test(cleanVal);
  const isPdf = /\.pdf(\?|$)/i.test(cleanVal);
  const isImage = Boolean(localPreview) || (Boolean(cleanVal) && !isVideo && !isPdf);

  function resolvePreviewSrc() {
    if (localPreview) return localPreview;
    if (!cleanVal) return '';
    const base = /^https?:\/\//i.test(cleanVal)
      ? cleanVal
      : `/${cleanVal.replace(/^\/+/, '')}`;
    const sep = base.includes('?') ? '&' : '?';
    return `${base}${sep}v=${cacheBust}`;
  }

  async function handleFileSelect(e) {
    const files = e.target.files;
    if (!files?.length) return;
    const file = files[0];

    // Show instant local preview while uploading
    if (file.type?.startsWith('image/')) {
      if (localPreview) URL.revokeObjectURL(localPreview);
      setLocalPreview(URL.createObjectURL(file));
      setImgError(false);
    }

    setUploading(true);
    setStatus(null);
    const res = await mediaApi.upload(files, { folder, overwrite: true });
    setUploading(false);
    e.target.value = '';

    if (res.ok && res.data?.uploaded?.length > 0) {
      const f = res.data.uploaded[0];
      // Prefer full URL from media_api.php so both CRM & Flutter App work on ANY domain
      const finalUrl = f.url || f.relativeUrl;
      onChange(finalUrl);
      setCacheBust(Date.now());
      setImgError(false);
      setStatus({
        ok: true,
        text: `Uploaded "${f.name}" — click "Update & Sync" below to save to database.`,
      });
    } else {
      setStatus({
        ok: false,
        text: res.message || 'Upload failed. Ensure media_api.php is uploaded to Hostinger public_html/.',
      });
    }
  }

  const previewSrc = resolvePreviewSrc();

  return (
    <div className="space-y-2">
      <label className="block text-xs font-semibold text-[var(--asca-muted)]">
        {label} {required && <span className="text-rose-500">*</span>}
      </label>

      <div className="flex flex-wrap gap-2">
        <input
          type="text"
          required={required}
          value={value ?? ''}
          onChange={(e) => {
            if (localPreview) {
              URL.revokeObjectURL(localPreview);
              setLocalPreview('');
            }
            setCacheBust(Date.now());
            onChange(e.target.value);
          }}
          placeholder={`uploads/${folder}/filename.png or https://...`}
          className="min-w-[180px] flex-1 rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3 py-2 text-xs text-[var(--asca-ink)] focus:border-[var(--asca-primary)] focus:outline-none"
        />

        <input
          ref={inputRef}
          type="file"
          accept={accept}
          onChange={handleFileSelect}
          className="hidden"
        />

        <button
          type="button"
          onClick={() => inputRef.current?.click()}
          disabled={uploading}
          className="inline-flex items-center gap-1.5 rounded-xl border border-[var(--asca-primary)]/40 bg-[var(--asca-surface-2)] px-3 py-2 text-xs font-semibold text-[var(--asca-primary)] transition hover:bg-[var(--asca-primary)] hover:text-white disabled:opacity-60"
        >
          {uploading ? <Loader2 className="h-3.5 w-3.5 animate-spin" /> : <UploadCloud className="h-3.5 w-3.5" />}
          {cleanVal ? 'Re-upload' : 'Upload'}
        </button>

        {onBrowse && (
          <button
            type="button"
            onClick={() =>
              onBrowse(folder, (picked) => {
                if (localPreview) {
                  URL.revokeObjectURL(localPreview);
                  setLocalPreview('');
                }
                setCacheBust(Date.now());
                onChange(picked);
                setStatus({ ok: true, text: 'Selected! Click "Update & Sync" below to save.' });
              })
            }
            className="inline-flex items-center gap-1.5 rounded-xl border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3 py-2 text-xs font-semibold text-[var(--asca-ink)] transition hover:border-[var(--asca-primary)]"
          >
            <FolderOpen className="h-3.5 w-3.5" />
            Browse
          </button>
        )}

        {(cleanVal || localPreview) && (
          <button
            type="button"
            onClick={() => {
              if (localPreview) {
                URL.revokeObjectURL(localPreview);
                setLocalPreview('');
              }
              setStatus(null);
              onChange('');
            }}
            title="Clear URL"
            className="inline-flex items-center justify-center rounded-xl border border-[var(--asca-border)] px-2.5 py-2 text-rose-500 hover:bg-rose-500/10"
          >
            <Trash2 className="h-3.5 w-3.5" />
          </button>
        )}
      </div>

      {status && (
        <p
          className={`flex items-center gap-1.5 text-[11px] font-medium ${
            status.ok ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-500'
          }`}
        >
          {status.ok && <CheckCircle2 className="h-3.5 w-3.5 shrink-0" />}
          <span>{status.text}</span>
        </p>
      )}

      {isImage && (
        <div className="flex items-center gap-3">
          <div className="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-[var(--asca-border)] bg-white p-1.5 shadow-sm">
            {!imgError && previewSrc ? (
              <img
                key={previewSrc}
                src={previewSrc}
                alt="Preview"
                className="h-full w-full object-contain"
                onError={() => setImgError(true)}
              />
            ) : (
              <div className="flex flex-col items-center justify-center text-center text-[10px] text-slate-500">
                <ImageIcon className="mb-1 h-5 w-5 text-slate-400" />
                No preview
              </div>
            )}
          </div>
          {imgError && !localPreview && (
            <p className="text-[11px] leading-snug text-[var(--asca-muted)]">
              Image file not found at this URL yet. Click <strong>Re-upload</strong> to upload it directly to Hostinger.
            </p>
          )}
        </div>
      )}

      {!cleanVal && !localPreview && (
        <div className="inline-flex items-center gap-1.5 text-[11px] text-[var(--asca-muted)]">
          <ImageIcon className="h-3.5 w-3.5" /> Saved permanently to Hostinger <code>uploads/{folder}/</code>
        </div>
      )}
    </div>
  );
}
