import React from 'react';
import { HeartPulse, ShieldCheck, Stethoscope, Users } from 'lucide-react';
import { useAuth } from '../../context/AuthContext';
import { CLINIC_MAPS_DIRECTIONS_URL } from '../../components/ClinicMap';

export function ProfilePage() {
    const { siteInfo } = useAuth();

    return (
        <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
            <div className="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 shadow-sm">
                <span className="inline-block px-3 py-1 rounded-full bg-teal-50 text-teal-700 text-xs font-bold mb-3">
                    Tentang Klinik
                </span>
                <h1 className="text-2xl sm:text-4xl font-extrabold text-slate-900">
                    Rumah Vaksinasi Tebet Jakarta Selatan
                </h1>
                <p className="mt-4 text-slate-600 leading-relaxed">
                    Kami adalah klinik utama yang berfokus pada layanan imunisasi dan vaksinasi lengkap untuk bayi, anak-anak, remaja, dewasa, lansia, hingga kebutuhan vaksinasi perjalanan internasional (Umroh, Haji, dan luar negeri).
                </p>

                <div className="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {[
                        {
                            icon: Stethoscope,
                            title: 'Tenaga Medis Berpengalaman',
                            desc: 'Ditangani langsung oleh dokter dan perawat tersertifikasi dengan konsultasi pra-vaksinasi.',
                        },
                        {
                            icon: ShieldCheck,
                            title: 'Rantai Dingin Terjaga',
                            desc: 'Penyimpanan vaksin sesuai standar suhu ketat untuk menjaga efektivitas dan keamanan.',
                        },
                        {
                            icon: HeartPulse,
                            title: 'Ramah Anak & Keluarga',
                            desc: 'Suasana klinik nyaman dan sistem antrian online agar waktu tunggu minimal.',
                        },
                        {
                            icon: Users,
                            title: 'Transparansi Layanan',
                            desc: 'Informasi harga, stok, dan jadwal ketersediaan vaksin dapat diakses kapan saja.',
                        },
                    ].map((item) => (
                        <div key={item.title} className="p-5 rounded-2xl bg-slate-50 border border-slate-200 flex gap-3.5">
                            <item.icon className="h-6 w-6 text-teal-600 shrink-0 mt-0.5" />
                            <div>
                                <h3 className="font-bold text-slate-900 text-sm">{item.title}</h3>
                                <p className="text-xs sm:text-sm text-slate-600 mt-1">{item.desc}</p>
                            </div>
                        </div>
                    ))}
                </div>

                {siteInfo?.profile && (
                    <div className="mt-8 pt-6 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm text-slate-600">
                        <div>
                            <strong>Alamat:</strong> {siteInfo.profile.address}
                        </div>
                        <a
                            href={CLINIC_MAPS_DIRECTIONS_URL}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="inline-flex items-center gap-1.5 text-teal-600 font-semibold hover:text-teal-700 shrink-0"
                        >
                            Buka Rute di Google Maps →
                        </a>
                    </div>
                )}
            </div>
        </div>
    );
}
