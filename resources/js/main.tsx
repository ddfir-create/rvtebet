import React from 'react';
import ReactDOM from 'react-dom/client';
import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { Toaster } from 'sonner';
import { AuthProvider, useAuth } from './context/AuthContext';
import { PublicLayout } from './components/PublicLayout';
import { AdminLayout } from './components/AdminLayout';
import { HomePage } from './pages/public/HomePage';
import { ProfilePage } from './pages/public/ProfilePage';
import { VaccinesPage } from './pages/public/VaccinesPage';
import { SchedulePage } from './pages/public/SchedulePage';
import { ContactPage } from './pages/public/ContactPage';
import { LoginPage } from './pages/public/LoginPage';
import { RegisterPage } from './pages/public/RegisterPage';
import { ForgotPasswordPage } from './pages/public/ForgotPasswordPage';
import { ResetPasswordPage } from './pages/public/ResetPasswordPage';
import { OnlineRegistrationPage } from './pages/patient/OnlineRegistrationPage';
import { HistoryPage } from './pages/patient/HistoryPage';
import { AdminDashboardPage } from './pages/admin/AdminDashboardPage';
import { AdminRegistrationsPage } from './pages/admin/AdminRegistrationsPage';
import { AdminVaccinesPage } from './pages/admin/AdminVaccinesPage';
import { AdminSchedulePage } from './pages/admin/AdminSchedulePage';
import { AdminHolidaysPage } from './pages/admin/AdminHolidaysPage';
import { AdminBlacklistPage } from './pages/admin/AdminBlacklistPage';
import { AdminReportsPage } from './pages/admin/AdminReportsPage';
import { AdminMessagesPage } from './pages/admin/AdminMessagesPage';
import { AdminSettingsPage } from './pages/admin/AdminSettingsPage';

function RequireAuth({ children }: { children: React.ReactNode }) {
    const { user, loading } = useAuth();
    if (loading) return null;
    if (!user) return <Navigate to="/login" replace />;
    return <>{children}</>;
}

function RequireAdmin({ children }: { children: React.ReactNode }) {
    const { user, isAdmin, loading } = useAuth();
    if (loading) return null;
    if (!user) return <Navigate to="/login" replace />;
    if (!isAdmin) return <Navigate to="/" replace />;
    return <>{children}</>;
}

function AppRoutes() {
    return (
        <Routes>
            {/* Public & Patient Routes */}
            <Route path="/" element={<PublicLayout><HomePage /></PublicLayout>} />
            <Route path="/profil" element={<PublicLayout><ProfilePage /></PublicLayout>} />
            <Route path="/vaksin" element={<PublicLayout><VaccinesPage /></PublicLayout>} />
            <Route path="/jadwal" element={<PublicLayout><SchedulePage /></PublicLayout>} />
            <Route path="/contact" element={<PublicLayout><ContactPage /></PublicLayout>} />
            <Route path="/login" element={<PublicLayout><LoginPage /></PublicLayout>} />
            <Route path="/register" element={<PublicLayout><RegisterPage /></PublicLayout>} />
            <Route path="/lupa-password" element={<PublicLayout><ForgotPasswordPage /></PublicLayout>} />
            <Route path="/reset-password" element={<PublicLayout><ResetPasswordPage /></PublicLayout>} />
            <Route path="/pendaftaran-online" element={<PublicLayout><OnlineRegistrationPage /></PublicLayout>} />
            <Route
                path="/riwayat-pendaftaran"
                element={
                    <RequireAuth>
                        <PublicLayout><HistoryPage /></PublicLayout>
                    </RequireAuth>
                }
            />

            {/* Admin Routes */}
            <Route path="/admin" element={<RequireAdmin><AdminLayout><AdminDashboardPage /></AdminLayout></RequireAdmin>} />
            <Route path="/admin/pendaftaran" element={<RequireAdmin><AdminLayout><AdminRegistrationsPage /></AdminLayout></RequireAdmin>} />
            <Route path="/admin/vaksin" element={<RequireAdmin><AdminLayout><AdminVaccinesPage /></AdminLayout></RequireAdmin>} />
            <Route path="/admin/jadwal" element={<RequireAdmin><AdminLayout><AdminSchedulePage /></AdminLayout></RequireAdmin>} />
            <Route path="/admin/hari-libur" element={<RequireAdmin><AdminLayout><AdminHolidaysPage /></AdminLayout></RequireAdmin>} />
            <Route path="/admin/blacklist" element={<RequireAdmin><AdminLayout><AdminBlacklistPage /></AdminLayout></RequireAdmin>} />
            <Route path="/admin/laporan" element={<RequireAdmin><AdminLayout><AdminReportsPage /></AdminLayout></RequireAdmin>} />
            <Route path="/admin/pesan" element={<RequireAdmin><AdminLayout><AdminMessagesPage /></AdminLayout></RequireAdmin>} />
            <Route path="/admin/pengaturan" element={<RequireAdmin><AdminLayout><AdminSettingsPage /></AdminLayout></RequireAdmin>} />

            <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
    );
}

ReactDOM.createRoot(document.getElementById('root')!).render(
    <React.StrictMode>
        <BrowserRouter>
            <AuthProvider>
                <Toaster position="top-right" richColors duration={1000} />
                <AppRoutes />
            </AuthProvider>
        </BrowserRouter>
    </React.StrictMode>
);
