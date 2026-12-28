import React, { useEffect, useMemo, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import {
    AlertCircle,
    Calendar,
    Check,
    CheckCircle2,
    ChevronDown,
    Clock,
    Search,
    Syringe,
    UserCheck,
    X,
} from 'lucide-react';
import { toast } from 'sonner';
import { api, formatDate, formatRupiah, formatTime } from '../../lib/api';
import { useAuth } from '../../context/AuthContext';
import type { Registration, Vaccine } from '../../types';

interface SlotPreview {
    available: boolean;
    day: string;
    next_queue_number?: number;
    estimated_arrival?: string | null;
    reason?: string | null;
    vaccines: Vaccine[];
}

const RELIGIONS = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'];

function addDaysIso(base: Date, days: number): string {
    const d = new Date(base);
    d.setDate(d.getDate() + days);
    const yyyy = d.getFullYear();
    const mm = String(d.getMonth() + 1).padStart(2, '0');
    const dd = String(d.getDate()).padStart(2, '0');
    return `${yyyy}-${mm}-${dd}`;
}

export function OnlineRegistrationPage() {
    const { user, siteInfo, refreshUser } = useAuth();
    const baseDate = useMemo(() => new Date(), []);
    const today = addDaysIso(baseDate, 0);
    const maxDate = addDaysIso(baseDate, 6);

    const selectableDays = useMemo(() => {
        const holidaySet = new Map(
            (siteInfo?.holidays || []).map((h) => [h.holiday.slice(0, 10), h.information || 'Libur'])
        );
        const closedDays = new Set(
            (siteInfo?.working_times || []).filter((w) => !w.is_active).map((w) => w.day)
        );
        const idDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return Array.from({ length: 7 }, (_, i) => {
            const iso = addDaysIso(baseDate, i);
            const d = new Date(iso + 'T00:00:00');
            const idDayName = idDays[d.getDay()];
            const isClosedDay = closedDays.has(idDayName);
            const isHoliday = holidaySet.has(iso) || isClosedDay;
            const holidayReason = holidaySet.get(iso) || (isClosedDay ? `Klinik tutup hari ${idDayName}` : undefined);

            return {
                iso,
                dayShort: d.toLocaleDateString('id-ID', { weekday: 'short' }),
                dateNum: d.getDate(),
                monthShort: d.toLocaleDateString('id-ID', { month: 'short' }),
                isHoliday,
                holidayReason,
            };
        });
    }, [baseDate, siteInfo?.holidays, siteInfo?.working_times]);

    const [arrivalDate, setArrivalDate] = useState(today);
    const [slot, setSlot] = useState<SlotPreview | null>(null);
    const [slotLoading, setSlotLoading] = useState(false);

    const [selectedVaccines, setSelectedVaccines] = useState<number[]>([]);
    const [vaccineDropdownOpen, setVaccineDropdownOpen] = useState(false);
    const [vaccineSearch, setVaccineSearch] = useState('');
    const dropdownRef = useRef<HTMLDivElement>(null);

    useEffect(() => {
        const handleClickOutside = (e: MouseEvent) => {
            if (dropdownRef.current && !dropdownRef.current.contains(e.target as Node)) {
                setVaccineDropdownOpen(false);
            }
        };
        document.addEventListener('mousedown', handleClickOutside);
        return () => document.removeEventListener('mousedown', handleClickOutside);
    }, []);

    const [form, setForm] = useState({
        full_name: '',
        patient_type: 'pasien baru' as 'pasien baru' | 'pasien lama',
        gender: '' as '' | 'Laki-laki' | 'Perempuan',
        child_order: '1',
        religion: '',
        birth_place: '',
        date_of_birth: '',
        whatsapp_number: '',
        nik_number: '',
        kk_number: '',
        parent_name: '',
        parent_nik_number: '',
        payment_method: 'Non Asuransi' as 'Asuransi' | 'Non Asuransi',
        assurance_name: '',
        address: '',
        rt: '',
        rw: '',
        kelurahan: '',
        kecamatan: '',
        city: '',
        province: '',
        notes: '',
    });

    const [submitting, setSubmitting] = useState(false);
    const [createdReg, setCreatedReg] = useState<Registration | null>(null);

    useEffect(() => {
        if (user?.biodata) {
            const b = user.biodata;
            setForm((prev) => ({
                ...prev,
                full_name: b.full_name || prev.full_name,
                gender: (b.gender as '' | 'Laki-laki' | 'Perempuan') || prev.gender,
                child_order: b.child_order ? String(b.child_order) : prev.child_order,
                religion: b.religion || prev.religion,
                birth_place: b.birth_place || prev.birth_place,
                date_of_birth: b.date_of_birth?.slice(0, 10) || prev.date_of_birth,
                whatsapp_number: b.whatsapp_number || prev.whatsapp_number,
                nik_number: b.nik_number || prev.nik_number,
                kk_number: b.kk_number || prev.kk_number,
                parent_name: b.parent_name || prev.parent_name,
                parent_nik_number: b.parent_nik_number || prev.parent_nik_number,
                address: b.address || prev.address,
                rt: b.rt || prev.rt,
                rw: b.rw || prev.rw,
                kelurahan: b.kelurahan || prev.kelurahan,
                kecamatan: b.kecamatan || prev.kecamatan,
                city: b.city || prev.city,
                province: b.province || prev.province,
            }));
        } else if (user) {
            setForm((prev) => ({ ...prev, full_name: prev.full_name || user.name }));
        }
    }, [user]);

    useEffect(() => {
        if (!arrivalDate) return;
        setSlotLoading(true);
        api.get('/public/slot-preview', { params: { date: arrivalDate } })
            .then((res) => {
                setSlot(res.data);
                const validIds = new Set((res.data.vaccines as Vaccine[]).map((v) => v.id));
                setSelectedVaccines((prev) => prev.filter((id) => validIds.has(id)));
            })
            .catch(() => setSlot(null))
            .finally(() => setSlotLoading(false));
    }, [arrivalDate]);

    const toggleVaccine = (id: number) => {
        setSelectedVaccines((prev) =>
            prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id]
        );
    };

    const filteredVaccines = useMemo(() => {
        if (!slot?.vaccines) return [];
        const q = vaccineSearch.trim().toLowerCase();
        if (!q) return slot.vaccines;
        return slot.vaccines.filter(
            (v) =>
                v.vaccine_name.toLowerCase().includes(q) ||
                v.vaccine_code.toLowerCase().includes(q)
        );
    }, [slot, vaccineSearch]);

    const selectedVaccineObjects = useMemo(() => {
        if (!slot?.vaccines) return [];
        return slot.vaccines.filter((v) => selectedVaccines.includes(v.id));
    }, [slot, selectedVaccines]);

    const totalCost = useMemo(() => {
        return selectedVaccineObjects.reduce((sum, v) => sum + Number(v.price), 0);
    }, [selectedVaccineObjects]);

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        if (!user) {
            toast.error('Silakan masuk terlebih dahulu untuk mendaftar.');
            return;
        }
        if (selectedVaccines.length === 0) {
            toast.error('Pilih minimal 1 jenis vaksin.');
            return;
        }
        setSubmitting(true);
        try {
            const res = await api.post('/patient/registrations', {
                ...form,
                child_order: Number(form.child_order),
                arrival_date: arrivalDate,
                vaccines: selectedVaccines,
            });
            setCreatedReg(res.data.registration);
            await refreshUser();
            toast.success(res.data.message);
        } catch (err: any) {
            const errors = err.response?.data?.errors;
            const firstMsg = errors ? (Object.values(errors)[0] as string[])?.[0] : null;
            toast.error(firstMsg || err.response?.data?.message || 'Pendaftaran gagal.');
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div className="mb-6">
                <h1 className="text-2xl sm:text-3xl font-extrabold text-slate-900">Pendaftaran Vaksinasi Online</h1>
                <p className="text-slate-600 text-sm mt-1">
                    Pendaftaran dapat dilakukan mulai hari ini hingga <strong>H+7</strong> dari tanggal sekarang.
                </p>
            </div>

            {!user && (
                <div className="mb-6 bg-amber-50 border border-amber-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div className="flex items-start gap-2.5 text-amber-900 text-sm">
                        <AlertCircle className="h-5 w-5 text-amber-600 shrink-0 mt-0.5" />
                        <span>Anda perlu masuk ke akun terlebih dahulu sebelum mengisi dan mengirim form pendaftaran.</span>
                    </div>
                    <div className="flex gap-2 shrink-0">
                        <Link
                            to="/login"
                            className="px-4 py-2 rounded-xl bg-teal-600 text-white text-xs font-semibold hover:bg-teal-700"
                        >
                            Masuk
                        </Link>
                        <Link
                            to="/register"
                            className="px-4 py-2 rounded-xl bg-white border border-amber-300 text-amber-900 text-xs font-semibold hover:bg-amber-100"
                        >
                            Daftar Akun
                        </Link>
                    </div>
                </div>
            )}

            <form onSubmit={handleSubmit} className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {/* Left / Main Form */}
                <div className="lg:col-span-2 space-y-6">
                    {/* Step 1: H to H+7 Calendar & Slot Preview */}
                    <div className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-4">
                        <div className="flex items-center justify-between">
                            <div className="flex items-center gap-2 text-slate-900 font-bold">
                                <Calendar className="h-5 w-5 text-teal-600" />
                                1. Pilih Hari & Tanggal (H s/d H+7)
                            </div>
                            <span className="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-700">
                                Maksimal H+7
                            </span>
                        </div>

                        {/* Interactive 7-day Calendar Strip */}
                        <div className="grid grid-cols-4 sm:grid-cols-7 gap-2">
                            {selectableDays.map((d) => {
                                const active = arrivalDate === d.iso;
                                return (
                                    <button
                                        key={d.iso}
                                        type="button"
                                        disabled={d.isHoliday}
                                        onClick={() => setArrivalDate(d.iso)}
                                        title={d.isHoliday ? `Libur: ${d.holidayReason}` : d.iso}
                                        className={`p-2 rounded-xl border text-center transition ${
                                            d.isHoliday
                                                ? 'bg-rose-50 border-rose-200 text-rose-400 cursor-not-allowed'
                                                : active
                                                ? 'bg-teal-600 border-teal-600 text-white shadow-sm'
                                                : 'bg-slate-50 border-slate-200 text-slate-700 hover:border-teal-400'
                                        }`}
                                    >
                                        <div className="text-[11px] font-medium opacity-80">{d.dayShort}</div>
                                        <div className="text-base font-extrabold leading-tight">{d.dateNum}</div>
                                        <div className="text-[10px] opacity-80">
                                            {d.isHoliday ? 'Libur' : d.monthShort}
                                        </div>
                                    </button>
                                );
                            })}
                        </div>

                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center pt-1">
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    Tanggal Dipilih (H s/d H+7) *
                                </label>
                                <input
                                    type="date"
                                    min={today}
                                    max={maxDate}
                                    required
                                    value={arrivalDate}
                                    onChange={(e) => setArrivalDate(e.target.value)}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                            </div>

                            {slotLoading ? (
                                <div className="p-3 rounded-xl bg-slate-50 text-xs text-slate-500">
                                    Mengecek ketersediaan jadwal...
                                </div>
                            ) : slot ? (
                                slot.available ? (
                                    <div className="p-3.5 rounded-xl bg-teal-50 border border-teal-200 text-xs text-teal-900 space-y-1">
                                        <div className="font-bold flex items-center gap-1.5">
                                            <Clock className="h-4 w-4 text-teal-600" />
                                            Hari {slot.day} — Tersedia
                                        </div>
                                        <div>
                                            Perkiraan Antrian: <strong>#{slot.next_queue_number}</strong> • Estimasi Hadir:{' '}
                                            <strong>{slot.estimated_arrival} WIB</strong>
                                        </div>
                                    </div>
                                ) : (
                                    <div className="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 font-medium">
                                        {slot.reason || 'Tanggal tidak tersedia.'}
                                    </div>
                                )
                            ) : null}
                        </div>
                    </div>

                    {/* Step 2: Vaccine Selection (Searchable Multi-Select Dropdown) */}
                    <div className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-4">
                        <div className="flex items-center justify-between">
                            <div className="flex items-center gap-2 text-slate-900 font-bold">
                                <Syringe className="h-5 w-5 text-teal-600" />
                                2. Pilih Vaksin ({slot?.day || '-'})
                            </div>
                            <span className="text-xs text-slate-500">{selectedVaccines.length} dipilih</span>
                        </div>

                        {!slot?.available ? (
                            <p className="text-sm text-slate-500">Pilih tanggal yang tersedia untuk melihat daftar vaksin.</p>
                        ) : slot.vaccines.length === 0 ? (
                            <p className="text-sm text-slate-500">Tidak ada vaksin yang tersedia pada hari {slot.day}.</p>
                        ) : (
                            <div className="space-y-3" ref={dropdownRef}>
                                <div className="relative">
                                    <button
                                        type="button"
                                        onClick={() => setVaccineDropdownOpen((o) => !o)}
                                        className="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-left text-sm flex items-center justify-between hover:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500 transition"
                                    >
                                        <span className={selectedVaccines.length > 0 ? 'text-slate-900 font-medium' : 'text-slate-400'}>
                                            {selectedVaccines.length > 0
                                                ? `${selectedVaccines.length} vaksin dipilih — klik untuk ubah`
                                                : 'Pilih satu atau beberapa vaksin...'}
                                        </span>
                                        <ChevronDown
                                            className={`h-4 w-4 text-slate-500 transition-transform ${
                                                vaccineDropdownOpen ? 'rotate-180' : ''
                                            }`}
                                        />
                                    </button>

                                    {vaccineDropdownOpen && (
                                        <div className="absolute z-30 mt-2 w-full bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
                                            <div className="p-2.5 border-b border-slate-100 bg-slate-50">
                                                <div className="relative">
                                                    <Search className="h-4 w-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                                                    <input
                                                        type="text"
                                                        value={vaccineSearch}
                                                        onChange={(e) => setVaccineSearch(e.target.value)}
                                                        placeholder="Cari nama atau kode vaksin..."
                                                        className="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"
                                                    />
                                                </div>
                                            </div>
                                            <div className="max-h-64 overflow-y-auto divide-y divide-slate-100">
                                                {filteredVaccines.length === 0 ? (
                                                    <div className="p-4 text-center text-xs text-slate-500">
                                                        Vaksin tidak ditemukan.
                                                    </div>
                                                ) : (
                                                    filteredVaccines.map((v) => {
                                                        const checked = selectedVaccines.includes(v.id);
                                                        return (
                                                            <button
                                                                type="button"
                                                                key={v.id}
                                                                onClick={() => toggleVaccine(v.id)}
                                                                className={`w-full px-4 py-3 text-left flex items-center justify-between gap-3 hover:bg-teal-50/50 transition ${
                                                                    checked ? 'bg-teal-50/70' : ''
                                                                }`}
                                                            >
                                                                <div className="min-w-0">
                                                                    <div className="flex items-center gap-2">
                                                                        <span className="text-[11px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">
                                                                            {v.vaccine_code}
                                                                        </span>
                                                                        <span className="font-semibold text-sm text-slate-900 truncate">
                                                                            {v.vaccine_name}
                                                                        </span>
                                                                    </div>
                                                                    <div className="text-xs font-bold text-teal-700 mt-0.5">
                                                                        {formatRupiah(v.price)}
                                                                    </div>
                                                                </div>
                                                                <div
                                                                    className={`h-5 w-5 rounded-md border flex items-center justify-center shrink-0 ${
                                                                        checked
                                                                            ? 'bg-teal-600 border-teal-600 text-white'
                                                                            : 'border-slate-300 bg-white'
                                                                    }`}
                                                                >
                                                                    {checked && <Check className="h-3.5 w-3.5" />}
                                                                </div>
                                                            </button>
                                                        );
                                                    })
                                                )}
                                            </div>
                                            <div className="p-2 border-t border-slate-100 bg-slate-50 flex justify-end">
                                                <button
                                                    type="button"
                                                    onClick={() => setVaccineDropdownOpen(false)}
                                                    className="px-3.5 py-1.5 rounded-lg bg-teal-600 text-white text-xs font-semibold hover:bg-teal-700"
                                                >
                                                    Selesai
                                                </button>
                                            </div>
                                        </div>
                                    )}
                                </div>

                                {selectedVaccineObjects.length > 0 && (
                                    <div className="flex flex-wrap gap-2">
                                        {selectedVaccineObjects.map((v) => (
                                            <span
                                                key={v.id}
                                                className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-teal-50 border border-teal-200 text-teal-900 text-xs font-semibold"
                                            >
                                                <span>{v.vaccine_name}</span>
                                                <span className="text-teal-700">({formatRupiah(v.price)})</span>
                                                <button
                                                    type="button"
                                                    onClick={() => toggleVaccine(v.id)}
                                                    className="p-0.5 rounded-full hover:bg-teal-200/70 text-teal-700"
                                                    aria-label={`Hapus ${v.vaccine_name}`}
                                                >
                                                    <X className="h-3.5 w-3.5" />
                                                </button>
                                            </span>
                                        ))}
                                    </div>
                                )}
                            </div>
                        )}
                    </div>

                    {/* Step 3: Complete Patient Biodata */}
                    <div className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-5">
                        <div className="flex items-center justify-between">
                            <div className="flex items-center gap-2 text-slate-900 font-bold">
                                <UserCheck className="h-5 w-5 text-teal-600" />
                                3. Data Pasien & Alamat Lengkap
                            </div>
                            <span className="text-xs text-rose-600 font-medium">* Wajib diisi</span>
                        </div>

                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    Nama Lengkap Pasien <span className="text-rose-600">*</span>
                                </label>
                                <input
                                    required
                                    value={form.full_name}
                                    onChange={(e) => setForm({ ...form, full_name: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    Jenis Pasien <span className="text-rose-600">*</span>
                                </label>
                                <select
                                    required
                                    value={form.patient_type}
                                    onChange={(e) => setForm({ ...form, patient_type: e.target.value as any })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                >
                                    <option value="pasien baru">Pasien Baru</option>
                                    <option value="pasien lama">Pasien Lama</option>
                                </select>
                            </div>

                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    Jenis Kelamin <span className="text-rose-600">*</span>
                                </label>
                                <select
                                    required
                                    value={form.gender}
                                    onChange={(e) => setForm({ ...form, gender: e.target.value as any })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                >
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    Anak ke- <span className="text-rose-600">*</span>
                                </label>
                                <input
                                    type="number"
                                    min={1}
                                    max={30}
                                    required
                                    value={form.child_order}
                                    onChange={(e) => setForm({ ...form, child_order: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                            </div>

                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    Agama <span className="text-rose-600">*</span>
                                </label>
                                <select
                                    required
                                    value={form.religion}
                                    onChange={(e) => setForm({ ...form, religion: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                >
                                    <option value="">-- Pilih Agama --</option>
                                    {RELIGIONS.map((r) => (
                                        <option key={r} value={r}>{r}</option>
                                    ))}
                                </select>
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    Tempat Lahir <span className="text-rose-600">*</span>
                                </label>
                                <input
                                    required
                                    placeholder="Kota kelahiran"
                                    value={form.birth_place}
                                    onChange={(e) => setForm({ ...form, birth_place: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                            </div>

                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    Tanggal Lahir <span className="text-rose-600">*</span>
                                </label>
                                <input
                                    type="date"
                                    required
                                    max={today}
                                    value={form.date_of_birth}
                                    onChange={(e) => setForm({ ...form, date_of_birth: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    No. WhatsApp <span className="text-rose-600">*</span>
                                </label>
                                <input
                                    required
                                    placeholder="62812xxxxxxxx / 0812xxxxxxxx"
                                    value={form.whatsapp_number}
                                    onChange={(e) => setForm({ ...form, whatsapp_number: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                            </div>

                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    Email <span className="text-rose-600">*</span>
                                </label>
                                <input
                                    readOnly
                                    value={user?.email || ''}
                                    placeholder="Login terlebih dahulu"
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-slate-600 text-sm"
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    NIK Pasien <span className="text-rose-600">*</span>
                                </label>
                                <input
                                    required
                                    placeholder="16 digit NIK"
                                    value={form.nik_number}
                                    onChange={(e) => setForm({ ...form, nik_number: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                            </div>

                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    Nama Ibu Pasien <span className="text-rose-600">*</span>
                                </label>
                                <input
                                    required
                                    value={form.parent_name}
                                    onChange={(e) => setForm({ ...form, parent_name: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    NIK Ibu Pasien <span className="text-rose-600">*</span>
                                </label>
                                <input
                                    required
                                    placeholder="16 digit NIK Ibu"
                                    value={form.parent_nik_number}
                                    onChange={(e) => setForm({ ...form, parent_nik_number: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                            </div>

                            <div>
                                <label className="block text-xs font-semibold text-slate-700 mb-1">
                                    Metode Pembayaran <span className="text-rose-600">*</span>
                                </label>
                                <select
                                    required
                                    value={form.payment_method}
                                    onChange={(e) => {
                                        const val = e.target.value as 'Asuransi' | 'Non Asuransi';
                                        setForm({
                                            ...form,
                                            payment_method: val,
                                            assurance_name: val === 'Asuransi' ? form.assurance_name : '',
                                        });
                                    }}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                >
                                    <option value="Non Asuransi">Non Asuransi</option>
                                    <option value="Asuransi">Asuransi</option>
                                </select>
                            </div>
                            {form.payment_method === 'Asuransi' ? (
                                <div>
                                    <label className="block text-xs font-semibold text-slate-700 mb-1">
                                        Nama Asuransi <span className="text-rose-600">*</span>
                                    </label>
                                    <input
                                        required
                                        placeholder="Contoh: Prudential, Allianz, BPJS"
                                        value={form.assurance_name}
                                        onChange={(e) => setForm({ ...form, assurance_name: e.target.value })}
                                        className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                    />
                                </div>
                            ) : (
                                <div>
                                    <label className="block text-xs font-semibold text-slate-700 mb-1">
                                        No. KK (Opsional)
                                    </label>
                                    <input
                                        placeholder="No. Kartu Keluarga"
                                        value={form.kk_number}
                                        onChange={(e) => setForm({ ...form, kk_number: e.target.value })}
                                        className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                    />
                                </div>
                            )}
                        </div>

                        {/* Alamat Lengkap */}
                        <div className="pt-2 border-t border-slate-100 space-y-3">
                            <label className="block text-xs font-semibold text-slate-700">
                                Alamat Lengkap <span className="text-rose-600">*</span>
                            </label>
                            <input
                                required
                                placeholder="Nama jalan, nomor rumah, blok"
                                value={form.address}
                                onChange={(e) => setForm({ ...form, address: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                            <div className="grid grid-cols-2 sm:grid-cols-2 gap-3">
                                <input
                                    required
                                    placeholder="RT *"
                                    value={form.rt}
                                    onChange={(e) => setForm({ ...form, rt: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                                <input
                                    required
                                    placeholder="RW *"
                                    value={form.rw}
                                    onChange={(e) => setForm({ ...form, rw: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                                <input
                                    required
                                    placeholder="Kelurahan *"
                                    value={form.kelurahan}
                                    onChange={(e) => setForm({ ...form, kelurahan: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                                <input
                                    required
                                    placeholder="Kecamatan *"
                                    value={form.kecamatan}
                                    onChange={(e) => setForm({ ...form, kecamatan: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                                <input
                                    required
                                    placeholder="Kab/Kota *"
                                    value={form.city}
                                    onChange={(e) => setForm({ ...form, city: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                                <input
                                    required
                                    placeholder="Provinsi *"
                                    value={form.province}
                                    onChange={(e) => setForm({ ...form, province: e.target.value })}
                                    className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                                />
                            </div>
                        </div>

                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                            <textarea
                                rows={2}
                                value={form.notes}
                                onChange={(e) => setForm({ ...form, notes: e.target.value })}
                                placeholder="Alergi, permintaan khusus, dll."
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                    </div>
                </div>

                {/* Right Summary Card */}
                <div className="lg:col-span-1">
                    <div className="sticky top-24 bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-4">
                        <h2 className="font-bold text-slate-900">Ringkasan Pendaftaran</h2>
                        <div className="text-sm space-y-2 border-b border-slate-100 pb-4">
                            <div className="flex justify-between">
                                <span className="text-slate-500">Tanggal</span>
                                <span className="font-semibold">{formatDate(arrivalDate)}</span>
                            </div>
                            <div className="flex justify-between">
                                <span className="text-slate-500">Perkiraan Antrian</span>
                                <span className="font-semibold">
                                    {slot?.available ? `#${slot.next_queue_number}` : '-'}
                                </span>
                            </div>
                            <div className="flex justify-between">
                                <span className="text-slate-500">Estimasi Hadir</span>
                                <span className="font-semibold">
                                    {slot?.estimated_arrival ? `${slot.estimated_arrival} WIB` : '-'}
                                </span>
                            </div>
                            <div className="flex justify-between">
                                <span className="text-slate-500">Jumlah Vaksin</span>
                                <span className="font-semibold">{selectedVaccines.length} item</span>
                            </div>
                        </div>

                        <div className="flex items-center justify-between">
                            <span className="text-sm font-semibold text-slate-700">Estimasi Biaya</span>
                            <span className="text-xl font-extrabold text-teal-700">{formatRupiah(totalCost)}</span>
                        </div>

                        <button
                            type="submit"
                            disabled={!user || !slot?.available || submitting}
                            className="w-full py-3 rounded-xl bg-teal-600 text-white font-bold text-sm hover:bg-teal-700 disabled:opacity-50 transition shadow-sm"
                        >
                            {submitting ? 'Memproses Pendaftaran...' : 'Konfirmasi Pendaftaran'}
                        </button>
                    </div>
                </div>
            </form>

            {/* Success Ticket Modal */}
            {createdReg && (
                <div className="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl relative">
                        <button
                            onClick={() => setCreatedReg(null)}
                            className="absolute right-4 top-4 p-1.5 rounded-lg text-slate-400 hover:bg-slate-100"
                        >
                            <X className="h-5 w-5" />
                        </button>
                        <div className="text-center">
                            <div className="h-14 w-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-3">
                                <CheckCircle2 className="h-8 w-8" />
                            </div>
                            <h3 className="text-xl font-extrabold text-slate-900">Pendaftaran Berhasil!</h3>
                            <p className="text-xs text-slate-500 mt-1">Simpan kode registrasi atau cek riwayat Anda.</p>
                        </div>

                        <div className="mt-5 bg-slate-50 rounded-2xl p-4 space-y-2 text-sm border border-slate-200">
                            <div className="flex justify-between">
                                <span className="text-slate-500">Kode Registrasi</span>
                                <span className="font-mono font-bold text-teal-700">{createdReg.registration_code}</span>
                            </div>
                            <div className="flex justify-between">
                                <span className="text-slate-500">Nomor Antrian</span>
                                <span className="font-bold">#{createdReg.queue_number}</span>
                            </div>
                            <div className="flex justify-between">
                                <span className="text-slate-500">Tanggal</span>
                                <span className="font-semibold">{formatDate(createdReg.arrival_date)}</span>
                            </div>
                            <div className="flex justify-between">
                                <span className="text-slate-500">Estimasi Hadir</span>
                                <span className="font-semibold">{formatTime(createdReg.estimated_arrival)} WIB</span>
                            </div>
                        </div>

                        <div className="mt-5 flex gap-2">
                            <Link
                                to="/riwayat-pendaftaran"
                                className="flex-1 py-2.5 rounded-xl bg-teal-600 text-white text-center text-sm font-semibold hover:bg-teal-700"
                            >
                                Lihat Riwayat
                            </Link>
                            <button
                                onClick={() => setCreatedReg(null)}
                                className="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                            >
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}
