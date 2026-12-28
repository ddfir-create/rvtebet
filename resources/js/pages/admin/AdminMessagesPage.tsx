import React, { useEffect, useState } from 'react';
import { Check, Trash2 } from 'lucide-react';
import { toast } from 'sonner';
import { api, formatDate } from '../../lib/api';

interface ContactMessage {
    id: number;
    name: string;
    email: string;
    phone: string | null;
    subject: string;
    message: string;
    is_read: boolean;
    created_at: string;
}

export function AdminMessagesPage() {
    const [messages, setMessages] = useState<ContactMessage[]>([]);

    const load = async () => {
        const res = await api.get('/admin/contact-messages');
        setMessages(res.data.messages);
    };

    useEffect(() => {
        load();
    }, []);

    const markRead = async (id: number) => {
        await api.patch(`/admin/contact-messages/${id}/read`);
        toast.success('Pesan ditandai sudah dibaca.');
        load();
    };

    const remove = async (id: number) => {
        await api.delete(`/admin/contact-messages/${id}`);
        toast.success('Pesan dihapus.');
        load();
    };

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-extrabold text-slate-900">Pesan Kontak Masuk</h1>
                <p className="text-sm text-slate-600">Pesan dari formulir kontak portal publik.</p>
            </div>

            <div className="space-y-3">
                {messages.length === 0 ? (
                    <div className="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                        Belum ada pesan masuk.
                    </div>
                ) : (
                    messages.map((m) => (
                        <div
                            key={m.id}
                            className={`bg-white rounded-2xl border p-5 shadow-xs ${
                                m.is_read ? 'border-slate-200' : 'border-teal-400 ring-1 ring-teal-200'
                            }`}
                        >
                            <div className="flex items-start justify-between gap-4">
                                <div>
                                    <div className="flex items-center gap-2">
                                        <span className="font-bold text-slate-900">{m.subject}</span>
                                        {!m.is_read && (
                                            <span className="text-[11px] px-2 py-0.5 rounded-full bg-teal-100 text-teal-800 font-semibold">
                                                Baru
                                            </span>
                                        )}
                                    </div>
                                    <div className="text-xs text-slate-500 mt-0.5">
                                        Dari: <strong>{m.name}</strong> ({m.email} {m.phone ? `• ${m.phone}` : ''}) • {formatDate(m.created_at)}
                                    </div>
                                </div>
                                <div className="flex gap-1.5">
                                    {!m.is_read && (
                                        <button
                                            onClick={() => markRead(m.id)}
                                            title="Tandai Dibaca"
                                            className="p-1.5 rounded-lg bg-teal-50 text-teal-700 hover:bg-teal-100"
                                        >
                                            <Check className="h-4 w-4" />
                                        </button>
                                    )}
                                    <button
                                        onClick={() => remove(m.id)}
                                        title="Hapus"
                                        className="p-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100"
                                    >
                                        <Trash2 className="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                            <p className="text-sm text-slate-700 mt-3 whitespace-pre-line">{m.message}</p>
                        </div>
                    ))
                )}
            </div>
        </div>
    );
}
