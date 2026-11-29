import { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import type { ReactNode } from 'react';
import { apiRequest, APP_BASE_PATH, clearToken, getToken, setToken as persistToken } from './api';
import type { Me } from './types';

interface AuthContextValue {
    token: string | null;
    me: Me | null;
    loading: boolean;
    signIn: (token: string, user?: unknown) => Promise<void>;
    signOut: () => void;
    refresh: () => Promise<Me | null>;
}

const AuthContext = createContext<AuthContextValue | null>(null);

function isRecord(value: unknown): value is Record<string, unknown> {
    return typeof value === 'object' && value !== null && !Array.isArray(value);
}

function normalizeMe(value: unknown): Me | null {
    if (!isRecord(value)) return null;

    return {
        id: (value.id as Me['id']) ?? '',
        name: typeof value.name === 'string' ? value.name : 'Member',
        email: typeof value.email === 'string' ? value.email : '',
        church_id: (value.church_id as Me['church_id']) ?? null,
        roles: Array.isArray(value.roles) ? value.roles.map(String) : [],
    };
}

export function AuthProvider({ children }: { children: ReactNode }) {
    const [token, setTokenState] = useState<string | null>(() => getToken());
    const [me, setMe] = useState<Me | null>(null);
    const [loading, setLoading] = useState(false);

    const refresh = useCallback(async (): Promise<Me | null> => {
        const current = getToken();
        if (!current) {
            setTokenState(null);
            setMe(null);
            setLoading(false);
            return null;
        }

        setLoading(true);
        try {
            const result = normalizeMe(await apiRequest<unknown>('/me'));
            setMe(result);
            return result;
        } catch {
            if (getToken() === current) {
                clearToken();
                setTokenState(null);
                setMe(null);
            }
            return null;
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => {
        void refresh();
    }, [refresh]);

    const signIn = useCallback(
        async (nextToken: string, user?: unknown) => {
            persistToken(nextToken);
            setTokenState(nextToken);
            const provided = normalizeMe(user);
            if (provided) setMe(provided);
            await refresh();
        },
        [refresh],
    );

    const signOut = useCallback(() => {
        clearToken();
        setTokenState(null);
        setMe(null);
        window.location.assign(`${APP_BASE_PATH}/app/login`);
    }, []);

    const value = useMemo<AuthContextValue>(
        () => ({ token, me, loading, signIn, signOut, refresh }),
        [token, me, loading, signIn, signOut, refresh],
    );

    return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth(): AuthContextValue {
    const context = useContext(AuthContext);
    if (!context) throw new Error('useAuth must be used inside AuthProvider');
    return context;
}
