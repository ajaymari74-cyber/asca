import React, { useEffect, useMemo, useRef, useState } from 'react';
import {
  AlertCircle,
  CheckCircle2,
  ChevronRight,
  Copy,
  ExternalLink,
  FileText,
  Film,
  Folder,
  FolderPlus,
  FolderUp,
  Grid,
  HardDrive,
  Home,
  Image as ImageIcon,
  List,
  Loader2,
  Pencil,
  RefreshCw,
  Search,
  Trash2,
  UploadCloud,
  X,
} from 'lucide-react';
import { formatBytes, mediaApi } from '../lib/mediaApi';

const QUICK_FOLDERS = [
  'committees',
  'partners',
  'testimonials',
  'chief_guests',
  'members',
  'logos',
  'videos',
  'gallery/2021-2022',
  'gallery/2022-2023',
  'gallery/2023-2024',
  'gallery/2024-2025',
  '2025-2026/activities/banners',
  '2025-2026/activities/invitations',
  '2025-2026/activities/gallery',
];

export default function FileManager({ initialPath = '', pickerMode = false, onSelectFile, onClose }) {
  const [path, setPath] = useState(initialPath);
  const [folders, setFolders] = useState([]);
  const [files, setFiles] = useState([]);
  const [stats, setStats] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [view, setView] = useState('grid');
  const [search, setSearch] = useState('');
  const [dragging, setDragging] = useState(false);
  const [uploading, setUploading] = useState(false);
  const [toast, setToast] = useState(null);
  const [preview, setPreview] = useState(null);
  const [mkdirOpen, setMkdirOpen] = useState(false);
  const [newFolderName, setNewFolderName] = useState('');

  const multiInputRef = useRef(null);
  const folderInputRef = useRef(null);

  const notify = (text, kind = 'success') => {
    setToast({ text, kind });
    setTimeout(() => setToast(null), 4000);
  };

  async function load(targetPath = path) {
    setLoading(true);
    setError('');
    const res = await mediaApi.list(targetPath);
    setLoading(false);
    if (res.ok && res.data) {
      setPath(res.data.currentPath || '');
      setFolders(res.data.folders || []);
      setFiles(res.data.files || []);
      setStats(res.data.stats || null);
    } else {
      setError(res.message);
    }
  }

  useEffect(() => {
    load(initialPath);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [initialPath]);

  const crumbs = path ? path.split('/').filter(Boolean) : [];

  const filteredFolders = useMemo(() => {
    const q = search.trim().toLowerCase();
    return q ? folders.filter((f) => f.name.toLowerCase().includes(q)) : folders;
  }, [folders, search]);

  const filteredFiles = useMemo(() => {
    const q = search.trim().toLowerCase();
    return q ? files.filter((f) => f.name.toLowerCase().includes(q)) : files;
  }, [files, search]);

  async function handleUpload(fileList) {
    if (!fileList?.length) return;
    setUploading(true);
    const res = await mediaApi.upload(fileList, { folder: path, overwrite: true });
    setUploading(false);
    if (res.ok) {
      notify(res.message || 'Uploaded successfully!');
      load(path);
    } else {
      notify(res.message || 'Upload failed.', 'error');
    }
  }

  async function handleMkdir(e) {
    e.preventDefault();
    if (!newFolderName.trim()) return;
    const res = await mediaApi.mkdir(path, newFolderName.trim());
    if (res.ok) {
      setMkdirOpen(false);
      setNewFolderName('');
      notify('Folder created.');
      load(path);
    } else {
      notify(res.message || 'Could not create folder.', 'error');
    }
  }

  async function handleRename(item) {
    const next = window.prompt('Enter new name:', item.name);
    if (!next || next === item.name) return;
    const res = await mediaApi.rename(item.path, next.trim());
    if (res.ok) {
      notify('Renamed successfully.');
      load(path);
    } else {
      notify(res.message || 'Rename failed.', 'error');
    }
  }

  async function handleDelete(item) {
    if (!window.confirm(`Delete "${item.name}"? This cannot be undone.`)) return;
    const res = await mediaApi.remove(item.path);
    if (res.ok) {
      notify('Deleted successfully.');
      load(path);
    } else {
      notify(res.message || 'Delete failed.', 'error');
    }
  }

  function copyUrl(file) {
    navigator.clipboard?.writeText(file.relativeUrl);
    notify(`Copied path: ${file.relativeUrl}`);
  }

  return (
    <div className="animate-fade-up space-y-5">
      {/* Header */}
      <div className="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h1 className="font-display text-2xl font-bold text-[var(--asca-ink)]">
            {pickerMode ? 'Select Media File' : 'File & Media Manager'}
          </h1>
          <p className="text-sm text-[var(--asca-muted)]">
            Hostinger-style durable manager for folders, bulk uploads, and image re-uploads
          </p>
        </div>

        <div className="flex flex-wrap items-center gap-2">
          <input
            ref={multiInputRef}
            type="file"
            multiple
            accept="image/*,video/mp4,video/webm,application/pdf,.json"
            onChange={(e) => {
              handleUpload(e.target.files);
              e.target.value = '';
            }}
            className="hidden"
          />
          <input
            ref={folderInputRef}
            type="file"
            multiple
            webkitdirectory=""
            directory=""
            onChange={(e) => {
              handleUpload(e.target.files);
              e.target.value = '';
            }}
            className="hidden"
          />

          <button
            type="button"
            onClick={() => setMkdirOpen(true)}
            className="inline-flex items-center gap-1.5 rounded-xl border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3 py-2 text-xs font-semibold hover:border-[var(--asca-primary)]"
          >
            <FolderPlus className="h-4 w-4 text-amber-500" /> New Folder
          </button>

          <button
            type="button"
            onClick={() => folderInputRef.current?.click()}
            disabled={uploading}
            className="inline-flex items-center gap-1.5 rounded-xl border border-[var(--asca-border)] bg-[var(--asca-surface)] px-3 py-2 text-xs font-semibold hover:border-[var(--asca-primary)] disabled:opacity-50"
          >
            <FolderUp className="h-4 w-4 text-cyan-500" /> Upload Folder
          </button>

          <button
            type="button"
            onClick={() => multiInputRef.current?.click()}
            disabled={uploading}
            className="asca-btn-gradient inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold shadow-md disabled:opacity-50"
          >
            {uploading ? <Loader2 className="h-4 w-4 animate-spin" /> : <UploadCloud className="h-4 w-4" />}
            {uploading ? 'Uploading...' : 'Bulk Upload Files'}
          </button>

          {pickerMode && onClose && (
            <button type="button" onClick={onClose} className="rounded-xl p-2 text-[var(--asca-muted)] hover:bg-[var(--asca-bg)]">
              <X className="h-5 w-5" />
            </button>
          )}
        </div>
      </div>

      {/* Storage Stats + Quick Jump */}
      {stats && (
        <div className="flex flex-wrap items-center gap-3 text-xs">
          <span className="inline-flex items-center gap-1.5 rounded-xl bg-[var(--asca-surface)] px-3 py-1.5 ring-1 ring-[var(--asca-border)]">
            <HardDrive className="h-3.5 w-3.5 text-indigo-500" />
            <strong>{formatBytes(stats.bytes)}</strong> used
          </span>
          <span className="inline-flex items-center gap-1.5 rounded-xl bg-[var(--asca-surface)] px-3 py-1.5 ring-1 ring-[var(--asca-border)]">
            <Folder className="h-3.5 w-3.5 text-amber-500" />
            {stats.folders} folders
          </span>
          <span className="inline-flex items-center gap-1.5 rounded-xl bg-[var(--asca-surface)] px-3 py-1.5 ring-1 ring-[var(--asca-border)]">
            <ImageIcon className="h-3.5 w-3.5 text-emerald-500" />
            {stats.files} files
          </span>
        </div>
      )}

      {/* Quick Preset Folders (matches removed_local_assets!) */}
      <div className="flex flex-wrap gap-1.5">
        {QUICK_FOLDERS.map((qf) => (
          <button
            key={qf}
            type="button"
            onClick={() => load(qf)}
            className={`rounded-lg border px-2.5 py-1 text-[11px] font-semibold transition ${
              path === qf
                ? 'border-[var(--asca-primary)] bg-[var(--asca-surface-2)] text-[var(--asca-primary)]'
                : 'border-[var(--asca-border)] bg-[var(--asca-surface)] text-[var(--asca-muted)] hover:text-[var(--asca-ink)]'
            }`}
          >
            /{qf}
          </button>
        ))}
      </div>

      {toast && (
        <div
          className={`flex items-center gap-2 rounded-xl border px-4 py-2.5 text-xs font-semibold ${
            toast.kind === 'error'
              ? 'border-rose-500/30 bg-rose-500/10 text-rose-500'
              : 'border-emerald-500/30 bg-emerald-500/10 text-emerald-500'
          }`}
        >
          {toast.kind === 'error' ? <AlertCircle className="h-4 w-4" /> : <CheckCircle2 className="h-4 w-4" />}
          {toast.text}
        </div>
      )}

      {/* Main Card with Drag & Drop */}
      <div
        onDragOver={(e) => {
          e.preventDefault();
          setDragging(true);
        }}
        onDragLeave={() => setDragging(false)}
        onDrop={(e) => {
          e.preventDefault();
          setDragging(false);
          handleUpload(e.dataTransfer.files);
        }}
        className={`asca-card overflow-hidden rounded-2xl transition ${
          dragging ? 'ring-2 ring-[var(--asca-primary)]' : ''
        }`}
      >
        {/* Toolbar */}
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-[var(--asca-border)] px-4 py-3">
          {/* Breadcrumbs */}
          <div className="flex flex-wrap items-center gap-1 text-xs font-semibold">
            <button
              type="button"
              onClick={() => load('')}
              className="inline-flex items-center gap-1 rounded-lg px-2 py-1 text-[var(--asca-primary)] hover:bg-[var(--asca-surface-2)]"
            >
              <Home className="h-3.5 w-3.5" /> uploads
            </button>
            {crumbs.map((c, idx) => {
              const target = crumbs.slice(0, idx + 1).join('/');
              return (
                <React.Fragment key={target}>
                  <ChevronRight className="h-3.5 w-3.5 text-[var(--asca-muted)]" />
                  <button
                    type="button"
                    onClick={() => load(target)}
                    className="rounded-lg px-2 py-1 text-[var(--asca-ink)] hover:bg-[var(--asca-surface-2)]"
                  >
                    {c}
                  </button>
                </React.Fragment>
              );
            })}
          </div>

          <div className="flex items-center gap-2">
            <div className="relative">
              <Search className="pointer-events-none absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[var(--asca-muted)]" />
              <input
                type="search"
                value={search}
                onChange={(e) => setSearch(e.target.value)}
                placeholder="Filter files..."
                className="w-44 rounded-lg border border-[var(--asca-border)] bg-[var(--asca-bg)] py-1.5 pl-8 pr-2.5 text-xs focus:border-[var(--asca-primary)] focus:outline-none"
              />
            </div>
            <button
              type="button"
              onClick={() => setView(view === 'grid' ? 'list' : 'grid')}
              title="Toggle view"
              className="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[var(--asca-border)]"
            >
              {view === 'grid' ? <List className="h-3.5 w-3.5" /> : <Grid className="h-3.5 w-3.5" />}
            </button>
            <button
              type="button"
              onClick={() => load(path)}
              title="Refresh"
              className="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[var(--asca-border)]"
            >
              <RefreshCw className={`h-3.5 w-3.5 ${loading ? 'animate-spin' : ''}`} />
            </button>
          </div>
        </div>

        {/* Content */}
        <div className="p-4">
          {loading ? (
            <div className="flex items-center justify-center py-16 text-sm text-[var(--asca-muted)]">
              <Loader2 className="mr-2 h-4 w-4 animate-spin text-[var(--asca-primary)]" />
              Loading uploads/{path}...
            </div>
          ) : error ? (
            <div className="flex flex-col items-center gap-3 py-12 text-center">
              <AlertCircle className="h-9 w-9 text-amber-500" />
              <p className="max-w-lg text-sm font-semibold">{error}</p>
              <p className="max-w-lg text-xs text-[var(--asca-muted)]">
                Upload <code>crm_website/dist/</code> (which includes <code>media_api.php</code>) to your Hostinger <code>public_html/</code> folder. All uploads will persist permanently on Hostinger disk.
              </p>
            </div>
          ) : filteredFolders.length === 0 && filteredFiles.length === 0 ? (
            <div
              onClick={() => multiInputRef.current?.click()}
              className="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[var(--asca-border)] py-16 text-center transition hover:border-[var(--asca-primary)]"
            >
              <UploadCloud className="mb-3 h-10 w-10 text-[var(--asca-primary)]" />
              <p className="text-sm font-semibold">This folder is empty</p>
              <p className="mt-1 text-xs text-[var(--asca-muted)]">
                Drag &amp; drop images/videos here, or click to select multiple files or an entire folder.
              </p>
            </div>
          ) : view === 'grid' ? (
            <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6">
              {filteredFolders.map((f) => (
                <div
                  key={f.path}
                  className="group flex flex-col items-center rounded-2xl border border-[var(--asca-border)] bg-[var(--asca-bg)] p-3 text-center transition hover:border-[var(--asca-primary)]"
                >
                  <button
                    type="button"
                    onClick={() => load(f.path)}
                    className="flex w-full flex-col items-center"
                  >
                    <Folder className="mb-2 h-11 w-11 text-amber-500" />
                    <p className="w-full truncate text-xs font-semibold">{f.name}</p>
                    <p className="text-[10px] text-[var(--asca-muted)]">{f.items} items</p>
                  </button>
                  <div className="mt-2 flex gap-1 opacity-0 transition group-hover:opacity-100">
                    <button type="button" onClick={() => handleRename(f)} className="rounded p-1 hover:bg-[var(--asca-surface)]"><Pencil className="h-3 w-3" /></button>
                    <button type="button" onClick={() => handleDelete(f)} className="rounded p-1 text-rose-500 hover:bg-rose-500/10"><Trash2 className="h-3 w-3" /></button>
                  </div>
                </div>
              ))}

              {filteredFiles.map((file) => (
                <div
                  key={file.path}
                  className="group flex flex-col overflow-hidden rounded-2xl border border-[var(--asca-border)] bg-[var(--asca-bg)] transition hover:border-[var(--asca-primary)]"
                >
                  <button
                    type="button"
                    onClick={() => (pickerMode && onSelectFile ? onSelectFile(file.url || file.relativeUrl) : setPreview(file))}
                    className="flex h-28 w-full items-center justify-center bg-white/95 p-1"
                  >
                    {file.kind === 'image' ? (
                      <img src={file.url} alt={file.name} loading="lazy" className="h-full w-full object-contain" />
                    ) : file.kind === 'video' ? (
                      <Film className="h-10 w-10 text-violet-500" />
                    ) : (
                      <FileText className="h-10 w-10 text-indigo-500" />
                    )}
                  </button>
                  <div className="flex-1 p-2.5">
                    <p className="truncate text-xs font-semibold" title={file.name}>{file.name}</p>
                    <p className="text-[10px] text-[var(--asca-muted)]">{formatBytes(file.size)}</p>
                    <div className="mt-2 flex items-center justify-between gap-1">
                      {pickerMode && onSelectFile ? (
                        <button
                          type="button"
                          onClick={() => onSelectFile(file.url || file.relativeUrl)}
                          className="w-full rounded-lg bg-[var(--asca-primary)] py-1 text-[10px] font-semibold text-white"
                        >
                          Use File
                        </button>
                      ) : (
                        <>
                          <button type="button" onClick={() => copyUrl(file)} title="Copy path" className="rounded p-1 hover:bg-[var(--asca-surface)]"><Copy className="h-3.5 w-3.5" /></button>
                          <button type="button" onClick={() => handleRename(file)} title="Rename" className="rounded p-1 hover:bg-[var(--asca-surface)]"><Pencil className="h-3.5 w-3.5" /></button>
                          <button type="button" onClick={() => handleDelete(file)} title="Delete" className="rounded p-1 text-rose-500 hover:bg-rose-500/10"><Trash2 className="h-3.5 w-3.5" /></button>
                        </>
                      )}
                    </div>
                  </div>
                </div>
              ))}
            </div>
          ) : (
            <table className="w-full text-left text-xs">
              <thead>
                <tr className="border-b border-[var(--asca-border)] text-[var(--asca-muted)]">
                  <th className="py-2 pr-3">Name</th>
                  <th className="py-2 pr-3">Size</th>
                  <th className="py-2 text-right">Actions</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-[var(--asca-border)]">
                {filteredFolders.map((f) => (
                  <tr key={f.path}>
                    <td className="py-2 pr-3">
                      <button type="button" onClick={() => load(f.path)} className="inline-flex items-center gap-2 font-semibold hover:text-[var(--asca-primary)]">
                        <Folder className="h-4 w-4 text-amber-500" /> {f.name}
                      </button>
                    </td>
                    <td className="py-2 pr-3 text-[var(--asca-muted)]">{f.items} items</td>
                    <td className="py-2 text-right">
                      <button type="button" onClick={() => handleRename(f)} className="p-1"><Pencil className="h-3.5 w-3.5" /></button>
                      <button type="button" onClick={() => handleDelete(f)} className="p-1 text-rose-500"><Trash2 className="h-3.5 w-3.5" /></button>
                    </td>
                  </tr>
                ))}
                {filteredFiles.map((file) => (
                  <tr key={file.path}>
                    <td className="py-2 pr-3">
                      <button
                        type="button"
                        onClick={() => (pickerMode && onSelectFile ? onSelectFile(file.url || file.relativeUrl) : setPreview(file))}
                        className="inline-flex items-center gap-2 font-medium hover:text-[var(--asca-primary)]"
                      >
                        {file.kind === 'image' ? <ImageIcon className="h-4 w-4 text-emerald-500" /> : file.kind === 'video' ? <Film className="h-4 w-4 text-violet-500" /> : <FileText className="h-4 w-4 text-indigo-500" />}
                        {file.name}
                      </button>
                    </td>
                    <td className="py-2 pr-3 text-[var(--asca-muted)]">{formatBytes(file.size)}</td>
                    <td className="py-2 text-right">
                      {pickerMode && onSelectFile ? (
                        <button type="button" onClick={() => onSelectFile(file.url || file.relativeUrl)} className="rounded bg-[var(--asca-primary)] px-2.5 py-1 font-semibold text-white">Select</button>
                      ) : (
                        <>
                          <button type="button" onClick={() => copyUrl(file)} className="p-1"><Copy className="h-3.5 w-3.5" /></button>
                          <button type="button" onClick={() => handleRename(file)} className="p-1"><Pencil className="h-3.5 w-3.5" /></button>
                          <button type="button" onClick={() => handleDelete(file)} className="p-1 text-rose-500"><Trash2 className="h-3.5 w-3.5" /></button>
                        </>
                      )}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          )}
        </div>
      </div>

      {/* Create Folder Modal */}
      {mkdirOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
          <form onSubmit={handleMkdir} className="asca-card w-full max-w-sm space-y-4 rounded-2xl p-5">
            <h3 className="font-display text-base font-bold">Create New Folder</h3>
            <p className="text-xs text-[var(--asca-muted)]">Inside: <code>uploads/{path}</code></p>
            <input
              autoFocus
              required
              placeholder="e.g. 2026-2027/activities/banners"
              value={newFolderName}
              onChange={(e) => setNewFolderName(e.target.value)}
              className="w-full rounded-xl border border-[var(--asca-border)] bg-[var(--asca-bg)] px-3 py-2 text-sm focus:border-[var(--asca-primary)] focus:outline-none"
            />
            <div className="flex justify-end gap-2">
              <button type="button" onClick={() => setMkdirOpen(false)} className="rounded-xl border border-[var(--asca-border)] px-3.5 py-2 text-xs font-semibold">Cancel</button>
              <button type="submit" className="asca-btn-gradient rounded-xl px-4 py-2 text-xs font-semibold">Create</button>
            </div>
          </form>
        </div>
      )}

      {/* Preview Modal */}
      {preview && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm">
          <div className="asca-card max-h-[90vh] w-full max-w-3xl space-y-3 overflow-y-auto rounded-3xl p-5">
            <div className="flex items-center justify-between gap-3">
              <p className="truncate font-display text-base font-bold">{preview.name}</p>
              <button type="button" onClick={() => setPreview(null)} className="rounded-xl p-1.5 hover:bg-[var(--asca-bg)]"><X className="h-5 w-5" /></button>
            </div>
            <div className="flex min-h-[260px] items-center justify-center rounded-2xl bg-[var(--asca-bg)] p-3">
              {preview.kind === 'image' ? (
                <img src={preview.url} alt={preview.name} className="max-h-[60vh] w-auto object-contain" />
              ) : preview.kind === 'video' ? (
                <video src={preview.url} controls className="max-h-[60vh] w-full rounded-xl" />
              ) : (
                <a href={preview.url} target="_blank" rel="noreferrer" className="asca-btn-gradient inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold">
                  Open File <ExternalLink className="h-4 w-4" />
                </a>
              )}
            </div>
            <div className="flex flex-wrap items-center justify-between gap-2 text-xs">
              <code className="rounded bg-[var(--asca-bg)] px-2.5 py-1">{preview.relativeUrl}</code>
              <button type="button" onClick={() => copyUrl(preview)} className="inline-flex items-center gap-1 rounded-lg bg-[var(--asca-surface-2)] px-3 py-1.5 font-semibold text-[var(--asca-primary)]">
                <Copy className="h-3.5 w-3.5" /> Copy Path
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
