import { useCallback, useEffect, useState } from 'react';
import { ApiError, apiRequest } from '../api';
import type { PaginatedResponse } from '../types';

interface CollectionOptions {
    page?: number;
    search?: string;
    enabled?: boolean;
}

interface CollectionState<T> {
    data: PaginatedResponse<T> | null;
    loading: boolean;
    error: ApiError | null;
}

export function useCollection<T>(path: string, options: CollectionOptions = {}) {
    const { page = 1, search = '', enabled = true } = options;
    const [state, setState] = useState<CollectionState<T>>({ data: null, loading: enabled, error: null });
    const [requestId, setRequestId] = useState(0);

    const reload = useCallback(() => setRequestId((value) => value + 1), []);

    useEffect(() => {
        if (!enabled) {
            setState({ data: null, loading: false, error: null });
            return;
        }

        const controller = new AbortController();
        let active = true;
        const query = new URLSearchParams({ page: String(page), per_page: '25' });
        if (search.trim() !== '') query.set('search', search.trim());

        setState((current) => ({ ...current, loading: true, error: null }));

        apiRequest<PaginatedResponse<T>>(`${path}?${query.toString()}`, { signal: controller.signal })
            .then((data) => {
                if (active) setState({ data, loading: false, error: null });
            })
            .catch((reason: unknown) => {
                if (!active) return;
                const error = reason instanceof ApiError ? reason : new ApiError('Unable to load records.', 0);
                setState({ data: null, loading: false, error });
            });

        return () => {
            active = false;
            controller.abort();
        };
    }, [path, page, search, enabled, requestId]);

    return { ...state, reload };
}
