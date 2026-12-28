import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { LogIn } from 'lucide-react';
import { toast } from 'sonner';
import { api } from '../../lib/api';
import { useAuth } from '../../context/AuthContext';

export function LoginPage() {
    const { refreshUser } = useAuth();
    const navigate = useNavigate();
    const [login, setLogin] = useState('');
    const [password, setPassword] = useState('');
    const [loading, setLoading] = useState(false);

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        setLoading(true);
        try {
            const res = await api.post('/auth/login', { login, password, remember: true });
            await refreshUser();
            toast.success('Login berhasil!');
            const isAdmin = res.data.user?.roles?.includes('admin');
            navigate(isAdmin ? '/admin' : '/pendaftaran-online');
        } catch (err: any) {
            toast.error(err.response?.data?.message || 'Login gagal. Periksa email/password Anda.');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-[75vh] flex items-center justify-center px-4 py-12">
            <div className="w-full max-w-md bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div className="text-center mb-6">
                    <h1 className="text-2xl font-extrabold text-slate-900">Masuk ke Akun</h1>
                    <p className="text-sm text-slate-600 mt-1">Kelola pendaftaran & riwayat vaksinasi Anda</p>
                </div>

                <form onSubmit={handleSubmit} className="space-y-4">
                    <div>
                        <label className="block text-xs font-semibold text-slate-700 mb-1">Email atau Username</label>
                        <input
                            required
                            value={login}
                            onChange={(e) => setLogin(e.target.value)}
                            placeholder="nama@email.com"
                            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                        />
                    </div>
                    <div>
                        <div className="flex items-center justify-between mb-1">
                            <label className="block text-xs font-semibold text-slate-700">Password</label>
                            <Link to="/lupa-password" className="text-xs font-semibold text-teal-600 hover:underline">
                                Lupa password?
                            </Link>
                        </div>
                        <input
                            type="password"
                            required
                            value={password}
                            onChange={(e) => setPassword(e.target.value)}
                            placeholder="••••••••"
                            className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                        />
                    </div>
                    <button
                        type="submit"
                        disabled={loading}
                        className="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 disabled:opacity-50 transition"
                    >
                        <LogIn className="h-4 w-4" />
                        {loading ? 'Memproses...' : 'Masuk'}
                    </button>
                </form>

                <div className="my-5 flex items-center gap-3 text-xs text-slate-400">
                    <div className="h-px flex-1 bg-slate-200" />
                    atau
                    <div className="h-px flex-1 bg-slate-200" />
                </div>

                <a
                    href="/auth/google/redirect"
                    className="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition"
                >
                    Masuk dengan Google
                </a>

                <p className="text-center text-xs text-slate-600 mt-6">
                    Belum punya akun?{' '}
                    <Link to="/register" className="text-teal-600 font-semibold hover:underline">
                        Daftar sekarang
                    </Link>
                </p>
            </div>
        </div>
    );
}
