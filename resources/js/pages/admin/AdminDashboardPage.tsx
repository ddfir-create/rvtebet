import React, { useEffect, useState } from 'react';
import { Ban, CalendarCheck, CheckCircle2, Clock, MessageSquare, Syringe } from 'lucide-react';
import { api } from '../../lib/api';

interface DashboardData {
    stats: {
        total_vaccines: number;
        available_vaccines: number;
        today_total: number;
        today_arrived: number;
        today_pending: number;
        today_absent: number;
        total_blacklist: number;
        unread_messages: number;
    };
    monthly_chart: { month: string; total: number }[];
}

export function AdminDashboardPage() {
    const [data, setData] = useState<DashboardData | null>(null);

    useEffect(() => {
        api.get('/admin/dashboard').then((res) => setData(res.data));
    }, []);

    if (!data) {
        return <div className="h-64 bg-white rounded-2xl border border-slate-200 animate-pulse" />;
    }

    const maxMonth = Math.max(1, ...data.monthly_chart.map((m) => m.total));

    const cards = [
        { label: 'Pendaftar Hari Ini', value: data.stats.today_total, icon: CalendarCheck, color: 'text-teal-600 bg-teal-50' },
        { label: 'Sudah Datang', value: data.stats.today_arrived, icon: CheckCircle2, color: 'text-emerald-600 bg-emerald-50' },
        { label: 'Belum Datang', value: data.stats.today_pending, icon: Clock, color: 'text-amber-600 bg-amber-50' },
        { label: 'Vaksin Tersedia', value: `${data.stats.available_vaccines}/${data.stats.total_vaccines}`, icon: Syringe, color: 'text-sky-600 bg-sky-50' },
        { label: 'Pasien Blacklist', value: data.stats.total_blacklist, icon: Ban, color: 'text-rose-600 bg-rose-50' },
        { label: 'Pesan Belum Dibaca', value: data.stats.unread_messages, icon: MessageSquare, color: 'text-indigo-600 bg-indigo-50' },
    ];

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-extrabold text-slate-900">Dashboard Operasional</h1>
                <p className="text-sm text-slate-600">Ringkasan antrian hari ini dan statistik kunjungan tahun berjalan.</p>
            </div>

            <div className="grid grid-cols-2 lg:grid-cols-3 gap-4">
                {cards.map((c) => (
                    <div key={c.label} className="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 flex items-center gap-3.5 shadow-xs">
                        <div className={`h-11 w-11 rounded-xl flex items-center justify-center shrink-0 ${c.color}`}>
                            <c.icon className="h-5 w-5" />
                        </div>
                        <div>
                            <div className="text-xs font-medium text-slate-500">{c.label}</div>
                            <div className="text-xl sm:text-2xl font-extrabold text-slate-900">{c.value}</div>
                        </div>
                    </div>
                ))}
            </div>

            {/* Lightweight Responsive Bar Chart */}
            <div className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <h2 className="font-bold text-slate-900 mb-4">Grafik Kunjungan Bulanan ({new Date().getFullYear()})</h2>
                <div className="h-56 flex items-end gap-2 sm:gap-4 pt-4">
                    {data.monthly_chart.map((item) => {
                        const heightPct = Math.round((item.total / maxMonth) * 100);
                        return (
                            <div key={item.month} className="flex-1 flex flex-col items-center gap-1.5 h-full justify-end">
                                <span className="text-[11px] font-bold text-slate-600">{item.total}</span>
                                <div className="w-full bg-slate-100 rounded-t-lg h-40 flex items-end overflow-hidden">
                                    <div
                                        className="w-full bg-teal-600 rounded-t-lg transition-all duration-500"
                                        style={{ height: `${Math.max(item.total > 0 ? 6 : 0, heightPct)}%` }}
                                    />
                                </div>
                                <span className="text-[11px] font-medium text-slate-500">{item.month}</span>
                            </div>
                        );
                    })}
                </div>
            </div>
        </div>
    );
}
