import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowLeft, CheckCircle2, Mail } from 'lucide-react';
import { toast } from 'sonner';
import { api } from '../../lib/api';

export function ForgotPasswordPage() {
    const [email, setEmail] = useState('');
    const [loading, setLoading] = useState(false);
    const [sent, setSent] = useState(false);

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        setLoading(true);
        try {
            const res = await api.post('/auth/forgot-password', { email });
            setSent(true);
            toast.success(res.data.message);
        } catch (err: any) {
            toast.error(err.response?.data?.message || 'Gagal mengirim link reset password.');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-[75vh] flex items-center justify-center px-4 py-12">
            <div className="w-full max-w-md bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div className="text-center mb-6">
                    <h1 className="text-2xl font-extrabold text-slate-900">Lupa Password</h1>
                    <p className="text-sm text-slate-600 mt-1">
                        Masukkan email akun Anda untuk menerima link reset password
                    </p>
                </div>

                {sent ? (
                    <div className="space-y-4">
                        <div className="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex items-start gap-3 text-emerald-900 text-sm">
                            <CheckCircle2 className="h-5 w-5 text-emerald-600 shrink-0 mt-0.5" />
                            <div>
                                <p className="font-semibold">Permintaan Terkirim</p>
                                <p className="mt-1 text-xs leading-relaxed text-emerald-800">
                                    Jika email <strong>{email}</strong> terdaftar, kami telah mengirimkan link untuk
                                    mengatur ulang password Anda. Silakan periksa kotak masuk atau folder spam email
                                    Anda.
                                </p>
                            </div>
                        </div>
                        <button
                            type="button"
                            onClick={() => setSent(false)}
                            className="w-full py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition"
                        >
                            Kirim Ulang ke Email Lain
                        </button>
                    </div>
                ) : (
                    <form onSubmit={handleSubmit} className="space-y-4">
                        <div>
                            <label className="block text-xs font-semibold text-slate-700 mb-1">Email Terdaftar</label>
                            <input
                                type="email"
                                required
                                value={email}
                                onChange={(e) => setEmail(e.target.value)}
                                placeholder="nama@email.com"
                                className="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none"
                            />
                        </div>
                        <button
                            type="submit"
                            disabled={loading}
                            className="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 disabled:opacity-50 transition"
                        >
                            <Mail className="h-4 w-4" />
                            {loading ? 'Mengirim...' : 'Kirim Link Reset Password'}
                        </button>
                    </form>
                )}

                <div className="mt-6 text-center">
                    <Link
                        to="/login"
                        className="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-600 hover:underline"
                    >
                        <ArrowLeft className="h-3.5 w-3.5" />
                        Kembali ke halaman Masuk
                    </Link>
                </div>
            </div>
        </div>
    );
}
