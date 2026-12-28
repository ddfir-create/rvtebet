import React, { useState } from 'react';
import { Link, NavLink, useNavigate } from 'react-router-dom';
import {
    Ban,
    CalendarOff,
    Clock,
    FileSpreadsheet,
    Globe,
    LayoutDashboard,
    LogOut,
    Menu,
    MessageSquare,
    Settings,
    Syringe,
    Users,
    X,
} from 'lucide-react';
import { toast } from 'sonner';
import { useAuth } from '../context/AuthContext';

export function AdminLayout({ children }: { children: React.ReactNode }) {
    const { user, logout } = useAuth();
    const [sidebarOpen, setSidebarOpen] = useState(false);
    const navigate = useNavigate();

    const links = [
        { to: '/admin', label: 'Dashboard', icon: LayoutDashboard, end: true },
        { to: '/admin/pendaftaran', label: 'Antrian Harian', icon: Users },
        { to: '/admin/vaksin', label: 'Data Vaksin', icon: Syringe },
        { to: '/admin/jadwal', label: 'Jam Kerja & Durasi', icon: Clock },
        { to: '/admin/hari-libur', label: 'Hari Libur Klinik', icon: CalendarOff },
        { to: '/admin/blacklist', label: 'Blacklist Pasien', icon: Ban },
        { to: '/admin/laporan', label: 'Laporan & PDF', icon: FileSpreadsheet },
        { to: '/admin/pesan', label: 'Pesan Kontak', icon: MessageSquare },
        { to: '/admin/pengaturan', label: 'Profil & Token WA', icon: Settings },
    ];

    const handleLogout = async () => {
        await logout();
        toast.success('Berhasil keluar.');
        navigate('/login');
    };

    const navContent = (
        <div className="flex flex-col h-full">
            <div className="px-5 py-5 border-b border-slate-800 flex items-center justify-between">
                <div>
                    <span className="text-white font-extrabold text-base block">RV TEBET</span>
                    <span className="text-teal-400 text-xs font-medium">Panel Admin Klinik</span>
                </div>
                <button onClick={() => setSidebarOpen(false)} className="lg:hidden text-slate-400 hover:text-white">
                    <X className="h-5 w-5" />
                </button>
            </div>

            <nav className="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                {links.map((item) => (
                    <NavLink
                        key={item.to}
                        to={item.to}
                        end={item.end}
                        onClick={() => setSidebarOpen(false)}
                        className={({ isActive }) =>
                            `flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition ${
                                isActive
                                    ? 'bg-teal-600 text-white shadow-sm'
                                    : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                            }`
                        }
                    >
                        <item.icon className="h-4 w-4 shrink-0" />
                        {item.label}
                    </NavLink>
                ))}
            </nav>

            <div className="p-3 border-t border-slate-800 space-y-1.5">
                <Link
                    to="/"
                    className="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition"
                >
                    <Globe className="h-4 w-4" />
                    Lihat Portal Publik
                </Link>
                <button
                    onClick={handleLogout}
                    className="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm text-rose-400 hover:bg-rose-950/50 transition"
                >
                    <LogOut className="h-4 w-4" />
                    Keluar ({user?.name})
                </button>
            </div>
        </div>
    );

    return (
        <div className="min-h-screen bg-slate-100 flex">
            {/* Desktop Sidebar */}
            <aside className="hidden lg:block w-64 bg-slate-900 shrink-0 sticky top-0 h-screen">
                {navContent}
            </aside>

            {/* Mobile Drawer */}
            {sidebarOpen && (
                <div className="fixed inset-0 z-50 lg:hidden flex">
                    <div className="fixed inset-0 bg-slate-900/60" onClick={() => setSidebarOpen(false)} />
                    <aside className="relative w-64 bg-slate-900 h-full z-10">{navContent}</aside>
                </div>
            )}

            {/* Main Content */}
            <div className="flex-1 flex flex-col min-w-0">
                <header className="lg:hidden bg-white border-b border-slate-200 px-4 h-14 flex items-center justify-between sticky top-0 z-30">
                    <button onClick={() => setSidebarOpen(true)} className="p-2 rounded-lg text-slate-700 hover:bg-slate-100">
                        <Menu className="h-5 w-5" />
                    </button>
                    <span className="font-bold text-slate-900 text-sm">Admin RV TEBET</span>
                    <div className="w-9" />
                </header>

                <main className="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">{children}</main>
            </div>
        </div>
    );
}
