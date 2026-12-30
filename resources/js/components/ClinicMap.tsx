import React from 'react';
import { ExternalLink, MapPin, Navigation } from 'lucide-react';

export const CLINIC_LAT = -6.2389404;
export const CLINIC_LNG = 106.8482028;
const CLINIC_MAP_QUERY = encodeURIComponent(
    'Gokskin Fried Chicken & Coffee Tebet, Jl. Tebet Barat Dalam Raya IX No.52, Tebet Barat, Jakarta Selatan'
);
export const CLINIC_MAPS_EMBED_URL = `https://maps.google.com/maps?q=${CLINIC_MAP_QUERY}&z=19&output=embed`;
export const CLINIC_MAPS_DIRECTIONS_URL = `https://www.google.com/maps/dir/?api=1&destination=${CLINIC_MAP_QUERY}`;
export const CLINIC_MAPS_VIEW_URL = 'https://maps.app.goo.gl/dSHXGDFC3SLZSbXC9';

interface ClinicMapProps {
    address?: string;
    heightClass?: string;
    className?: string;
}

export function ClinicMap({ address, heightClass = 'h-72 sm:h-80', className = '' }: ClinicMapProps) {
    return (
        <div className={`bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm ${className}`}>
            <div className="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div className="flex items-start gap-2.5">
                    <MapPin className="h-5 w-5 text-teal-600 shrink-0 mt-0.5" />
                    <div>
                        <h3 className="font-bold text-slate-900 text-sm sm:text-base">
                            Lokasi Klinik (Google Maps)
                        </h3>
                        {address && <p className="text-xs sm:text-sm text-slate-600 mt-0.5">{address}</p>}
                        <p className="text-xs font-medium text-teal-700 mt-1">
                            Patokan: Satu gedung dengan Gokskin Fried Chicken &amp; Coffee Tebet (Klinik RV Tebet di Lantai 2)
                        </p>
                    </div>
                </div>
                <div className="flex flex-wrap items-center gap-2 shrink-0">
                    <a
                        href={CLINIC_MAPS_DIRECTIONS_URL}
                        target="_blank"
                        rel="noopener noreferrer"
                        className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-teal-600 text-white text-xs sm:text-sm font-semibold hover:bg-teal-700 transition shadow-sm"
                    >
                        <Navigation className="h-4 w-4" />
                        Buka Rute di Google Maps
                    </a>
                    <a
                        href={CLINIC_MAPS_VIEW_URL}
                        target="_blank"
                        rel="noopener noreferrer"
                        className="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-slate-700 text-xs sm:text-sm font-medium hover:bg-slate-50 transition"
                    >
                        <ExternalLink className="h-3.5 w-3.5" />
                        Lihat Peta
                    </a>
                </div>
            </div>
            <div className={`w-full bg-slate-100 ${heightClass}`}>
                <iframe
                    title="Lokasi Rumah Vaksinasi Tebet Jakarta Selatan"
                    src={CLINIC_MAPS_EMBED_URL}
                    className="w-full h-full border-0"
                    loading="lazy"
                    referrerPolicy="no-referrer-when-downgrade"
                    allowFullScreen
                />
            </div>
        </div>
    );
}
