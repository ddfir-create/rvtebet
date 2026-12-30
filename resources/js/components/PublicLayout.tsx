import React, { useState } from 'react';
import { Link, NavLink, useNavigate } from 'react-router-dom';
import {
    CalendarCheck,
    LogOut,
    Menu,
    Phone,
    ShieldCheck,
    Syringe,
    User as UserIcon,
    X,
    LayoutDashboard,
    History,
    MapPin,
    Mail,
} from 'lucide-react';
import { toast } from 'sonner';
import { useAuth } from '../context/AuthContext';
import { CLINIC_MAPS_DIRECTIONS_URL } from './ClinicMap';

export function PublicLayout({ children }: { children: React.ReactNode }) {
    const { user, siteInfo, isAdmin, logout } = useAuth();
    const [mobileOpen, setMobileOpen] = useState(false);
    const navigate = useNavigate();

    const handleLogout = async () => {
        await logout();
        toast.success('Anda telah keluar.');
        setMobileOpen(false);
        navigate('/');
    };

    const navItems = [
        { to: '/', label: 'Beranda' },
        { to: '/profil', label: 'Profil' },
        { to: '/vaksin', label: 'Katalog Vaksin' },
        { to: '/jadwal', label: 'Jadwal & Libur' },
        { to: '/contact', label: 'Kontak' },
    ];

    const navLinkClass = ({ isActive }: { isActive: boolean }) =>
        `px-3 py-2 rounded-lg text-sm font-medium transition-colors ${isActive
            ? 'bg-teal-50 text-teal-700'
            : 'text-slate-600 hover:text-teal-700 hover:bg-slate-100'
        }`;

    return (
        <div className="min-h-screen flex flex-col bg-slate-50">
            {/* Top Bar */}
            <header className="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex items-center justify-between h-16">
                        <Link to="/" className="flex items-center gap-2.5">
                            <div className="h-10 w-10 rounded-xl bg-teal-600 text-white flex items-center justify-center shadow-sm">
                                <Syringe className="h-5 w-5" />
                            </div>
                            <div className="leading-tight">
                                <span className="block font-bold text-slate-900 text-sm sm:text-base">
                                    Rumah Vaksinasi
                                </span>
                                <span className="block text-[11px] font-medium text-teal-600">
                                    Tebet Jakarta Selatan
                                </span>
                            </div>
                        </Link>

                        {/* Desktop Nav */}
                        <nav className="hidden md:flex items-center gap-1">
                            {navItems.map((item) => (
                                <NavLink key={item.to} to={item.to} className={navLinkClass} end={item.to === '/'}>
                                    {item.label}
                                </NavLink>
                            ))}
                        </nav>

                        {/* Desktop Actions */}
                        <div className="hidden md:flex items-center gap-2.5">
                            <Link
                                to="/pendaftaran-online"
                                className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 shadow-sm transition"
                            >
                                <CalendarCheck className="h-4 w-4" />
                                Daftar Online
                            </Link>

                            {user ? (
                                <div className="flex items-center gap-2 pl-2 border-l border-slate-200">
                                    {isAdmin && (
                                        <Link
                                            to="/admin"
                                            className="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition"
                                        >
                                            <LayoutDashboard className="h-3.5 w-3.5" />
                                            Admin
                                        </Link>
                                    )}
                                    <Link
                                        to="/riwayat-pendaftaran"
                                        className="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200 transition"
                                    >
                                        <History className="h-3.5 w-3.5" />
                                        Riwayat
                                    </Link>
                                    <button
                                        onClick={handleLogout}
                                        title="Keluar"
                                        className="p-2 rounded-xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition"
                                    >
                                        <LogOut className="h-4 w-4" />
                                    </button>
                                </div>
                            ) : (
                                <Link
                                    to="/login"
                                    className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-100 transition"
                                >
                                    <UserIcon className="h-4 w-4" />
                                    Masuk
                                </Link>
                            )}
                        </div>

                        {/* Mobile Hamburger */}
                        <button
                            onClick={() => setMobileOpen(!mobileOpen)}
                            className="md:hidden p-2 rounded-xl text-slate-700 hover:bg-slate-100"
                            aria-label="Toggle Menu"
                        >
                            {mobileOpen ? <X className="h-6 w-6" /> : <Menu className="h-6 w-6" />}
                        </button>
                    </div>
                </div>

                {/* Mobile Drawer */}
                {mobileOpen && (
                    <div className="md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-2 shadow-lg">
                        {navItems.map((item) => (
                            <NavLink
                                key={item.to}
                                to={item.to}
                                end={item.to === '/'}
                                onClick={() => setMobileOpen(false)}
                                className={({ isActive }) =>
                                    `block px-3 py-2.5 rounded-xl text-sm font-medium ${isActive ? 'bg-teal-50 text-teal-700' : 'text-slate-700 hover:bg-slate-100'
                                    }`
                                }
                            >
                                {item.label}
                            </NavLink>
                        ))}
                        <div className="pt-2 border-t border-slate-200 space-y-2">
                            <Link
                                to="/pendaftaran-online"
                                onClick={() => setMobileOpen(false)}
                                className="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-teal-600 text-white text-sm font-semibold"
                            >
                                <CalendarCheck className="h-4 w-4" />
                                Daftar Vaksinasi Online
                            </Link>
                            {user ? (
                                <>
                                    {isAdmin && (
                                        <Link
                                            to="/admin"
                                            onClick={() => setMobileOpen(false)}
                                            className="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold"
                                        >
                                            <LayoutDashboard className="h-4 w-4" />
                                            Panel Admin
                                        </Link>
                                    )}
                                    <Link
                                        to="/riwayat-pendaftaran"
                                        onClick={() => setMobileOpen(false)}
                                        className="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold"
                                    >
                                        <History className="h-4 w-4" />
                                        Riwayat & Biodata
                                    </Link>
                                    <button
                                        onClick={handleLogout}
                                        className="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl text-rose-600 bg-rose-50 text-sm font-semibold"
                                    >
                                        <LogOut className="h-4 w-4" />
                                        Keluar ({user.name})
                                    </button>
                                </>
                            ) : (
                                <Link
                                    to="/login"
                                    onClick={() => setMobileOpen(false)}
                                    className="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold"
                                >
                                    <UserIcon className="h-4 w-4" />
                                    Masuk / Daftar Akun
                                </Link>
                            )}
                        </div>
                    </div>
                )}
            </header>

            {/* Main Content */}
            <main className="flex-1">{children}</main>

            {/* Footer */}
            <footer className="bg-slate-900 text-slate-300 mt-16">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <div className="flex items-center gap-2.5 text-white mb-3">
                            <ShieldCheck className="h-6 w-6 text-teal-400" />
                            <span className="font-bold text-lg">Rumah Vaksinasi Tebet</span>
                        </div>
                        <p className="text-sm text-slate-400 leading-relaxed">
                            Layanan vaksinasi terpercaya untuk anak, dewasa, dan perjalanan internasional dengan sistem antrian online yang transparan dan nyaman.
                        </p>
                    </div>
                    <div>
                        <h3 className="text-white font-semibold mb-3">Kontak Klinik</h3>
                        <ul className="space-y-2 text-sm text-slate-400">
                            <li className="flex items-start gap-2">
                                <MapPin className="h-4 w-4 text-teal-400 shrink-0 mt-0.5" />
                                <a
                                    href={CLINIC_MAPS_DIRECTIONS_URL}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="hover:text-teal-400 transition"
                                    title="Buka rute di Google Maps"
                                >
                                    {siteInfo?.profile?.address || 'Jl. Tebet Barat Dalam Raya IX No.52 Lantai 2, RT.6/RW.4, Tebet Barat, Kecamatan Tebet, Kota Jakarta Selatan'}
                                </a>
                            </li>
                            <li className="flex items-center gap-2">
                                <Phone className="h-4 w-4 text-teal-400 shrink-0" />
                                <span>{siteInfo?.profile?.phone_number || '+62 889-8998-8760'}</span>
                            </li>
                            <li className="flex items-center gap-2">
                                <Mail className="h-4 w-4 text-teal-400 shrink-0" />
                                <span>{siteInfo?.profile?.email || '-'}</span>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h3 className="text-white font-semibold mb-3">Tautan Cepat</h3>
                        <div className="grid grid-cols-2 gap-2 text-sm">
                            <Link to="/vaksin" className="hover:text-teal-400 transition">Daftar Vaksin</Link>
                            <Link to="/jadwal" className="hover:text-teal-400 transition">Jam Operasional</Link>
                            <Link to="/pendaftaran-online" className="hover:text-teal-400 transition">Pendaftaran Online</Link>
                            <Link to="/contact" className="hover:text-teal-400 transition">Hubungi Kami</Link>
                        </div>
                    </div>
                </div>
                <div className="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
                    © {new Date().getFullYear()} Rumah Vaksinasi Tebet Jakarta Selatan. All rights reserved.
                </div>
            </footer>
        </div>
    );
}
