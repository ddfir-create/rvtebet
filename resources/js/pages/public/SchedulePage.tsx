import React from 'react';
import { CalendarOff, Clock } from 'lucide-react';
import { useAuth } from '../../context/AuthContext';
import { formatDate, formatTime } from '../../lib/api';

export function SchedulePage() {
    const { siteInfo } = useAuth();

    return (
        <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
            <div>
                <h1 className="text-2xl sm:text-3xl font-extrabold text-slate-900">Jadwal Operasional & Hari Libur</h1>
                <p className="text-slate-600 text-sm mt-1">
                    Informasi jam buka, jam istirahat, serta jadwal libur klinik Rumah Vaksinasi Tebet Jakarta Selatan.
                </p>
            </div>

            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <div className="px-6 py-4 border-b border-slate-200 flex items-center gap-2 bg-slate-50">
                    <Clock className="h-5 w-5 text-teal-600" />
                    <h2 className="font-bold text-slate-900">Jam Kerja Klinik</h2>
                </div>
                <div className="divide-y divide-slate-100">
                    {siteInfo?.working_times?.map((wt) => (
                        <div key={wt.id} className="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <span className="font-bold text-slate-900">{wt.day}</span>
                            {wt.is_active ? (
                                <div className="flex flex-wrap items-center gap-3 text-sm">
                                    <span className="px-3 py-1 rounded-lg bg-teal-50 text-teal-800 font-medium">
                                        Buka: {formatTime(wt.open)} – {formatTime(wt.closed)}
                                    </span>
                                    {wt.break_start && wt.break_finish ? (
                                        <span className="px-3 py-1 rounded-lg bg-amber-50 text-amber-800 font-medium">
                                            Istirahat: {formatTime(wt.break_start)} – {formatTime(wt.break_finish)}
                                        </span>
                                    ) : (
                                        <span className="px-3 py-1 rounded-lg bg-slate-100 text-slate-600 font-medium">
                                            Tanpa Istirahat
                                        </span>
                                    )}
                                </div>
                            ) : (
                                <span className="px-3 py-1 rounded-lg bg-rose-50 text-rose-700 text-sm font-semibold w-fit">
                                    Tutup
                                </span>
                            )}
                        </div>
                    ))}
                </div>
            </div>

            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <div className="px-6 py-4 border-b border-slate-200 flex items-center gap-2 bg-slate-50">
                    <CalendarOff className="h-5 w-5 text-rose-600" />
                    <h2 className="font-bold text-slate-900">Hari Libur Klinik Mendatang</h2>
                </div>
                {siteInfo?.holidays && siteInfo.holidays.length > 0 ? (
                    <div className="divide-y divide-slate-100">
                        {siteInfo.holidays.map((h) => (
                            <div key={h.id} className="px-6 py-4 flex items-center justify-between">
                                <span className="font-semibold text-slate-900">{formatDate(h.holiday)}</span>
                                <span className="text-sm text-slate-600">{h.information || 'Klinik Tutup'}</span>
                            </div>
                        ))}
                    </div>
                ) : (
                    <div className="px-6 py-8 text-center text-sm text-slate-500">
                        Belum ada jadwal hari libur klinik mendatang.
                    </div>
                )}
            </div>
        </div>
    );
}
