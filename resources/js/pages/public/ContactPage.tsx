import React, { useState } from 'react';
import { Mail, MapPin, Phone, Send } from 'lucide-react';
import { toast } from 'sonner';
import { api } from '../../lib/api';
import { useAuth } from '../../context/AuthContext';
import { ClinicMap, CLINIC_MAPS_DIRECTIONS_URL } from '../../components/ClinicMap';

export function ContactPage() {
    const { siteInfo } = useAuth();
    const [form, setForm] = useState({ name: '', email: '', phone: '', subject: '', message: '' });
    const [submitting, setSubmitting] = useState(false);

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        setSubmitting(true);
        try {
            const res = await api.post('/public/contact', form);
            toast.success(res.data.message);
            setForm({ name: '', email: '', phone: '', subject: '', message: '' });
        } catch (err: any) {
            toast.error(err.response?.data?.message || 'Gagal mengirim pesan.');
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div className="mb-8">
                <h1 className="text-2xl sm:text-3xl font-extrabold text-slate-900">Hubungi Kami</h1>
                <p className="text-slate-600 text-sm mt-1">
                    Ada pertanyaan seputar vaksinasi, jadwal, atau pendaftaran? Kirim pesan kepada tim kami.
                </p>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div className="space-y-4">
                    <div className="bg-white rounded-2xl border border-slate-200 p-5 flex items-start gap-3">
                        <MapPin className="h-5 w-5 text-teal-600 shrink-0 mt-0.5" />
                        <div>
                            <h3 className="font-bold text-slate-900 text-sm">Alamat Klinik</h3>
                            <p className="text-sm text-slate-600 mt-1">{siteInfo?.profile?.address || '-'}</p>
                            <a
                                href={CLINIC_MAPS_DIRECTIONS_URL}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="inline-block text-xs font-semibold text-teal-600 hover:text-teal-700 mt-2"
                            >
                                Petunjuk Arah (Google Maps) →
                            </a>
                        </div>
                    </div>
                    <div className="bg-white rounded-2xl border border-slate-200 p-5 flex items-start gap-3">
                        <Phone className="h-5 w-5 text-teal-600 shrink-0 mt-0.5" />
                        <div>
                            <h3 className="font-bold text-slate-900 text-sm">Telepon / WhatsApp</h3>
                            <p className="text-sm text-slate-600 mt-1">{siteInfo?.profile?.phone_number || '-'}</p>
                        </div>
                    </div>
                    <div className="bg-white rounded-2xl border border-slate-200 p-5 flex items-start gap-3">
                        <Mail className="h-5 w-5 text-teal-600 shrink-0 mt-0.5" />
                        <div>
                            <h3 className="font-bold text-slate-900 text-sm">Email</h3>
                            <p className="text-sm text-slate-600 mt-1">{siteInfo?.profile?.email || '-'}</p>
                        </div>
                    </div>
                </div>

                <form
                    onSubmit={handleSubmit}
                    className="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 space-y-4 shadow-sm"
                >
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                            <input
                                required
                                value={form.name}
                                onChange={(e) => setForm({ ...form, name: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                            <input
                                type="email"
                                required
                                value={form.email}
                                onChange={(e) => setForm({ ...form, email: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                    </div>
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">No. WhatsApp / HP</label>
                            <input
                                value={form.phone}
                                onChange={(e) => setForm({ ...form, phone: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Subjek *</label>
                            <input
                                required
                                value={form.subject}
                                onChange={(e) => setForm({ ...form, subject: e.target.value })}
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                    </div>
                    <div>
                        <label className="block text-xs font-semibold text-slate-700 mb-1">Pesan *</label>
                        <textarea
                            required
                            rows={4}
                            value={form.message}
                            onChange={(e) => setForm({ ...form, message: e.target.value })}
                            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                        />
                    </div>
                    <button
                        type="submit"
                        disabled={submitting}
                        className="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 disabled:opacity-50 transition"
                    >
                        <Send className="h-4 w-4" />
                        {submitting ? 'Mengirim...' : 'Kirim Pesan'}
                    </button>
                </form>
            </div>

            <div className="mt-8">
                <ClinicMap
                    address={siteInfo?.profile?.address}
                    heightClass="h-80 sm:h-96"
                />
            </div>
        </div>
    );
}
