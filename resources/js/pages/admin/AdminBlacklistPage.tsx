import React, { useEffect, useState } from 'react';
import { Plus, Trash2 } from 'lucide-react';
import { toast } from 'sonner';
import { api } from '../../lib/api';

interface BlacklistItem {
    id: number;
    number: string;
    patient_name: string;
    information: string;
}

export function AdminBlacklistPage() {
    const [items, setItems] = useState<BlacklistItem[]>([]);
    const [form, setForm] = useState({ number: '', patient_name: '', information: '' });

    const load = async () => {
        const res = await api.get('/admin/blacklist');
        setItems(res.data.blacklist);
    };

    useEffect(() => {
        load();
    }, []);

    const handleAdd = async (e: React.FormEvent) => {
        e.preventDefault();
        try {
            const res = await api.post('/admin/blacklist', form);
            toast.success(res.data.message);
            setForm({ number: '', patient_name: '', information: '' });
            load();
        } catch {
            toast.error('Gagal menambahkan ke blacklist.');
        }
    };

    const handleDelete = async (id: number) => {
        await api.delete(`/admin/blacklist/${id}`);
        toast.success('Pasien dihapus dari blacklist.');
        load();
    };

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-extrabold text-slate-900">Blacklist Pasien</h1>
                <p className="text-sm text-slate-600">
                    Nomor WhatsApp yang masuk daftar ini akan otomatis ditolak saat mencoba mendaftar online.
                </p>
            </div>

            <form onSubmit={handleAdd} className="bg-white rounded-2xl border border-slate-200 p-5 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end shadow-xs">
                <div>
                    <label className="block text-xs font-semibold text-slate-700 mb-1">No. WhatsApp *</label>
                    <input
                        required
                        value={form.number}
                        onChange={(e) => setForm({ ...form, number: e.target.value })}
                        placeholder="0812xxxx"
                        className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"
                    />
                </div>
                <div>
                    <label className="block text-xs font-semibold text-slate-700 mb-1">Nama Pasien *</label>
                    <input
                        required
                        value={form.patient_name}
                        onChange={(e) => setForm({ ...form, patient_name: e.target.value })}
                        className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"
                    />
                </div>
                <div>
                    <label className="block text-xs font-semibold text-slate-700 mb-1">Alasan *</label>
                    <input
                        required
                        value={form.information}
                        onChange={(e) => setForm({ ...form, information: e.target.value })}
                        className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"
                    />
                </div>
                <button
                    type="submit"
                    className="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-rose-600 text-white text-sm font-semibold hover:bg-rose-700"
                >
                    <Plus className="h-4 w-4" />
                    Tambah Blacklist
                </button>
            </form>

            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                <table className="w-full text-sm text-left">
                    <thead className="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-600">
                        <tr>
                            <th className="px-4 py-3">No. WhatsApp</th>
                            <th className="px-4 py-3">Nama Pasien</th>
                            <th className="px-4 py-3">Keterangan</th>
                            <th className="px-4 py-3 text-right">Hapus</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100">
                        {items.length === 0 ? (
                            <tr>
                                <td colSpan={4} className="px-4 py-8 text-center text-slate-500">
                                    Tidak ada data blacklist.
                                </td>
                            </tr>
                        ) : (
                            items.map((item) => (
                                <tr key={item.id}>
                                    <td className="px-4 py-3 font-mono text-xs">{item.number}</td>
                                    <td className="px-4 py-3 font-semibold">{item.patient_name}</td>
                                    <td className="px-4 py-3 text-slate-600">{item.information}</td>
                                    <td className="px-4 py-3 text-right">
                                        <button onClick={() => handleDelete(item.id)} className="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50">
                                            <Trash2 className="h-4 w-4" />
                                        </button>
                                    </td>
                                </tr>
                            ))
                        )}
                    </tbody>
                </table>
            </div>
        </div>
    );
}
