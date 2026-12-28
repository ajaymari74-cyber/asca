'use strict';

// Ultra-fast in-memory micro-cache with instant prefix/full invalidation.
// Ensures CRM updates reflect IMMEDIATELY in the mobile app after any mutation.
class MemoryCache {
  constructor() {
    this.store = new Map();
    this.maxEntries = 300;
  }

  get(key) {
    const entry = this.store.get(key);
    if (!entry) return null;
    if (Date.now() > entry.expiresAt) {
      this.store.delete(key);
      return null;
    }
    return entry.value;
  }

  set(key, value, ttlMs = 30000) {
    if (this.store.size >= this.maxEntries) {
      const oldestKey = this.store.keys().next().value;
      if (oldestKey) this.store.delete(oldestKey);
    }
    this.store.set(key, { value, expiresAt: Date.now() + ttlMs });
  }

  invalidate(prefixes = []) {
    if (!prefixes || prefixes.length === 0) {
      this.store.clear();
      return;
    }
    for (const key of Array.from(this.store.keys())) {
      if (prefixes.some((p) => key.startsWith(p))) {
        this.store.delete(key);
      }
    }
  }

  stats() {
    return { entries: this.store.size, maxEntries: this.maxEntries };
  }
}

module.exports = new MemoryCache();
