import React, { useEffect, useMemo, useState } from 'react';
import { ArrowDown, ArrowUp, ArrowUpDown, Edit2, Plus, Search, Trash2, X } from 'lucide-react';
import { toast } from 'sonner';
import { api, formatRupiah } from '../../lib/api';
import type { Vaccine, VaccineAvailability } from '../../types';

type SortKey = 'vaccine_code' | 'vaccine_name' | 'description' | 'price' | 'stock' | 'availabilities';

export function AdminVaccinesPage() {
    const [vaccines, setVaccines] = useState<Vaccine[]>([]);
    const [availabilities, setAvailabilities] = useState<VaccineAvailability[]>([]);
    const [nextCode, setNextCode] = useState('RVT-001');
    const [search, setSearch] = useState('');
    const [stockFilter, setStockFilter] = useState<'all' | 'ada' | 'kosong'>('all');
    const [sortKey, setSortKey] = useState<SortKey>('vaccine_code');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('asc');
    const [currentPage, setCurrentPage] = useState(1);
    const perPage = 10;
    const [modalOpen, setModalOpen] = useState(false);
    const [editing, setEditing] = useState<Vaccine | null>(null);

    const [form, setForm] = useState({
        vaccine_code: '',
        vaccine_name: '',
        description: '',
        stock: 'ada' as 'ada' | 'kosong',
        price: '',
        availability_ids: [] as number[],
    });

    const load = async () => {
        const res = await api.get('/admin/vaccines');
        setVaccines(res.data.vaccines);
        setAvailabilities(res.data.availabilities);
        if (res.data.next_code) setNextCode(res.data.next_code);
        setCurrentPage(1);
    };

    const handleSort = (key: SortKey) => {
        if (sortKey === key) {
            setSortDir((prev) => (prev === 'asc' ? 'desc' : 'asc'));
        } else {
            setSortKey(key);
            setSortDir('asc');
        }
        setCurrentPage(1);
    };

    const processedVaccines = useMemo(() => {
        const q = search.trim().toLowerCase();
        const filtered = vaccines.filter((v) => {
            const matchStock = stockFilter === 'all' || v.stock === stockFilter;
            const matchSearch =
                !q ||
                v.vaccine_code.toLowerCase().includes(q) ||
                v.vaccine_name.toLowerCase().includes(q) ||
                v.description.toLowerCase().includes(q);
            return matchStock && matchSearch;
        });

        return [...filtered].sort((a, b) => {
            let cmp = 0;
            if (sortKey === 'price') {
                cmp = Number(a.price) - Number(b.price);
            } else if (sortKey === 'availabilities') {
                const aDays = a.availabilities.map((d) => d.day).join(', ');
                const bDays = b.availabilities.map((d) => d.day).join(', ');
                cmp = aDays.localeCompare(bDays, 'id');
            } else {
                cmp = String(a[sortKey]).localeCompare(String(b[sortKey]), 'id', { numeric: true });
            }
            return sortDir === 'asc' ? cmp : -cmp;
        });
    }, [vaccines, search, stockFilter, sortKey, sortDir]);

    const totalPages = Math.max(1, Math.ceil(processedVaccines.length / perPage));
    const paginatedVaccines = processedVaccines.slice((currentPage - 1) * perPage, currentPage * perPage);

    const renderSortIcon = (key: SortKey) => {
        if (sortKey !== key) return <ArrowUpDown className="h-3.5 w-3.5 opacity-40" />;
        return sortDir === 'asc' ? (
            <ArrowUp className="h-3.5 w-3.5 text-teal-600" />
        ) : (
            <ArrowDown className="h-3.5 w-3.5 text-teal-600" />
        );
    };

    useEffect(() => {
        load();
    }, []);

    const openCreate = () => {
        setEditing(null);
        setForm({
            vaccine_code: nextCode,
            vaccine_name: '',
            description: '',
            stock: 'ada',
            price: '',
            availability_ids: availabilities.map((a) => a.id),
        });
        setModalOpen(true);
    };

    const openEdit = (v: Vaccine) => {
        setEditing(v);
        setForm({
            vaccine_code: v.vaccine_code,
            vaccine_name: v.vaccine_name,
            description: v.description,
            stock: v.stock,
            price: String(v.price),
            availability_ids: v.availabilities.map((a) => a.id),
        });
        setModalOpen(true);
    };

    const toggleDay = (id: number) => {
        setForm((prev) => ({
            ...prev,
            availability_ids: prev.availability_ids.includes(id)
                ? prev.availability_ids.filter((x) => x !== id)
                : [...prev.availability_ids, id],
        }));
    };

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        try {
            const payload = { ...form, price: Number(form.price) };
            if (editing) {
                await api.put(`/admin/vaccines/${editing.id}`, payload);
                toast.success('Vaksin berhasil diperbarui.');
            } else {
                await api.post('/admin/vaccines', payload);
                toast.success('Vaksin berhasil ditambahkan.');
            }
            setModalOpen(false);
            load();
        } catch (err: any) {
            toast.error(err.response?.data?.message || 'Gagal menyimpan vaksin.');
        }
    };

    const handleDelete = async (id: number) => {
        if (!confirm('Hapus vaksin ini?')) return;
        await api.delete(`/admin/vaccines/${id}`);
        toast.success('Vaksin dihapus.');
        load();
    };

    return (
        <div className="space-y-6">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-extrabold text-slate-900">Data Master Vaksin</h1>
                    <p className="text-sm text-slate-600">Kelola katalog vaksin, harga, stok, dan hari ketersediaan.</p>
                </div>
                <button
                    onClick={openCreate}
                    className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700"
                >
                    <Plus className="h-4 w-4" />
                    Tambah Vaksin
                </button>
            </div>

            {/* Search & Stock Filter */}
            <div className="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3 shadow-xs">
                <div className="relative flex-1">
                    <Search className="h-4 w-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                        type="text"
                        value={search}
                        onChange={(e) => {
                            setSearch(e.target.value);
                            setCurrentPage(1);
                        }}
                        placeholder="Cari kode, nama, atau deskripsi vaksin..."
                        className="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"
                    />
                </div>
                <select
                    value={stockFilter}
                    onChange={(e) => {
                        setStockFilter(e.target.value as 'all' | 'ada' | 'kosong');
                        setCurrentPage(1);
                    }}
                    className="px-4 py-2 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-500"
                >
                    <option value="all">Semua Stok</option>
                    <option value="ada">Stok Ada</option>
                    <option value="kosong">Stok Kosong</option>
                </select>
            </div>

            <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                <div className="overflow-x-auto">
                    <table className="w-full text-sm text-left">
                        <thead className="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-600">
                            <tr>
                                {(
                                    [
                                        ['vaccine_code', 'Kode'],
                                        ['vaccine_name', 'Nama Vaksin'],
                                        ['description', 'Deskripsi'],
                                        ['price', 'Harga'],
                                        ['stock', 'Stok'],
                                        ['availabilities', 'Hari Layanan'],
                                    ] as [SortKey, string][]
                                ).map(([key, label]) => (
                                    <th key={key} className="px-4 py-3">
                                        <button
                                            type="button"
                                            onClick={() => handleSort(key)}
                                            className="inline-flex items-center gap-1.5 font-semibold hover:text-teal-700 transition uppercase"
                                        >
                                            {label}
                                            {renderSortIcon(key)}
                                        </button>
                                    </th>
                                ))}
                                <th className="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {paginatedVaccines.length === 0 ? (
                                <tr>
                                    <td colSpan={7} className="px-4 py-8 text-center text-slate-500">
                                        Tidak ada vaksin yang sesuai filter.
                                    </td>
                                </tr>
                            ) : (
                                paginatedVaccines.map((v) => (
                                <tr key={v.id} className="hover:bg-slate-50/70 align-top">
                                    <td className="px-4 py-3 font-mono text-xs font-semibold whitespace-nowrap">{v.vaccine_code}</td>
                                    <td className="px-4 py-3 font-semibold text-slate-900">{v.vaccine_name}</td>
                                    <td className="px-4 py-3 text-xs text-slate-600 min-w-[220px] whitespace-pre-line">
                                        {v.description}
                                    </td>
                                    <td className="px-4 py-3 font-bold text-teal-700 whitespace-nowrap">{formatRupiah(v.price)}</td>
                                    <td className="px-4 py-3">
                                        <span
                                            className={`text-xs font-semibold px-2.5 py-0.5 rounded-full ${
                                                v.stock === 'ada' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'
                                            }`}
                                        >
                                            {v.stock}
                                        </span>
                                    </td>
                                    <td className="px-4 py-3 text-xs text-slate-600">
                                        {v.availabilities.map((a) => a.day).join(', ')}
                                    </td>
                                    <td className="px-4 py-3 text-right">
                                        <div className="inline-flex gap-1.5">
                                            <button onClick={() => openEdit(v)} className="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700">
                                                <Edit2 className="h-4 w-4" />
                                            </button>
                                            <button onClick={() => handleDelete(v.id)} className="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700">
                                                <Trash2 className="h-4 w-4" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
                {processedVaccines.length > perPage && (
                    <div className="px-4 py-3 border-t border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-600">
                        <span>
                            Menampilkan {(currentPage - 1) * perPage + 1}–
                            {Math.min(currentPage * perPage, processedVaccines.length)} dari {processedVaccines.length} vaksin
                        </span>
                        <div className="flex items-center gap-1.5">
                            <button
                                type="button"
                                disabled={currentPage === 1}
                                onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                                className="px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-semibold disabled:opacity-40 hover:bg-slate-100"
                            >
                                Prev
                            </button>
                            {Array.from({ length: totalPages }, (_, i) => i + 1).map((page) => (
                                <button
                                    key={page}
                                    type="button"
                                    onClick={() => setCurrentPage(page)}
                                    className={`px-3 py-1.5 rounded-lg font-semibold ${
                                        page === currentPage
                                            ? 'bg-teal-600 text-white'
                                            : 'border border-slate-300 bg-white hover:bg-slate-100'
                                    }`}
                                >
                                    {page}
                                </button>
                            ))}
                            <button
                                type="button"
                                disabled={currentPage === totalPages}
                                onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                                className="px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-semibold disabled:opacity-40 hover:bg-slate-100"
                            >
                                Next
                            </button>
                        </div>
                    </div>
                )}
            </div>

            {modalOpen && (
                <div className="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
                    <form onSubmit={handleSubmit} className="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl">
                        <div className="flex items-center justify-between">
                            <h3 className="font-bold text-lg text-slate-900">
                                {editing ? 'Edit Vaksin' : 'Tambah Vaksin Baru'}
                            </h3>
                            <button type="button" onClick={() => setModalOpen(false)} className="p-1 rounded-lg hover:bg-slate-100">
                                <X className="h-5 w-5" />
                            </button>
                        </div>

                        <div className="grid grid-cols-2 gap-3">
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    Kode Vaksin {!editing && '(Otomatis)'}
                                </label>
                                <input
                                    value={form.vaccine_code}
                                    onChange={(e) => setForm({ ...form, vaccine_code: e.target.value })}
                                    placeholder={nextCode}
                                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-mono"
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">Stok</label>
                                <select
                                    value={form.stock}
                                    onChange={(e) => setForm({ ...form, stock: e.target.value as 'ada' | 'kosong' })}
                                    className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white"
                                >
                                    <option value="ada">Ada</option>
                                    <option value="kosong">Kosong</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Nama Vaksin</label>
                            <input
                                required
                                value={form.vaccine_name}
                                onChange={(e) => setForm({ ...form, vaccine_name: e.target.value })}
                                className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"
                            />
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Harga (Rp)</label>
                            <input
                                type="number"
                                min={0}
                                required
                                value={form.price}
                                onChange={(e) => setForm({ ...form, price: e.target.value })}
                                className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"
                            />
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label>
                            <textarea
                                rows={3}
                                required
                                value={form.description}
                                onChange={(e) => setForm({ ...form, description: e.target.value })}
                                className="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"
                            />
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-2">Hari Tersedia</label>
                            <div className="flex flex-wrap gap-2">
                                {availabilities.map((a) => {
                                    const active = form.availability_ids.includes(a.id);
                                    return (
                                        <button
                                            type="button"
                                            key={a.id}
                                            onClick={() => toggleDay(a.id)}
                                            className={`px-3 py-1 rounded-lg text-xs font-semibold border ${
                                                active ? 'bg-teal-600 text-white border-teal-600' : 'bg-white text-slate-700 border-slate-300'
                                            }`}
                                        >
                                            {a.day}
                                        </button>
                                    );
                                })}
                            </div>
                        </div>

                        <div className="flex justify-end gap-2 pt-2">
                            <button type="button" onClick={() => setModalOpen(false)} className="px-4 py-2 rounded-xl border border-slate-300 text-sm font-semibold">
                                Batal
                            </button>
                            <button type="submit" className="px-5 py-2 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            )}
        </div>
    );
}
