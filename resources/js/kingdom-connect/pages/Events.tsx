import { useState } from 'react';
import { Link } from 'react-router-dom';
import { ApiError, apiRequest } from '../api';
import { useAuth } from '../auth';
import { CollectionPage, displayValue } from '../components/CollectionPage';
import type { CollectionColumn } from '../components/CollectionPage';
import type { EventRecord } from '../types';

function RegisterButton({ event }: { event: EventRecord }) {
    const { token } = useAuth();
    const [busy, setBusy] = useState(false);
    const [message, setMessage] = useState<string | null>(null);

    if (!token) {
        return (
            <Link to="/app/login" className="font-semibold text-navy underline decoration-gold underline-offset-4">
                Sign in
            </Link>
        );
    }

    const register = async (): Promise<void> => {
        setBusy(true);
        setMessage(null);
        try {
            const result = await apiRequest<{ message?: string }>(`/events/${event.id}/registrations`, {
                method: 'POST',
                body: {},
            });
            setMessage(result.message ?? 'Registered.');
        } catch (error) {
            setMessage(error instanceof ApiError ? error.message : 'Registration could not be completed.');
        } finally {
            setBusy(false);
        }
    };

    return (
        <div className="space-y-1">
            <button
                type="button"
                onClick={() => void register()}
                disabled={busy || event.status === 'cancelled'}
                className="rounded-[2px] border border-navy/20 px-3 py-1.5 text-xs font-semibold text-navy hover:border-gold disabled:opacity-40"
            >
                {busy ? 'Registering…' : 'Register'}
            </button>
            {message && <p className="max-w-[14rem] text-[11px] leading-4 text-ink/55">{message}</p>}
        </div>
    );
}

const columns: readonly CollectionColumn<EventRecord>[] = [
    { key: 'title', label: 'Event' },
    { key: 'starts_at', label: 'Starts' },
    {
        key: 'location',
        label: 'Place',
        render: (event) => (event.is_online ? `Online${event.location ? ` · ${event.location}` : ''}` : displayValue(event.location)),
    },
    { key: 'category', label: 'Category' },
    { key: 'status', label: 'Status' },
    {
        key: 'registration',
        label: 'Registration',
        render: (event) => <RegisterButton event={event} />,
    },
];

export function Events() {
    return (
        <CollectionPage<EventRecord>
            path="/events"
            eyebrow="Gathering"
            title="Events"
            description="Church gatherings and registration are connected to the API so that members see what is actually scheduled."
            columns={columns}
            searchPlaceholder="Search events"
            emptyTitle="No events scheduled"
            emptyDescription="There are no event records available from the API at this time."
        />
    );
}
