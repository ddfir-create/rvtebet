import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import {
    AlertCircle,
    ArrowRight,
    Baby,
    Briefcase,
    Building2,
    CalendarCheck,
    ChevronDown,
    ChevronUp,
    Clock,
    GraduationCap,
    HeartHandshake,
    HeartPulse,
    MessageSquareText,
    Plane,
    School,
    ShieldCheck,
    Sparkles,
    Stethoscope,
    Users,
} from 'lucide-react';
import { useAuth } from '../../context/AuthContext';
import { ClinicMap } from '../../components/ClinicMap';

interface ServiceItem {
    id: string;
    title: string;
    summary: string;
    icon: React.ComponentType<{ className?: string }>;
    description?: string;
    bullets?: string[];
    footerNote?: string;
    tableRows?: Array<{ no: number; vaccine: string; formulation: string }>;
}

const REGISTRATION_STEPS = [
    'Masuk ke akun Anda atau buat akun baru jika belum terdaftar.',
    'Pilih menu pendaftaran online.',
    'Pilih tanggal yang sesuai dengan jadwal yang tersedia untuk vaksinasi.',
    'Tentukan jenis vaksin yang ingin Anda terima sesuai kebutuhan.',
    'Masukkan data diri Anda.',
    'Periksa ringkasan pendaftaran kemudian konfirmasi pendaftaran, Pastikan Anda datang tepat waktu pada jam & tanggal yang telah dipilih untuk vaksinasi',
];

const VACCINATION_SERVICES: ServiceItem[] = [
    {
        id: 'vaksinasi-pranikah',
        title: 'Vaksinasi Pra Nikah',
        summary: 'Pencegahan terjadinya penyakit pada ibu hamil dan calon bayi yang akan dikandungnya nanti.',
        icon: HeartHandshake,
        description:
            'Beberapa vaksin ini diberikan sebelum sang calon ibu hamil, yang berguna untuk mencegah cacat janin atau kelainan kongenital yang mungkin terjadi jika si ibu menderita penyakit tersebut ketika masa kehamilan. Berikut adalah vaksinasi yang dimaksud:',
        bullets: ['MMR/MR', 'Varicella (cacar air)', 'HPV', 'Hepatitis B', 'Tetanus Toksoid'],
    },
    {
        id: 'vaksinasi-kehamilan',
        title: 'Vaksinasi Kehamilan',
        summary: 'Vaksinasi pada kehamilan dapat mencegah risiko yang diperoleh terhadap ibu dan janin.',
        icon: HeartPulse,
        description:
            'Manfaat dari vaksinasi pada wanita hamil lebih besar daripada risiko potensial ketika kecenderungan penyakit yang terpapar lebih besar, ketika infeksi menimbulkan risiko bagi ibu atau janin, dan ketika vaksin yang diberikan cukup aman. Vaksin virus inaktif, vaksin bakteri inaktif, atau toxoid dapat diberikan pada kehamilan (yang tidak boleh diberikan saat hamil adalah vaksin dengan komponen virus hidup). Pemberian vaksin rutin umumnya aman diberikan pada saat kehamilan untuk melindungi bayi sejak bulan-bulan pertama hingga lahir dan mendapat vaksinasi sendiri.',
    },
    {
        id: 'vaksinasi-bayi',
        title: 'Vaksinasi Bayi & Balita',
        summary: 'Berikut adalah vaksin yang tersedia di Rumah Vaksinasi untuk imunisasi anak dan balita.',
        icon: Baby,
        tableRows: [
            { no: 1, vaccine: 'BCG', formulation: 'BCG (Biofarma)' },
            { no: 2, vaccine: 'Polio', formulation: 'Polio (Biofarma)' },
            { no: 3, vaccine: 'Campak', formulation: 'Campak (Biofarma)' },
            { no: 4, vaccine: 'DPaT', formulation: 'Infanrix' },
            { no: 5, vaccine: 'Hib', formulation: 'Hiberix, Act-Hib' },
            { no: 6, vaccine: 'Polio suntik', formulation: 'Imovax' },
            { no: 7, vaccine: 'DPaT-Hib', formulation: 'Infanrix-Hib' },
            { no: 8, vaccine: 'DPT-Hib', formulation: 'Tetrac-Hib' },
            { no: 9, vaccine: 'DPaT-Hib-Polio', formulation: 'Pediacel, Infanrix-Hib-IPV' },
        ],
    },
    {
        id: 'vaksinasi-anak-sekolah',
        title: 'Vaksinasi Anak Sekolah',
        summary: 'Berikut adalah vaksin-vaksin yang tersedia untuk Vaksinasi Anak Usia Sekolah.',
        icon: GraduationCap,
        tableRows: [
            { no: 1, vaccine: 'DPaT', formulation: 'Infanrix' },
            { no: 2, vaccine: 'MMR', formulation: 'Trimovax' },
            { no: 3, vaccine: 'Varicella', formulation: 'Valirix' },
            { no: 4, vaccine: 'Polio', formulation: 'Polio' },
            { no: 5, vaccine: 'Tifoid', formulation: 'Typhim vi' },
            { no: 6, vaccine: 'HPV', formulation: 'Gardasil' },
            { no: 7, vaccine: 'HPV', formulation: 'Cervarix' },
            { no: 8, vaccine: 'Hepatitis B', formulation: 'Euvax Ped, Engerix 0,5' },
            { no: 9, vaccine: 'Hepatitis A', formulation: 'Avaxim Ped, HAVrix Junior' },
        ],
    },
    {
        id: 'vaksinasi-boarding-school',
        title: 'Vaksinasi Boarding School',
        summary: 'Berikut adalah vaksin yang tersedia untuk Vaksinasi Boarding School.',
        icon: School,
        tableRows: [
            { no: 1, vaccine: 'MMR', formulation: 'Trimovax' },
            { no: 2, vaccine: 'Varicella', formulation: 'Valirix' },
            { no: 3, vaccine: 'Hepatitis A', formulation: 'Avaxim Ped / Adult, HAVrix' },
            { no: 4, vaccine: 'Hepatitis B', formulation: 'Engerix 0,5 / Engerix 1, Euvax Ped / Euvax Adult' },
            { no: 5, vaccine: 'Tetanus toksoid', formulation: 'Tetanus toksoid' },
            { no: 6, vaccine: 'Tifoid', formulation: 'Typhim vi' },
        ],
    },
    {
        id: 'vaksinasi-dewasa',
        title: 'Vaksinasi Dewasa',
        summary: 'Jenis vaksin yang direkomendasikan pada orang dewasa (berdasarkan Jadwal Imunisasi Dewasa 2013):',
        icon: Users,
        bullets: [
            'Vaksin Influenza',
            'Vaksin Tetanus, Difteri, Pertusis (Td/Tdap)',
            'Vaksin Varicella (cacar air)',
            'Vaksin Human Papillomavirus (HPV)',
            'Vaksin Zoster',
            'Vaksin Measles/Campak, Mumps/Gondongan, Rubella/Campak Jerman (MMR)',
            'Vaksin Hepatitis A',
            'Vaksin Hepatitis B',
            'Vaksin Typhoid',
            'Vaksin Pneumonia (Pneumokokal Polisakarida PPSV23 & Konjugat 13-valent PCV13)',
            'Vaksin Meningokokal',
            'Vaksin Yellow Fever',
        ],
    },
    {
        id: 'vaksinasi-lansia',
        title: 'Vaksinasi Lansia',
        summary: 'Orang yang berusia di atas 60 tahun (lanjut usia) memiliki kekebalan tubuh yang menurun.',
        icon: ShieldCheck,
        description:
            'Penipisan kulit, berkurangnya refleks batuk, perubahan akibat penuaan, serta penyakit kronik menyebabkan lansia semakin rentan terhadap infeksi. Vaksinasi yang direkomendasikan untuk melindungi lansia antara lain:',
        bullets: ['Influenza', 'Pneumokokus', 'Herpes Zoster'],
    },
    {
        id: 'vaksinasi-tenaga-kesehatan',
        title: 'Vaksinasi Tenaga Kesehatan',
        summary: 'Tenaga kesehatan berpotensi tinggi terpajan oleh pasien ataupun material infeksius.',
        icon: Stethoscope,
        description:
            'Selain menjaga kebersihan dan memakai APD sesuai standar, vaksinasi penting untuk mencegah penyakit akibat kerja pada kalangan tenaga medis. ACIP dan HICPAC merekomendasikan beberapa vaksin untuk tenaga kesehatan, antara lain:',
        bullets: ['Hepatitis B', 'Influenza', 'MMR (Measles, Mumps, Rubella)', 'Varicella'],
    },
    {
        id: 'vaksinasi-perusahaan',
        title: 'Vaksinasi Perusahaan',
        summary: 'Vaksinasi ini diberikan pada karyawan sebagai usaha preventif untuk mencegah penyakit.',
        icon: Briefcase,
        description:
            'Vaksinasi karyawan membantu menurunkan angka absensi akibat penyakit tertentu. Beberapa vaksin yang dapat diberikan:',
        bullets: ['Influenza', 'Hepatitis B', 'Hepatitis A', 'HPV', 'Tifoid'],
    },
    {
        id: 'vaksinasi-csr-perusahaan',
        title: 'Vaksinasi CSR Perusahaan',
        summary:
            'Perusahaan yang ingin mengadakan vaksinasi massal untuk karyawannya dapat menghubungi kami untuk detail lebih lanjut.',
        icon: Building2,
    },
    {
        id: 'vaksinasi-perjalanan',
        title: 'Vaksinasi Perjalanan',
        summary:
            'Vaksinasi perjalanan adalah vaksin yang dibutuhkan, baik yang sifatnya diwajibkan ataupun direkomendasikan.',
        icon: Plane,
        description:
            'Diperuntukkan bagi seseorang yang akan melakukan perjalanan khususnya ke wilayah endemis, untuk mencegah penularan penyakit antar negara. Berbagai vaksin perjalanan di antaranya:',
        bullets: [
            'Meningitis',
            'Yellow Fever',
            'Japanese Encephalitis',
            'Hepatitis A',
            'Hepatitis B',
            'Demam Tifoid',
            'Influenza',
        ],
        footerNote: 'Seluruh vaksin di atas tersedia di Rumah Vaksinasi.',
    },
];

export function HomePage() {
    const { siteInfo } = useAuth();
    const [expandedService, setExpandedService] = useState<string | null>(null);

    return (
        <div>
            {/* Hero Section */}
            <section className="relative overflow-hidden bg-gradient-to-br from-teal-700 via-teal-800 to-slate-900 text-white">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
                    <div className="max-w-3xl">
                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-teal-100 text-xs font-medium mb-6">
                            <Sparkles className="h-3.5 w-3.5" />
                            Sistem Antrian Online & Notifikasi WhatsApp Otomatis
                        </div>
                        <h1 className="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                            Vaksinasi Nyaman, Terjadwal, dan Tanpa Antre Lama
                        </h1>
                        <p className="mt-4 text-base sm:text-lg text-teal-100/90 leading-relaxed">
                            Rumah Vaksinasi Tebet Jakarta Selatan menghadirkan pendaftaran vaksinasi online dengan estimasi jam kedatangan otomatis dan pengingat langsung ke WhatsApp Anda.
                        </p>
                        <div className="mt-8 flex flex-col sm:flex-row gap-3">
                            <Link
                                to="/pendaftaran-online"
                                className="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white text-teal-800 font-bold text-sm hover:bg-teal-50 shadow-lg transition"
                            >
                                <CalendarCheck className="h-5 w-5" />
                                Daftar Vaksinasi Sekarang
                            </Link>
                            <Link
                                to="/vaksin"
                                className="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-teal-600/40 border border-white/25 text-white font-semibold text-sm hover:bg-teal-600/60 transition"
                            >
                                Lihat Katalog Vaksin
                                <ArrowRight className="h-4 w-4" />
                            </Link>
                        </div>
                    </div>
                </div>
            </section>

            {/* Value Props */}
            <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
                <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div className="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex items-start gap-4">
                        <div className="h-11 w-11 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                            <Clock className="h-6 w-6" />
                        </div>
                        <div>
                            <h3 className="font-bold text-slate-900">Estimasi Waktu Presisi</h3>
                            <p className="text-sm text-slate-600 mt-1">
                                Rata-rata layanan {siteInfo?.service_duration || 7} menit per pasien dengan perhitungan otomatis.
                            </p>
                        </div>
                    </div>
                    <div className="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex items-start gap-4">
                        <div className="h-11 w-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <MessageSquareText className="h-6 w-6" />
                        </div>
                        <div>
                            <h3 className="font-bold text-slate-900">Notifikasi WhatsApp</h3>
                            <p className="text-sm text-slate-600 mt-1">
                                Kode registrasi, nomor antrian, dan estimasi jam hadir langsung dikirim ke WhatsApp Anda.
                            </p>
                        </div>
                    </div>
                    <div className="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex items-start gap-4">
                        <div className="h-11 w-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                            <ShieldCheck className="h-6 w-6" />
                        </div>
                        <div>
                            <h3 className="font-bold text-slate-900">Vaksin Resmi & Terjamin</h3>
                            <p className="text-sm text-slate-600 mt-1">
                                Cek ketersediaan stok dan hari layanan setiap vaksin secara real-time sebelum berkunjung.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {/* Tata Cara Pendaftaran Online */}
            <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
                <div className="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 shadow-sm">
                    <div className="max-w-2xl mb-8">
                        <span className="inline-block text-xs font-semibold px-3 py-1 rounded-full bg-teal-50 text-teal-700 border border-teal-100 mb-3">
                            Pendaftaran Online
                        </span>
                        <h2 className="text-2xl sm:text-3xl font-extrabold text-slate-900">
                            Tata Cara Pendaftaran Online
                        </h2>
                        <p className="text-sm sm:text-base text-slate-600 mt-2">
                            Pendaftaran online vaksinasi memberikan kemudahan bagi masyarakat untuk mendaftar vaksinasi
                            kapan saja &amp; di mana saja tanpa harus antre.
                        </p>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        {REGISTRATION_STEPS.map((step, index) => (
                            <div
                                key={index}
                                className="rounded-2xl bg-slate-50 border border-slate-200/80 p-5 flex items-start gap-3.5"
                            >
                                <span className="h-8 w-8 rounded-xl bg-teal-600 text-white font-bold text-sm flex items-center justify-center shrink-0">
                                    {index + 1}
                                </span>
                                <p className="text-sm text-slate-700 leading-relaxed">{step}</p>
                            </div>
                        ))}
                    </div>

                    <div className="mt-6 bg-sky-50 border border-sky-200 rounded-2xl p-4 sm:p-5 flex items-start gap-3">
                        <AlertCircle className="h-5 w-5 text-sky-600 shrink-0 mt-0.5" />
                        <div className="text-sky-950 text-sm leading-relaxed space-y-3">
                            <p>
                                <strong>Pemberitahuan!</strong> Untuk kedatangan <strong>WEEKDAY (Hari Kerja)</strong>{' '}
                                disarankan mendaftar pada hari H kedatangan. Sedangkan untuk{' '}
                                <strong>WEEKEND (Hari Libur)</strong> bisa mendaftar 3 hari sebelum kedatangan. Untuk{' '}
                                <strong>e-ICV</strong> Wajib mengunduh Aplikasi <strong>SATU SEHAT</strong> sebelum
                                sampai Klinik kami.
                            </p>
                            <div className="border-t border-sky-200/80 pt-3">
                                <p className="font-semibold mb-1.5">
                                    Untuk Vaksinasi Perjalanan Keluar Negeri (yang menggunakan Buku Kuning ICV atau
                                    e-ICV) mohon membawa persyaratan :
                                </p>
                                <ul className="list-disc list-inside space-y-0.5">
                                    <li>Membawa Paspor Asli / KTP Asli</li>
                                    <li>Membawa Fotokopi KTP</li>
                                    <li>Membawa Fotokopi Paspor (jika ada nama tambahan di paspor dilampirkan juga)</li>
                                    <li>Unduh Aplikasi Satu Sehat dengan akun aktif</li>
                                    <li>Email (gmail) aktif</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Layanan Vaksinasi */}
            <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20 pb-8">
                <div className="text-center max-w-xl mx-auto mb-10">
                    <span className="inline-block text-xs font-semibold px-3 py-1 rounded-full bg-teal-50 text-teal-700 border border-teal-100 mb-3">
                        Layanan
                    </span>
                    <h2 className="text-2xl sm:text-3xl font-extrabold text-slate-900">Layanan Vaksinasi</h2>
                    <p className="text-sm text-slate-600 mt-2">
                        Klik kartu layanan di bawah untuk melihat rincian jenis vaksin yang tersedia.
                    </p>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 items-start">
                    {VACCINATION_SERVICES.map((service) => {
                        const Icon = service.icon;
                        const hasDetails = Boolean(service.description || service.bullets || service.tableRows);
                        const isOpen = expandedService === service.id;

                        return (
                            <div
                                key={service.id}
                                className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs hover:shadow-md transition"
                            >
                                <div className="h-12 w-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center mb-4">
                                    <Icon className="h-6 w-6" />
                                </div>
                                <h3 className="text-lg font-bold text-slate-900 mb-2">{service.title}</h3>
                                <p className="text-sm text-slate-600 leading-relaxed">{service.summary}</p>

                                {hasDetails && (
                                    <button
                                        type="button"
                                        onClick={() => setExpandedService(isOpen ? null : service.id)}
                                        className="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-teal-700 hover:text-teal-800"
                                    >
                                        {isOpen ? (
                                            <>
                                                Tutup Detail <ChevronUp className="h-4 w-4" />
                                            </>
                                        ) : (
                                            <>
                                                Lihat Detail <ChevronDown className="h-4 w-4" />
                                            </>
                                        )}
                                    </button>
                                )}

                                {isOpen && (
                                    <div className="mt-4 pt-4 border-t border-slate-100 text-xs text-slate-700 space-y-3">
                                        {service.description && (
                                            <p className="leading-relaxed text-slate-600">{service.description}</p>
                                        )}
                                        {service.bullets && (
                                            <ul className="list-disc list-inside space-y-1 text-slate-700">
                                                {service.bullets.map((item) => (
                                                    <li key={item}>{item}</li>
                                                ))}
                                            </ul>
                                        )}
                                        {service.tableRows && (
                                            <div className="overflow-x-auto">
                                                <table className="w-full text-left border-collapse border border-slate-200 text-xs">
                                                    <thead className="bg-slate-50 text-slate-700">
                                                        <tr>
                                                            <th className="border border-slate-200 px-2.5 py-1.5">NO</th>
                                                            <th className="border border-slate-200 px-2.5 py-1.5">VAKSIN</th>
                                                            <th className="border border-slate-200 px-2.5 py-1.5">SEDIAAN</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        {service.tableRows.map((row) => (
                                                            <tr key={`${row.no}-${row.vaccine}`}>
                                                                <td className="border border-slate-200 px-2.5 py-1.5">{row.no}</td>
                                                                <td className="border border-slate-200 px-2.5 py-1.5 font-medium">
                                                                    {row.vaccine}
                                                                </td>
                                                                <td className="border border-slate-200 px-2.5 py-1.5">
                                                                    {row.formulation}
                                                                </td>
                                                            </tr>
                                                        ))}
                                                    </tbody>
                                                </table>
                                            </div>
                                        )}
                                        {service.footerNote && (
                                            <p className="font-semibold text-teal-700">{service.footerNote}</p>
                                        )}
                                    </div>
                                )}
                            </div>
                        );
                    })}
                </div>

                <div className="text-center mt-8">
                    <Link
                        to="/vaksin"
                        className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 transition"
                    >
                        Lihat Semua Katalog Vaksin
                        <ArrowRight className="h-4 w-4" />
                    </Link>
                </div>
            </section>

            {/* Clinic Map & Directions */}
            <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14">
                <div className="mb-6">
                    <h2 className="text-2xl sm:text-3xl font-extrabold text-slate-900">Lokasi & Rute Klinik</h2>
                    <p className="text-slate-600 text-sm mt-1">
                        Gunakan Google Maps di bawah ini untuk mendapatkan rute langsung menuju Rumah Vaksinasi Tebet.
                    </p>
                </div>
                <ClinicMap
                    address={
                        siteInfo?.profile?.address ||
                        'Jl. Tebet Barat Dalam Raya IX No.52 Lantai 2, RT.6/RW.4, Tebet Barat, Kecamatan Tebet, Kota Jakarta Selatan'
                    }
                    heightClass="h-80 sm:h-96"
                />
            </section>
        </div>
    );
}
