import type { Me } from './types';

export const TOKEN_KEY = 'kingdom_connect_access_token';

function readBasePath(): string {
    const content = document.querySelector('meta[name="app-base"]')?.getAttribute('content');
    if (!content) return '';

    try {
        return new URL(content, window.location.origin).pathname.replace(/\/+$/, '');
    } catch {
        return '';
    }
}

export const APP_BASE_PATH = readBasePath();
const API_BASE = `${APP_BASE_PATH}/api/v1`;

export class ApiError extends Error {
    readonly status: number;
    readonly errors: Record<string, string[]>;

    constructor(message: string, status: number, errors: Record<string, string[]> = {}) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
        this.errors = errors;
    }
}

export interface ApiRequestOptions extends Omit<RequestInit, 'body'> {
    body?: unknown;
    skipUnauthorizedRedirect?: boolean;
}

function isRecord(value: unknown): value is Record<string, unknown> {
    return typeof value === 'object' && value !== null && !Array.isArray(value);
}

function readErrors(value: unknown): Record<string, string[]> {
    if (!isRecord(value) || !isRecord(value.errors)) return {};

    return Object.fromEntries(
        Object.entries(value.errors).map(([field, messages]) => [
            field,
            Array.isArray(messages) ? messages.map(String) : [String(messages)],
        ]),
    );
}

function readMessage(value: unknown, fallback: string): string {
    if (typeof value === 'string' && value.trim() !== '') return value;
    if (!isRecord(value)) return fallback;

    const direct = value.message ?? value.error;
    if (typeof direct === 'string' && direct.trim() !== '') return direct;

    const errors = readErrors(value);
    const first = Object.values(errors)[0]?.[0];
    return first ?? fallback;
}

export function getToken(): string | null {
    try {
        return localStorage.getItem(TOKEN_KEY);
    } catch {
        return null;
    }
}

export function setToken(token: string): void {
    try {
        localStorage.setItem(TOKEN_KEY, token);
    } catch {
        return;
    }
}

export function clearToken(): void {
    try {
        localStorage.removeItem(TOKEN_KEY);
    } catch {
        return;
    }
}

export function extractToken(payload: unknown): string | null {
    if (!isRecord(payload)) return null;

    const candidates = [
        payload.token,
        payload.access_token,
        isRecord(payload.data) ? payload.data.token : null,
        isRecord(payload.data) ? payload.data.access_token : null,
    ];

    return candidates.find((value): value is string => typeof value === 'string' && value.trim() !== '') ?? null;
}

export function extractMe(payload: unknown): Partial<Me> | null {
    if (!isRecord(payload)) return null;
    if (isRecord(payload.data)) return payload.data as unknown as Partial<Me>;
    if (isRecord(payload.user)) return payload.user as unknown as Partial<Me>;
    return payload as unknown as Partial<Me>;
}

export async function apiRequest<T>(path: string, options: ApiRequestOptions = {}): Promise<T> {
    const { skipUnauthorizedRedirect, body, headers: suppliedHeaders, ...rest } = options;
    const headers = new Headers(suppliedHeaders);
    const token = getToken();

    headers.set('Accept', 'application/json');
    headers.set('Cache-Control', 'no-store');
    if (token) headers.set('Authorization', `Bearer ${token}`);

    let serializedBody: string | undefined;
    if (body !== undefined) {
        headers.set('Content-Type', 'application/json');
        serializedBody = JSON.stringify(body);
    }

    const url = `${API_BASE}${path.startsWith('/') ? path : `/${path}`}`;
    const response = await fetch(url, {
        ...rest,
        method: rest.method ?? 'GET',
        headers,
        body: serializedBody,
        credentials: 'same-origin',
        cache: 'no-store',
    });

    const text = await response.text();
    let payload: unknown = null;
    if (text !== '') {
        try {
            payload = JSON.parse(text) as unknown;
        } catch {
            payload = text;
        }
    }

    if (!response.ok) {
        if (response.status === 401 && !skipUnauthorizedRedirect) {
            clearToken();
            if (!window.location.pathname.startsWith(`${APP_BASE_PATH}/app/login`)) {
                window.location.assign(`${APP_BASE_PATH}/app/login`);
            }
        }

        throw new ApiError(
            readMessage(payload, `The request could not be completed (${response.status}).`),
            response.status,
            readErrors(payload),
        );
    }

    return payload as T;
}
