import React, { useEffect, useState } from 'react';
import { FileDown } from 'lucide-react';
import { api, formatDate, formatTime } from '../../lib/api';
import type { Registration } from '../../types';

export function AdminReportsPage() {
    const today = new Date().toISOString().slice(0, 10);
    const monthStart = today.slice(0, 8) + '01';

    const [mode, setMode] = useState<'daily' | 'range'>('daily');
    const [date, setDate] = useState(today);
    const [status, setStatus] = useState('');
    const [startDate, setStartDate] = useState(monthStart);
    const [endDate, setEndDate] = useState(today);
    const [items, setItems] = useState<Registration[]>([]);

    const load = async () => {
        if (mode === 'daily') {
            const res = await api.get('/admin/reports/daily', { params: { date, status } });
            setItems(res.data.registrations);
        } else {
            const res = await api.get('/admin/reports/range', { params: { start_date: startDate, end_date: endDate } });
            setItems(res.data.registrations);
        }
    };

    useEffect(() => {
        load();
    }, [mode, date, status, startDate, endDate]);

    const pdfUrl =
        mode === 'daily'
            ? `/api/admin/reports/daily/pdf?date=${encodeURIComponent(date)}&status=${encodeURIComponent(status)}`
            : `/api/admin/reports/range/pdf?start_date=${encodeURIComponent(startDate)}&end_date=${encodeURIComponent(endDate)}`;

    return (
        <div className="space-y-6">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-extrabold text-slate-900">Laporan & Ekspor PDF</h1>
                    <p className="text-sm text-slate-600">Laporan kunjungan harian maupun rentang tanggal.</p>
                </div>

                <a
                    href={pdfUrl}
                    target="_blank"
                    rel="noreferrer"
                    className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700"
                >
                    <FileDown className="h-4 w-4" />
                    Cetak PDF
                </a>
            </div>

            <div className="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-4 shadow-xs">
                <div className="flex gap-2">
                    <button
                        onClick={() => setMode('daily')}
                        className={`px-4 py-2 rounded-xl text-xs font-semibold ${
                            mode === 'daily' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700'
                        }`}
                    >
                        Laporan Harian
                    </button>
                    <button
                        onClick={() => setMode('range')}
                        className={`px-4 py-2 rounded-xl text-xs font-semibold ${
                            mode === 'range' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700'
                        }`}
                    >
                        Rentang Tanggal
                    </button>
                </div>

                {mode === 'daily' ? (
                    <div className="flex flex-wrap gap-2">
                        <input
                            type="date"
                            value={date}
                            onChange={(e) => setDate(e.target.value)}
                            className="px-3 py-2 rounded-xl border border-slate-300 text-sm"
                        />
                        <select
                            value={status}
                            onChange={(e) => setStatus(e.target.value)}
                            className="px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white"
                        >
                            <option value="">Semua Status</option>
                            <option value="belum datang">Belum Datang</option>
                            <option value="sudah datang">Sudah Datang</option>
                            <option value="tidak datang">Tidak Datang</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                    </div>
                ) : (
                    <div className="flex flex-wrap items-center gap-2">
                        <input
                            type="date"
                            value={startDate}
                            onChange={(e) => setStartDate(e.target.value)}
                            className="px-3 py-2 rounded-xl border border-slate-300 text-sm"
                        />
                        <span className="text-xs text-slate-500">s/d</span>
                        <input
                            type="date"
                            value={endDate}
                            onChange={(e) => setEndDate(e.target.value)}
                            className="px-3 py-2 rounded-xl border border-slate-300 text-sm"
                        />
                    </div>
                )}
            </div>

            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                <div className="overflow-x-auto">
                    <table className="w-full text-sm text-left">
                        <thead className="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-600">
                            <tr>
                                <th className="px-4 py-3">Tanggal</th>
                                <th className="px-4 py-3">Antrian</th>
                                <th className="px-4 py-3">Kode</th>
                                <th className="px-4 py-3">Pasien</th>
                                <th className="px-4 py-3">NIK / KK</th>
                                <th className="px-4 py-3">Vaksin</th>
                                <th className="px-4 py-3">Estimasi</th>
                                <th className="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {items.length === 0 ? (
                                <tr>
                                    <td colSpan={8} className="px-4 py-8 text-center text-slate-500">
                                        Tidak ada data untuk filter ini.
                                    </td>
                                </tr>
                            ) : (
                                items.map((reg) => (
                                    <tr key={reg.id}>
                                        <td className="px-4 py-3 text-xs">{formatDate(reg.arrival_date)}</td>
                                        <td className="px-4 py-3 font-bold">#{reg.queue_number}</td>
                                        <td className="px-4 py-3 font-mono text-xs text-teal-700">{reg.registration_code}</td>
                                        <td className="px-4 py-3 font-semibold">{reg.biodata?.full_name || '-'}</td>
                                        <td className="px-4 py-3 text-xs text-slate-600">
                                            {reg.biodata?.nik_number || '-'} / {reg.biodata?.kk_number || '-'}
                                        </td>
                                        <td className="px-4 py-3 text-xs">{reg.vaccines.map((v) => v.vaccine_name).join(', ')}</td>
                                        <td className="px-4 py-3 text-xs">{formatTime(reg.estimated_arrival)}</td>
                                        <td className="px-4 py-3 text-xs font-semibold">{reg.status}</td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}
