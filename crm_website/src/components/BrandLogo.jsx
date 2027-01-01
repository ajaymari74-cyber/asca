import React from 'react';
import ascaLogo from '../assets/ASCA_logo.png';

export default function BrandLogo({ size = 38, className = '' }) {
  return (
    <div
      style={{ width: size, height: size }}
      className={`flex shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white p-1 ${className}`}
    >
      <img
        src={ascaLogo}
        alt="ASCA — Association of Computer Application"
        className="h-full w-full object-contain"
      />
    </div>
  );
}
