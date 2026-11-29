import { BrowserRouter, Route, Routes } from 'react-router-dom';
import { APP_BASE_PATH } from './api';
import { AuthProvider } from './auth';
import { Layout } from './components/Layout';
import { Dashboard } from './pages/Dashboard';
import { Events } from './pages/Events';
import { Fellowship } from './pages/Fellowship';
import { Giving } from './pages/Giving';
import { Login } from './pages/Login';
import { Members } from './pages/Members';
import { NotFound } from './pages/NotFound';
import { Notifications } from './pages/Notifications';
import { Prayer } from './pages/Prayer';
import { Sermons } from './pages/Sermons';
import { Workspace } from './pages/Workspace';

export function App() {
    return (
        <BrowserRouter basename={APP_BASE_PATH || undefined}>
            <AuthProvider>
                <Routes>
                    <Route path="/app/login" element={<Login />} />
                    <Route path="/app" element={<Layout />}>
                        <Route index element={<Workspace />} />
                        <Route path="dashboard" element={<Dashboard />} />
                        <Route path="members" element={<Members />} />
                        <Route path="giving" element={<Giving />} />
                        <Route path="sermons" element={<Sermons />} />
                        <Route path="events" element={<Events />} />
                        <Route path="fellowship" element={<Fellowship />} />
                        <Route path="prayer" element={<Prayer />} />
                        <Route path="notifications" element={<Notifications />} />
                        <Route path="*" element={<NotFound />} />
                    </Route>
                    <Route path="*" element={<NotFound />} />
                </Routes>
            </AuthProvider>
        </BrowserRouter>
    );
}
