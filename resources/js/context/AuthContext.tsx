import React, { createContext, useContext, useEffect, useState } from 'react';
import { api } from '../lib/api';
import type { SiteInfo, User } from '../types';

interface AuthContextValue {
    user: User | null;
    siteInfo: SiteInfo | null;
    loading: boolean;
    isAdmin: boolean;
    refreshUser: () => Promise<void>;
    refreshSiteInfo: () => Promise<void>;
    logout: () => Promise<void>;
}

const AuthContext = createContext<AuthContextValue | undefined>(undefined);

export function AuthProvider({ children }: { children: React.ReactNode }) {
    const [user, setUser] = useState<User | null>(null);
    const [siteInfo, setSiteInfo] = useState<SiteInfo | null>(null);
    const [loading, setLoading] = useState(true);

    const refreshUser = async () => {
        try {
            const res = await api.get('/auth/me');
            setUser(res.data.user);
        } catch {
            setUser(null);
        }
    };

    const refreshSiteInfo = async () => {
        try {
            const res = await api.get('/public/site-info');
            setSiteInfo(res.data);
        } catch {
            // ignore
        }
    };

    useEffect(() => {
        Promise.all([refreshUser(), refreshSiteInfo()]).finally(() => setLoading(false));
    }, []);

    const logout = async () => {
        await api.post('/auth/logout');
        setUser(null);
    };

    const isAdmin = Boolean(user?.roles?.includes('admin'));

    return (
        <AuthContext.Provider value={{ user, siteInfo, loading, isAdmin, refreshUser, refreshSiteInfo, logout }}>
            {children}
        </AuthContext.Provider>
    );
}

export function useAuth() {
    const ctx = useContext(AuthContext);
    if (!ctx) throw new Error('useAuth must be used inside AuthProvider');
    return ctx;
}
