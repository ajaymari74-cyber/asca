import React from 'react';
import ascaLogo from '../assets/ASCA_logo.png';

export default function BrandLogo({ size = 44, className = '' }) {
  return (
    <div
      style={{ width: size, height: size }}
      className={`flex shrink-0 items-center justify-center rounded-2xl bg-white p-1.5 shadow-sm ring-1 ring-slate-200/80 ${className}`}
    >
      <img
        src={ascaLogo}
        alt="ASCA — Association of Computer Application"
        className="h-full w-full object-contain"
      />
    </div>
  );
}
