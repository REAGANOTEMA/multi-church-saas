import { useCallback, useEffect, useState } from 'react';
import { ApiError, apiRequest } from '../api';
import { useAuth } from '../auth';
import type { DashboardResponse } from '../types';

export function useDashboard() {
    const { token } = useAuth();
    const [data, setData] = useState<DashboardResponse | null>(null);
    const [error, setError] = useState<ApiError | null>(null);
    const [loading, setLoading] = useState(Boolean(token));
    const [requestId, setRequestId] = useState(0);

    const reload = useCallback(() => setRequestId((value) => value + 1), []);

    useEffect(() => {
        if (!token) {
            setData(null);
            setError(null);
            setLoading(false);
            return;
        }

        const controller = new AbortController();
        let active = true;
        setLoading(true);
        setError(null);

        apiRequest<DashboardResponse>('/dashboard', { signal: controller.signal })
            .then((result) => {
                if (active) setData(result);
            })
            .catch((reason: unknown) => {
                if (!active) return;
                setData(null);
                setError(reason instanceof ApiError ? reason : new ApiError('Unable to load the report.', 0));
            })
            .finally(() => {
                if (active) setLoading(false);
            });

        return () => {
            active = false;
            controller.abort();
        };
    }, [token, requestId]);

    return { data, error, loading, reload, token };
}
