import React, { useEffect, useState } from 'react';
import { Save } from 'lucide-react';
import { toast } from 'sonner';
import { api } from '../../lib/api';
import { useAuth } from '../../context/AuthContext';
import type { WorkingTime } from '../../types';

export function AdminSchedulePage() {
    const { refreshSiteInfo } = useAuth();
    const [workingTimes, setWorkingTimes] = useState<WorkingTime[]>([]);
    const [duration, setDuration] = useState<number>(7);

    const load = async () => {
        const [wtRes, durRes] = await Promise.all([
            api.get('/admin/working-times'),
            api.get('/admin/service-duration'),
        ]);
        setWorkingTimes(wtRes.data.working_times);
        if (durRes.data.service_duration) {
            setDuration(durRes.data.service_duration.duration);
        }
    };

    useEffect(() => {
        load();
    }, []);

    const handleTimeChange = (id: number, field: keyof WorkingTime, value: string | boolean | null) => {
        setWorkingTimes((prev) =>
            prev.map((wt) => (wt.id === id ? { ...wt, [field]: value } : wt))
        );
    };

    const saveWorkingTime = async (wt: WorkingTime) => {
        try {
            const res = await api.put(`/admin/working-times/${wt.id}`, {
                is_active: wt.is_active,
                open: wt.open.slice(0, 5),
                closed: wt.closed.slice(0, 5),
                break_start: wt.break_start ? wt.break_start.slice(0, 5) : null,
                break_finish: wt.break_finish ? wt.break_finish.slice(0, 5) : null,
            });
            await refreshSiteInfo();
            toast.success(res.data.message);
        } catch {
            toast.error('Gagal menyimpan jam kerja. Gunakan format HH:MM.');
        }
    };

    const saveDuration = async (e: React.FormEvent) => {
        e.preventDefault();
        try {
            const res = await api.put('/admin/service-duration', { duration });
            toast.success(res.data.message);
        } catch {
            toast.error('Gagal menyimpan durasi layanan.');
        }
    };

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-extrabold text-slate-900">Jam Kerja & Estimasi Layanan</h1>
                <p className="text-sm text-slate-600">Atur jam operasional harian dan durasi layanan per pasien.</p>
            </div>

            <form onSubmit={saveDuration} className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-end gap-4 shadow-xs">
                <div className="flex-1 max-w-xs">
                    <label className="block text-xs font-semibold text-slate-700 mb-1">
                        Durasi Pelayanan per Pasien (Menit)
                    </label>
                    <input
                        type="number"
                        min={1}
                        max={120}
                        value={duration}
                        onChange={(e) => setDuration(Number(e.target.value))}
                        className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                    />
                </div>
                <button
                    type="submit"
                    className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700"
                >
                    <Save className="h-4 w-4" />
                    Simpan Durasi
                </button>
            </form>

            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                <div className="overflow-x-auto">
                    <table className="w-full text-sm text-left">
                        <thead className="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-600">
                            <tr>
                                <th className="px-4 py-3">Hari</th>
                                <th className="px-4 py-3">Status</th>
                                <th className="px-4 py-3">Buka</th>
                                <th className="px-4 py-3">Istirahat Mulai</th>
                                <th className="px-4 py-3">Istirahat Selesai</th>
                                <th className="px-4 py-3">Tutup</th>
                                <th className="px-4 py-3 text-right">Simpan</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {workingTimes.map((wt) => (
                                <tr key={wt.id} className={!wt.is_active ? 'bg-slate-50/70 opacity-75' : ''}>
                                    <td className="px-4 py-3 font-bold text-slate-900">{wt.day}</td>
                                    <td className="px-4 py-3">
                                        <button
                                            type="button"
                                            onClick={() => handleTimeChange(wt.id, 'is_active', !wt.is_active)}
                                            className={`px-3 py-1 rounded-full text-xs font-semibold transition ${
                                                wt.is_active
                                                    ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200'
                                                    : 'bg-rose-100 text-rose-700 hover:bg-rose-200'
                                            }`}
                                        >
                                            {wt.is_active ? 'Buka (Aktif)' : 'Tutup (Nonaktif)'}
                                        </button>
                                    </td>
                                    <td className="px-4 py-3">
                                        <input
                                            type="time"
                                            disabled={!wt.is_active}
                                            value={wt.open.slice(0, 5)}
                                            onChange={(e) => handleTimeChange(wt.id, 'open', e.target.value)}
                                            className="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs disabled:bg-slate-100"
                                        />
                                    </td>
                                    <td className="px-4 py-3">
                                        <input
                                            type="time"
                                            disabled={!wt.is_active}
                                            value={wt.break_start ? wt.break_start.slice(0, 5) : ''}
                                            onChange={(e) => handleTimeChange(wt.id, 'break_start', e.target.value || null)}
                                            className="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs disabled:bg-slate-100"
                                        />
                                    </td>
                                    <td className="px-4 py-3">
                                        <div className="flex items-center gap-1.5">
                                            <input
                                                type="time"
                                                disabled={!wt.is_active}
                                                value={wt.break_finish ? wt.break_finish.slice(0, 5) : ''}
                                                onChange={(e) => handleTimeChange(wt.id, 'break_finish', e.target.value || null)}
                                                className="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs disabled:bg-slate-100"
                                            />
                                            {wt.is_active && (wt.break_start || wt.break_finish) && (
                                                <button
                                                    type="button"
                                                    onClick={() => {
                                                        handleTimeChange(wt.id, 'break_start', null);
                                                        handleTimeChange(wt.id, 'break_finish', null);
                                                    }}
                                                    className="text-[11px] text-rose-600 hover:underline"
                                                    title="Kosongkan jam istirahat"
                                                >
                                                    Hapus
                                                </button>
                                            )}
                                        </div>
                                    </td>
                                    <td className="px-4 py-3">
                                        <input
                                            type="time"
                                            disabled={!wt.is_active}
                                            value={wt.closed.slice(0, 5)}
                                            onChange={(e) => handleTimeChange(wt.id, 'closed', e.target.value)}
                                            className="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs disabled:bg-slate-100"
                                        />
                                    </td>
                                    <td className="px-4 py-3 text-right">
                                        <button
                                            onClick={() => saveWorkingTime(wt)}
                                            className="px-3 py-1.5 rounded-lg bg-teal-600 text-white text-xs font-semibold hover:bg-teal-700"
                                        >
                                            Simpan
                                        </button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}
