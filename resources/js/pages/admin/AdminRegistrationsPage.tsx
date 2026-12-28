import React, { useEffect, useState } from 'react';
import { Ban, Check, MessageCircle, Printer, X } from 'lucide-react';
import { toast } from 'sonner';
import { api, formatTime } from '../../lib/api';
import type { Registration } from '../../types';

export function AdminRegistrationsPage() {
    const today = new Date().toISOString().slice(0, 10);
    const [date, setDate] = useState(today);
    const [statusFilter, setStatusFilter] = useState('');
    const [items, setItems] = useState<Registration[]>([]);
    const [loading, setLoading] = useState(true);

    const load = async () => {
        setLoading(true);
        try {
            const res = await api.get('/admin/registrations', {
                params: { date, status: statusFilter },
            });
            setItems(res.data.registrations);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        load();
    }, [date, statusFilter]);

    const updateStatus = async (id: number, status: 'sudah datang' | 'tidak datang' | 'dibatalkan') => {
        if (status === 'dibatalkan' && !confirm('Batalkan pendaftaran pasien ini? Slot antrian akan dibuka kembali.')) {
            return;
        }
        try {
            await api.patch(`/admin/registrations/${id}/status`, { status });
            toast.success(`Status diperbarui menjadi "${status}".`);
            load();
        } catch {
            toast.error('Gagal memperbarui status.');
        }
    };

    const sendReminder = async (id: number) => {
        try {
            const res = await api.post(`/admin/registrations/${id}/reminder`);
            toast.success(res.data.message);
        } catch (err: any) {
            toast.error(err.response?.data?.message || 'Gagal mengirim pengingat WhatsApp.');
        }
    };

    return (
        <div className="space-y-6">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-extrabold text-slate-900">Antrian Pendaftaran</h1>
                    <p className="text-sm text-slate-600">Pantau kedatangan pasien dan kirim pengingat WhatsApp.</p>
                </div>

                <div className="flex flex-wrap gap-2">
                    <input
                        type="date"
                        value={date}
                        onChange={(e) => setDate(e.target.value)}
                        className="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm"
                    />
                    <select
                        value={statusFilter}
                        onChange={(e) => setStatusFilter(e.target.value)}
                        className="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm"
                    >
                        <option value="">Semua Status</option>
                        <option value="belum datang">Belum Datang</option>
                        <option value="sudah datang">Sudah Datang</option>
                        <option value="tidak datang">Tidak Datang</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                </div>
            </div>

            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                <div className="overflow-x-auto">
                    <table className="w-full text-sm text-left">
                        <thead className="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-600">
                            <tr>
                                <th className="px-4 py-3">Antrian</th>
                                <th className="px-4 py-3">Kode</th>
                                <th className="px-4 py-3">Pasien & NIK</th>
                                <th className="px-4 py-3">Kontak</th>
                                <th className="px-4 py-3">Vaksin</th>
                                <th className="px-4 py-3">Estimasi</th>
                                <th className="px-4 py-3">Status</th>
                                <th className="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {loading ? (
                                <tr>
                                    <td colSpan={8} className="px-4 py-8 text-center text-slate-500">
                                        Memuat data...
                                    </td>
                                </tr>
                            ) : items.length === 0 ? (
                                <tr>
                                    <td colSpan={8} className="px-4 py-8 text-center text-slate-500">
                                        Tidak ada antrian pada tanggal ini.
                                    </td>
                                </tr>
                            ) : (
                                items.map((reg) => (
                                    <tr key={reg.id} className="hover:bg-slate-50/70">
                                        <td className="px-4 py-3 font-bold text-slate-900">#{reg.queue_number}</td>
                                        <td className="px-4 py-3 font-mono text-xs font-semibold text-teal-700">
                                            {reg.registration_code}
                                        </td>
                                        <td className="px-4 py-3">
                                            <div className="font-semibold text-slate-900">{reg.biodata?.full_name || '-'}</div>
                                            <div className="text-xs text-slate-500">
                                                NIK: {reg.biodata?.nik_number || '-'}
                                            </div>
                                        </td>
                                        <td className="px-4 py-3 text-xs">
                                            <div>{reg.biodata?.whatsapp_number}</div>
                                            <div className="text-slate-500">{reg.biodata?.user?.email}</div>
                                        </td>
                                        <td className="px-4 py-3 text-xs max-w-[200px]">
                                            {reg.vaccines.map((v) => v.vaccine_name).join(', ')}
                                        </td>
                                        <td className="px-4 py-3 text-xs font-semibold">
                                            {formatTime(reg.estimated_arrival)} WIB
                                        </td>
                                        <td className="px-4 py-3">
                                            <span
                                                className={`text-xs font-semibold px-2.5 py-1 rounded-full ${
                                                    reg.status === 'sudah datang'
                                                        ? 'bg-emerald-50 text-emerald-700'
                                                        : reg.status === 'tidak datang'
                                                        ? 'bg-rose-50 text-rose-700'
                                                        : reg.status === 'dibatalkan'
                                                        ? 'bg-slate-200 text-slate-700'
                                                        : 'bg-amber-50 text-amber-700'
                                                }`}
                                            >
                                                {reg.status}
                                            </span>
                                        </td>
                                        <td className="px-4 py-3">
                                            <div className="flex items-center justify-end gap-1.5">
                                                <button
                                                    onClick={() => updateStatus(reg.id, 'sudah datang')}
                                                    title="Tandai Sudah Datang"
                                                    className="p-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100"
                                                >
                                                    <Check className="h-4 w-4" />
                                                </button>
                                                <button
                                                    onClick={() => updateStatus(reg.id, 'tidak datang')}
                                                    title="Tandai Tidak Datang"
                                                    className="p-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100"
                                                >
                                                    <X className="h-4 w-4" />
                                                </button>
                                                {reg.status === 'belum datang' && (
                                                    <button
                                                        onClick={() => updateStatus(reg.id, 'dibatalkan')}
                                                        title="Batalkan Pendaftaran (Buka Slot)"
                                                        className="p-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200"
                                                    >
                                                        <Ban className="h-4 w-4" />
                                                    </button>
                                                )}
                                                <button
                                                    onClick={() => sendReminder(reg.id)}
                                                    title="Kirim Pengingat WA"
                                                    className="p-1.5 rounded-lg bg-teal-50 text-teal-700 hover:bg-teal-100"
                                                >
                                                    <MessageCircle className="h-4 w-4" />
                                                </button>
                                                <button
                                                    onClick={() =>
                                                        window.open(
                                                            `/api/admin/registrations/${reg.id}/print`,
                                                            '_blank',
                                                            'noopener,noreferrer'
                                                        )
                                                    }
                                                    title="Cetak Data Identitas / Surat Persetujuan"
                                                    className="p-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100"
                                                >
                                                    <Printer className="h-4 w-4" />
                                                </button>
                                            </div>
                                        </td>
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
