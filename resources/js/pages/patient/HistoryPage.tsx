import React, { useEffect, useState } from 'react';
import { Calendar, Save, User as UserIcon } from 'lucide-react';
import { toast } from 'sonner';
import { api, formatDate, formatTime } from '../../lib/api';
import { useAuth } from '../../context/AuthContext';
import type { Registration } from '../../types';

export function HistoryPage() {
    const { refreshUser } = useAuth();
    const [tab, setTab] = useState<'history' | 'biodata'>('history');
    const [registrations, setRegistrations] = useState<Registration[]>([]);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);

    const [biodata, setBiodata] = useState({
        full_name: '',
        gender: '',
        child_order: '',
        religion: '',
        birth_place: '',
        date_of_birth: '',
        whatsapp_number: '',
        nik_number: '',
        kk_number: '',
        parent_name: '',
        parent_nik_number: '',
        address: '',
        rt: '',
        rw: '',
        kelurahan: '',
        kecamatan: '',
        city: '',
        province: '',
    });

    const loadHistory = async () => {
        setLoading(true);
        try {
            const res = await api.get('/patient/history');
            setRegistrations(res.data.registrations?.data || []);
            if (res.data.biodata) {
                const b = res.data.biodata;
                setBiodata({
                    full_name: b.full_name || '',
                    gender: b.gender || '',
                    child_order: b.child_order ? String(b.child_order) : '',
                    religion: b.religion || '',
                    birth_place: b.birth_place || '',
                    date_of_birth: b.date_of_birth?.slice(0, 10) || '',
                    whatsapp_number: b.whatsapp_number || '',
                    nik_number: b.nik_number || '',
                    kk_number: b.kk_number || '',
                    parent_name: b.parent_name || '',
                    parent_nik_number: b.parent_nik_number || '',
                    address: b.address || '',
                    rt: b.rt || '',
                    rw: b.rw || '',
                    kelurahan: b.kelurahan || '',
                    kecamatan: b.kecamatan || '',
                    city: b.city || '',
                    province: b.province || '',
                });
            }
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadHistory();
    }, []);

    const handleSaveBiodata = async (e: React.FormEvent) => {
        e.preventDefault();
        setSaving(true);
        try {
            const res = await api.put('/patient/biodata', {
                ...biodata,
                child_order: biodata.child_order ? Number(biodata.child_order) : null,
            });
            await refreshUser();
            toast.success(res.data.message);
        } catch (err: any) {
            toast.error(err.response?.data?.message || 'Gagal memperbarui biodata.');
        } finally {
            setSaving(false);
        }
    };

    const statusBadge = (status: Registration['status']) => {
        if (status === 'sudah datang') return 'bg-emerald-50 text-emerald-700';
        if (status === 'tidak datang') return 'bg-rose-50 text-rose-700';
        if (status === 'dibatalkan') return 'bg-slate-200 text-slate-700';
        return 'bg-amber-50 text-amber-700';
    };

    const handleCancel = async (id: number) => {
        if (!confirm('Batalkan pendaftaran ini? Slot jadwal akan dibuka kembali untuk pasien lain.')) return;
        try {
            const res = await api.patch(`/patient/registrations/${id}/cancel`);
            toast.success(res.data.message);
            loadHistory();
        } catch (err: any) {
            toast.error(err.response?.data?.message || 'Gagal membatalkan pendaftaran.');
        }
    };

    return (
        <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
            <div>
                <h1 className="text-2xl sm:text-3xl font-extrabold text-slate-900">Akun & Riwayat Pasien</h1>
                <p className="text-slate-600 text-sm mt-1">Pantau status pendaftaran vaksinasi dan perbarui biodata Anda.</p>
            </div>

            <div className="flex gap-2 border-b border-slate-200 pb-2">
                <button
                    onClick={() => setTab('history')}
                    className={`inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition ${
                        tab === 'history' ? 'bg-teal-600 text-white' : 'text-slate-600 hover:bg-slate-100'
                    }`}
                >
                    <Calendar className="h-4 w-4" />
                    Riwayat Pendaftaran
                </button>
                <button
                    onClick={() => setTab('biodata')}
                    className={`inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition ${
                        tab === 'biodata' ? 'bg-teal-600 text-white' : 'text-slate-600 hover:bg-slate-100'
                    }`}
                >
                    <UserIcon className="h-4 w-4" />
                    Biodata Pasien
                </button>
            </div>

            {tab === 'history' ? (
                loading ? (
                    <div className="space-y-3">
                        {[1, 2].map((i) => (
                            <div key={i} className="h-28 bg-white rounded-2xl border border-slate-200 animate-pulse" />
                        ))}
                    </div>
                ) : registrations.length === 0 ? (
                    <div className="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                        Belum ada riwayat pendaftaran vaksinasi.
                    </div>
                ) : (
                    <div className="space-y-4">
                        {registrations.map((reg) => (
                            <div key={reg.id} className="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                                <div className="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <div className="flex items-center gap-2">
                                        <span className="font-mono font-bold text-teal-700 text-sm">
                                            {reg.registration_code}
                                        </span>
                                        <span className="text-xs px-2.5 py-0.5 rounded-lg bg-slate-100 font-semibold text-slate-700">
                                            Antrian #{reg.queue_number}
                                        </span>
                                    </div>
                                    <span className={`text-xs font-semibold px-3 py-1 rounded-full ${statusBadge(reg.status)}`}>
                                        {reg.status}
                                    </span>
                                </div>
                                <div className="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs text-slate-600">
                                    <div>
                                        <strong>Tanggal:</strong> {reg.day}, {formatDate(reg.arrival_date)}
                                    </div>
                                    <div>
                                        <strong>Estimasi Hadir:</strong> {formatTime(reg.estimated_arrival)} WIB
                                    </div>
                                    <div>
                                        <strong>Pembayaran:</strong> {reg.payment_method}
                                    </div>
                                </div>
                                <div className="mt-3 flex flex-wrap items-center justify-between gap-2">
                                    <div className="flex flex-wrap gap-1.5">
                                        {reg.vaccines.map((v) => (
                                            <span
                                                key={v.id}
                                                className="text-xs px-2.5 py-1 rounded-lg bg-teal-50 text-teal-800 font-medium"
                                            >
                                                {v.vaccine_name}
                                            </span>
                                        ))}
                                    </div>
                                    {reg.status === 'belum datang' && (
                                        <button
                                            onClick={() => handleCancel(reg.id)}
                                            className="px-3 py-1.5 rounded-xl bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition"
                                        >
                                            Batalkan Pendaftaran
                                        </button>
                                    )}
                                </div>
                            </div>
                        ))}
                    </div>
                )
            ) : (
                <form
                    onSubmit={handleSaveBiodata}
                    className="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4"
                >
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                            <input
                                required
                                value={biodata.full_name}
                                onChange={(e) => setBiodata({ ...biodata, full_name: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir *</label>
                            <input
                                type="date"
                                required
                                value={biodata.date_of_birth}
                                onChange={(e) => setBiodata({ ...biodata, date_of_birth: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp *</label>
                            <input
                                required
                                value={biodata.whatsapp_number}
                                onChange={(e) => setBiodata({ ...biodata, whatsapp_number: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">NIK Pasien</label>
                            <input
                                value={biodata.nik_number}
                                onChange={(e) => setBiodata({ ...biodata, nik_number: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">No. KK</label>
                            <input
                                value={biodata.kk_number}
                                onChange={(e) => setBiodata({ ...biodata, kk_number: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Nama Ibu Pasien</label>
                            <input
                                value={biodata.parent_name}
                                onChange={(e) => setBiodata({ ...biodata, parent_name: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">NIK Ibu Pasien</label>
                            <input
                                value={biodata.parent_nik_number}
                                onChange={(e) => setBiodata({ ...biodata, parent_nik_number: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin</label>
                            <select
                                value={biodata.gender}
                                onChange={(e) => setBiodata({ ...biodata, gender: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            >
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Anak ke-</label>
                            <input
                                type="number"
                                min={1}
                                value={biodata.child_order}
                                onChange={(e) => setBiodata({ ...biodata, child_order: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Agama</label>
                            <input
                                value={biodata.religion}
                                onChange={(e) => setBiodata({ ...biodata, religion: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Tempat Lahir</label>
                            <input
                                value={biodata.birth_place}
                                onChange={(e) => setBiodata({ ...biodata, birth_place: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div className="sm:col-span-2">
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                            <input
                                value={biodata.address}
                                onChange={(e) => setBiodata({ ...biodata, address: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">RT / RW</label>
                            <div className="grid grid-cols-2 gap-2">
                                <input
                                    placeholder="RT"
                                    value={biodata.rt}
                                    onChange={(e) => setBiodata({ ...biodata, rt: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                                <input
                                    placeholder="RW"
                                    value={biodata.rw}
                                    onChange={(e) => setBiodata({ ...biodata, rw: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                            </div>
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Kelurahan / Kecamatan</label>
                            <div className="grid grid-cols-2 gap-2">
                                <input
                                    placeholder="Kelurahan"
                                    value={biodata.kelurahan}
                                    onChange={(e) => setBiodata({ ...biodata, kelurahan: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                                <input
                                    placeholder="Kecamatan"
                                    value={biodata.kecamatan}
                                    onChange={(e) => setBiodata({ ...biodata, kecamatan: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                            </div>
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Kab/Kota</label>
                            <input
                                value={biodata.city}
                                onChange={(e) => setBiodata({ ...biodata, city: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Provinsi</label>
                            <input
                                value={biodata.province}
                                onChange={(e) => setBiodata({ ...biodata, province: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                    </div>

                    <button
                        type="submit"
                        disabled={saving}
                        className="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 disabled:opacity-50 transition"
                    >
                        <Save className="h-4 w-4" />
                        {saving ? 'Menyimpan...' : 'Simpan Biodata'}
                    </button>
                </form>
            )}
        </div>
    );
}
