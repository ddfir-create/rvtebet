import React, { useEffect, useState } from 'react';
import { Plus, Trash2 } from 'lucide-react';
import { toast } from 'sonner';
import { api, formatDate } from '../../lib/api';
import type { Holiday } from '../../types';

export function AdminHolidaysPage() {
    const [holidays, setHolidays] = useState<Holiday[]>([]);
    const [holiday, setHoliday] = useState('');
    const [information, setInformation] = useState('');

    const load = async () => {
        const res = await api.get('/admin/holidays');
        setHolidays(res.data.holidays);
    };

    useEffect(() => {
        load();
    }, []);

    const handleAdd = async (e: React.FormEvent) => {
        e.preventDefault();
        try {
            const res = await api.post('/admin/holidays', { holiday, information });
            toast.success(res.data.message);
            setHoliday('');
            setInformation('');
            load();
        } catch (err: any) {
            toast.error(err.response?.data?.message || 'Gagal menambahkan hari libur.');
        }
    };

    const handleDelete = async (id: number) => {
        await api.delete(`/admin/holidays/${id}`);
        toast.success('Hari libur dihapus.');
        load();
    };

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-extrabold text-slate-900">Hari Libur Klinik</h1>
                <p className="text-sm text-slate-600">
                    Tanggal yang ditambahkan di sini akan otomatis memblokir pendaftaran online pada hari tersebut.
                </p>
            </div>

            <form onSubmit={handleAdd} className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row gap-3 items-end shadow-xs">
                <div className="w-full sm:w-48">
                    <label className="block text-xs font-semibold text-slate-700 mb-1">Tanggal Libur *</label>
                    <input
                        type="date"
                        required
                        value={holiday}
                        onChange={(e) => setHoliday(e.target.value)}
                        className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                    />
                </div>
                <div className="w-full flex-1">
                    <label className="block text-xs font-semibold text-slate-700 mb-1">Keterangan</label>
                    <input
                        value={information}
                        onChange={(e) => setInformation(e.target.value)}
                        placeholder="Misal: Hari Raya / Cuti Bersama"
                        className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                    />
                </div>
                <button
                    type="submit"
                    className="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 shrink-0"
                >
                    <Plus className="h-4 w-4" />
                    Tambah
                </button>
            </form>

            <div className="bg-white rounded-2xl border border-slate-200 divide-y divide-slate-100 shadow-xs">
                {holidays.length === 0 ? (
                    <div className="p-8 text-center text-sm text-slate-500">Belum ada data hari libur.</div>
                ) : (
                    holidays.map((h) => (
                        <div key={h.id} className="px-5 py-3.5 flex items-center justify-between">
                            <div>
                                <div className="font-bold text-slate-900 text-sm">{formatDate(h.holiday)}</div>
                                <div className="text-xs text-slate-500">{h.information || 'Klinik Tutup'}</div>
                            </div>
                            <button onClick={() => handleDelete(h.id)} className="p-2 rounded-lg text-rose-600 hover:bg-rose-50">
                                <Trash2 className="h-4 w-4" />
                            </button>
                        </div>
                    ))
                )}
            </div>
        </div>
    );
}
