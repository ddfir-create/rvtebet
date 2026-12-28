import React, { useEffect, useState } from 'react';
import { KeyRound, Save } from 'lucide-react';
import { toast } from 'sonner';
import { api } from '../../lib/api';
import { useAuth } from '../../context/AuthContext';

export function AdminSettingsPage() {
    const { refreshSiteInfo } = useAuth();
    const [profile, setProfile] = useState({ phone_number: '', email: '', address: '' });
    const [logoFile, setLogoFile] = useState<File | null>(null);
    const [token, setToken] = useState('');

    useEffect(() => {
        api.get('/admin/site-profile').then((res) => {
            if (res.data.profile) {
                setProfile({
                    phone_number: res.data.profile.phone_number || '',
                    email: res.data.profile.email || '',
                    address: res.data.profile.address || '',
                });
            }
            setToken(res.data.whatsapp_token || '');
        });
    }, []);

    const saveProfile = async (e: React.FormEvent) => {
        e.preventDefault();
        const fd = new FormData();
        fd.append('phone_number', profile.phone_number);
        fd.append('email', profile.email);
        fd.append('address', profile.address);
        if (logoFile) fd.append('logo', logoFile);

        try {
            const res = await api.post('/admin/site-profile', fd, {
                headers: { 'Content-Type': 'multipart/form-data' },
            });
            await refreshSiteInfo();
            toast.success(res.data.message);
        } catch {
            toast.error('Gagal memperbarui profil klinik.');
        }
    };

    const saveToken = async (e: React.FormEvent) => {
        e.preventDefault();
        try {
            const res = await api.put('/admin/whatsapp-token', { token });
            toast.success(res.data.message);
        } catch {
            toast.error('Gagal menyimpan token WhatsApp.');
        }
    };

    return (
        <div className="space-y-6 max-w-3xl">
            <div>
                <h1 className="text-2xl font-extrabold text-slate-900">Pengaturan Situs & Token WhatsApp</h1>
                <p className="text-sm text-slate-600">Kelola informasi kontak klinik dan integrasi gateway Fonnte.</p>
            </div>

            <form onSubmit={saveProfile} className="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 shadow-xs">
                <h2 className="font-bold text-slate-900">Profil Klinik</h2>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label className="block text-xs font-semibold text-slate-700 mb-1">Telepon / WhatsApp</label>
                        <input
                            required
                            value={profile.phone_number}
                            onChange={(e) => setProfile({ ...profile, phone_number: e.target.value })}
                            className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                        />
                    </div>
                    <div>
                        <label className="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                        <input
                            type="email"
                            required
                            value={profile.email}
                            onChange={(e) => setProfile({ ...profile, email: e.target.value })}
                            className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                        />
                    </div>
                </div>
                <div>
                    <label className="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap</label>
                    <textarea
                        rows={3}
                        required
                        value={profile.address}
                        onChange={(e) => setProfile({ ...profile, address: e.target.value })}
                        className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"
                    />
                </div>
                <div>
                    <label className="block text-xs font-semibold text-slate-700 mb-1">Logo Klinik (Opsional)</label>
                    <input
                        type="file"
                        accept="image/*"
                        onChange={(e) => setLogoFile(e.target.files?.[0] || null)}
                        className="text-xs text-slate-600"
                    />
                </div>
                <button
                    type="submit"
                    className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700"
                >
                    <Save className="h-4 w-4" />
                    Simpan Profil
                </button>
            </form>

            <form onSubmit={saveToken} className="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 shadow-xs">
                <h2 className="font-bold text-slate-900 flex items-center gap-2">
                    <KeyRound className="h-4 w-4 text-teal-600" />
                    Token API WhatsApp (Fonnte)
                </h2>
                <div>
                    <label className="block text-xs font-semibold text-slate-700 mb-1">Fonnte Authorization Token</label>
                    <input
                        type="password"
                        value={token}
                        onChange={(e) => setToken(e.target.value)}
                        placeholder="Masukkan token Fonnte..."
                        className="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm font-mono"
                    />
                </div>
                <button
                    type="submit"
                    className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800"
                >
                    <Save className="h-4 w-4" />
                    Simpan Token
                </button>
            </form>
        </div>
    );
}
