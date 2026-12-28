import React, { useEffect, useMemo, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import {
    CalendarCheck,
    Eye,
    LayoutGrid,
    List,
    Search,
    Syringe,
    X,
} from 'lucide-react';
import { api, formatRupiah } from '../../lib/api';
import type { Vaccine } from '../../types';

const DAYS = ['Semua', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

export function VaccinesPage() {
    const [searchParams] = useSearchParams();
    const [vaccines, setVaccines] = useState<Vaccine[]>([]);
    const [loading, setLoading] = useState(true);
    const [search, setSearch] = useState(searchParams.get('search') || '');
    const [selectedDay, setSelectedDay] = useState('Semua');
    const [stockFilter, setStockFilter] = useState<'all' | 'ada' | 'kosong'>('all');
    const [sortBy, setSortBy] = useState<'name' | 'price_asc' | 'price_desc'>('name');
    const [viewMode, setViewMode] = useState<'grid' | 'table'>('grid');
    const [currentPage, setCurrentPage] = useState(1);
    const [detailVaccine, setDetailVaccine] = useState<Vaccine | null>(null);
    const perPage = viewMode === 'grid' ? 9 : 12;

    useEffect(() => {
        api.get('/public/vaccines')
            .then((res) => setVaccines(res.data.vaccines))
            .finally(() => setLoading(false));
    }, []);

    const stats = useMemo(() => {
        const available = vaccines.filter((v) => v.stock === 'ada').length;
        return {
            total: vaccines.length,
            available,
            empty: vaccines.length - available,
        };
    }, [vaccines]);

    const filtered = useMemo(() => {
        const list = vaccines.filter((v) => {
            const q = search.trim().toLowerCase();
            const matchSearch =
                !q ||
                v.vaccine_name.toLowerCase().includes(q) ||
                v.vaccine_code.toLowerCase().includes(q) ||
                v.description.toLowerCase().includes(q);

            const matchDay =
                selectedDay === 'Semua' ||
                v.availabilities.some((a) => a.day === selectedDay);

            const matchStock = stockFilter === 'all' || v.stock === stockFilter;

            return matchSearch && matchDay && matchStock;
        });

        return [...list].sort((a, b) => {
            if (sortBy === 'price_asc') return Number(a.price) - Number(b.price);
            if (sortBy === 'price_desc') return Number(b.price) - Number(a.price);
            return a.vaccine_name.localeCompare(b.vaccine_name, 'id');
        });
    }, [vaccines, search, selectedDay, stockFilter, sortBy]);

    const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
    const paginated = filtered.slice((currentPage - 1) * perPage, currentPage * perPage);

    const resetPage = () => setCurrentPage(1);

    return (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            {/* Header + Quick Summary Pills */}
            <div className="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 className="text-2xl sm:text-3xl font-extrabold text-slate-900">Katalog Vaksin</h1>
                    <p className="text-slate-600 text-sm mt-1">
                        Temukan vaksin dengan cepat, bandingkan harga, dan cek jadwal layanan klinik.
                    </p>
                </div>

                <div className="flex flex-wrap gap-2">
                    <button
                        onClick={() => { setStockFilter('all'); resetPage(); }}
                        className={`px-3.5 py-2 rounded-xl text-xs font-bold border transition ${
                            stockFilter === 'all'
                                ? 'bg-slate-900 text-white border-slate-900'
                                : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'
                        }`}
                    >
                        Semua ({stats.total})
                    </button>
                    <button
                        onClick={() => { setStockFilter('ada'); resetPage(); }}
                        className={`px-3.5 py-2 rounded-xl text-xs font-bold border transition ${
                            stockFilter === 'ada'
                                ? 'bg-emerald-600 text-white border-emerald-600'
                                : 'bg-emerald-50 text-emerald-800 border-emerald-200 hover:bg-emerald-100'
                        }`}
                    >
                        Tersedia ({stats.available})
                    </button>
                    <button
                        onClick={() => { setStockFilter('kosong'); resetPage(); }}
                        className={`px-3.5 py-2 rounded-xl text-xs font-bold border transition ${
                            stockFilter === 'kosong'
                                ? 'bg-rose-600 text-white border-rose-600'
                                : 'bg-rose-50 text-rose-800 border-rose-200 hover:bg-rose-100'
                        }`}
                    >
                        Kosong ({stats.empty})
                    </button>
                </div>
            </div>

            {/* Search, Sort, View Toggle & Day Pills */}
            <div className="bg-white rounded-2xl border border-slate-200 p-4 space-y-3 shadow-xs">
                <div className="flex flex-col md:flex-row gap-3">
                    <div className="relative flex-1">
                        <Search className="h-4 w-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                        <input
                            type="text"
                            value={search}
                            onChange={(e) => { setSearch(e.target.value); resetPage(); }}
                            placeholder="Cari nama vaksin, kode (RVT-...), atau manfaat..."
                            className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"
                        />
                    </div>

                    <div className="flex items-center gap-2">
                        <select
                            value={sortBy}
                            onChange={(e) => { setSortBy(e.target.value as any); resetPage(); }}
                            className="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-500"
                        >
                            <option value="name">Urutkan: Nama A–Z</option>
                            <option value="price_asc">Harga Termurah</option>
                            <option value="price_desc">Harga Termahal</option>
                        </select>

                        <div className="inline-flex rounded-xl border border-slate-300 bg-slate-50 p-1">
                            <button
                                type="button"
                                onClick={() => { setViewMode('grid'); resetPage(); }}
                                title="Tampilan Kartu"
                                className={`p-2 rounded-lg transition ${
                                    viewMode === 'grid' ? 'bg-white text-teal-700 shadow-xs' : 'text-slate-500'
                                }`}
                            >
                                <LayoutGrid className="h-4 w-4" />
                            </button>
                            <button
                                type="button"
                                onClick={() => { setViewMode('table'); resetPage(); }}
                                title="Tampilan Tabel Ringkas"
                                className={`p-2 rounded-lg transition ${
                                    viewMode === 'table' ? 'bg-white text-teal-700 shadow-xs' : 'text-slate-500'
                                }`}
                            >
                                <List className="h-4 w-4" />
                            </button>
                        </div>
                    </div>
                </div>

                <div className="flex flex-wrap gap-1.5">
                    {DAYS.map((day) => (
                        <button
                            key={day}
                            onClick={() => { setSelectedDay(day); resetPage(); }}
                            className={`px-3 py-1.5 rounded-lg text-xs font-semibold transition ${
                                selectedDay === day
                                    ? 'bg-teal-600 text-white'
                                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                            }`}
                        >
                            {day}
                        </button>
                    ))}
                </div>
            </div>

            {/* Content */}
            {loading ? (
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    {[1, 2, 3, 4, 5, 6].map((i) => (
                        <div key={i} className="h-44 bg-white rounded-2xl border border-slate-200 animate-pulse" />
                    ))}
                </div>
            ) : filtered.length === 0 ? (
                <div className="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-500">
                    Tidak ada vaksin yang sesuai dengan filter pencarian.
                </div>
            ) : viewMode === 'grid' ? (
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    {paginated.map((vaccine) => (
                        <div
                            key={vaccine.id}
                            className="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col justify-between hover:shadow-md transition"
                        >
                            <div>
                                <div className="flex items-center justify-between gap-2 mb-2.5">
                                    <span className="text-xs font-mono font-semibold px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-700">
                                        {vaccine.vaccine_code}
                                    </span>
                                    <span
                                        className={`text-xs font-semibold px-2.5 py-0.5 rounded-full ${
                                            vaccine.stock === 'ada'
                                                ? 'bg-emerald-50 text-emerald-700'
                                                : 'bg-rose-50 text-rose-700'
                                        }`}
                                    >
                                        {vaccine.stock === 'ada' ? 'Tersedia' : 'Kosong'}
                                    </span>
                                </div>
                                <h3 className="font-bold text-slate-900 text-base flex items-start gap-2">
                                    <Syringe className="h-4 w-4 text-teal-600 shrink-0 mt-1" />
                                    {vaccine.vaccine_name}
                                </h3>
                                <p className="text-xs sm:text-sm text-slate-600 mt-1.5 line-clamp-2">
                                    {vaccine.description}
                                </p>
                            </div>

                            <div className="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                <span className="text-base font-extrabold text-teal-700">
                                    {formatRupiah(vaccine.price)}
                                </span>
                                <div className="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        onClick={() => setDetailVaccine(vaccine)}
                                        className="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50"
                                    >
                                        <Eye className="h-3.5 w-3.5" />
                                        Detail
                                    </button>
                                    {vaccine.stock === 'ada' && (
                                        <Link
                                            to="/pendaftaran-online"
                                            className="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-teal-600 text-white text-xs font-semibold hover:bg-teal-700 transition"
                                        >
                                            <CalendarCheck className="h-3.5 w-3.5" />
                                            Daftar
                                        </Link>
                                    )}
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            ) : (
                <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                    <div className="overflow-x-auto">
                        <table className="w-full text-sm text-left">
                            <thead className="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-600">
                                <tr>
                                    <th className="px-4 py-3">Kode</th>
                                    <th className="px-4 py-3">Nama Vaksin</th>
                                    <th className="px-4 py-3">Harga</th>
                                    <th className="px-4 py-3">Stok</th>
                                    <th className="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {paginated.map((v) => (
                                    <tr key={v.id} className="hover:bg-slate-50/70">
                                        <td className="px-4 py-3 font-mono text-xs font-semibold">{v.vaccine_code}</td>
                                        <td className="px-4 py-3 font-semibold text-slate-900">{v.vaccine_name}</td>
                                        <td className="px-4 py-3 font-bold text-teal-700 whitespace-nowrap">{formatRupiah(v.price)}</td>
                                        <td className="px-4 py-3">
                                            <span
                                                className={`text-xs font-semibold px-2.5 py-0.5 rounded-full ${
                                                    v.stock === 'ada' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'
                                                }`}
                                            >
                                                {v.stock === 'ada' ? 'Tersedia' : 'Kosong'}
                                            </span>
                                        </td>
                                        <td className="px-4 py-3 text-right">
                                            <div className="inline-flex gap-1.5">
                                                <button
                                                    type="button"
                                                    onClick={() => setDetailVaccine(v)}
                                                    className="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold hover:bg-slate-100"
                                                >
                                                    Detail
                                                </button>
                                                {v.stock === 'ada' && (
                                                    <Link
                                                        to="/pendaftaran-online"
                                                        className="px-3 py-1.5 rounded-lg bg-teal-600 text-white text-xs font-semibold hover:bg-teal-700"
                                                    >
                                                        Daftar
                                                    </Link>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            )}

            {/* Pagination */}
            {filtered.length > perPage && (
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 text-xs text-slate-600">
                    <span>
                        Menampilkan {(currentPage - 1) * perPage + 1}–
                        {Math.min(currentPage * perPage, filtered.length)} dari {filtered.length} vaksin
                    </span>
                    <div className="flex items-center gap-1.5 flex-wrap">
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

            {/* Detail Modal */}
            {detailVaccine && (
                <div className="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-lg w-full p-6 shadow-xl relative space-y-4">
                        <button
                            type="button"
                            onClick={() => setDetailVaccine(null)}
                            className="absolute right-4 top-4 p-1.5 rounded-lg text-slate-400 hover:bg-slate-100"
                        >
                            <X className="h-5 w-5" />
                        </button>

                        <div className="flex items-center gap-2">
                            <span className="text-xs font-mono font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700">
                                {detailVaccine.vaccine_code}
                            </span>
                            <span
                                className={`text-xs font-semibold px-2.5 py-1 rounded-full ${
                                    detailVaccine.stock === 'ada'
                                        ? 'bg-emerald-50 text-emerald-700'
                                        : 'bg-rose-50 text-rose-700'
                                }`}
                            >
                                {detailVaccine.stock === 'ada' ? 'Stok Tersedia' : 'Stok Kosong'}
                            </span>
                        </div>

                        <h2 className="text-xl font-extrabold text-slate-900">{detailVaccine.vaccine_name}</h2>
                        <p className="text-sm text-slate-600 whitespace-pre-line leading-relaxed">
                            {detailVaccine.description}
                        </p>

                        <div>
                            <div className="text-xs font-semibold text-slate-500 mb-1.5">Tersedia pada hari:</div>
                            <div className="flex flex-wrap gap-1.5">
                                {detailVaccine.availabilities.map((a) => (
                                    <span
                                        key={a.id}
                                        className="text-xs px-2.5 py-1 rounded-lg bg-teal-50 text-teal-800 font-medium"
                                    >
                                        {a.day}
                                    </span>
                                ))}
                            </div>
                        </div>

                        <div className="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <div className="text-xs text-slate-500">Harga</div>
                                <div className="text-2xl font-extrabold text-teal-700">
                                    {formatRupiah(detailVaccine.price)}
                                </div>
                            </div>
                            {detailVaccine.stock === 'ada' && (
                                <Link
                                    to="/pendaftaran-online"
                                    onClick={() => setDetailVaccine(null)}
                                    className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700"
                                >
                                    <CalendarCheck className="h-4 w-4" />
                                    Daftar Sekarang
                                </Link>
                            )}
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}
