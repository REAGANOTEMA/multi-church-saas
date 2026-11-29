export type Role = string;

export interface Me {
    id: number | string;
    name: string;
    email: string;
    church_id: number | string | null;
    roles: Role[];
}

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export interface PaginatedResponse<T> {
    data: T[];
    links: {
        first?: string | null;
        last?: string | null;
        prev?: string | null;
        next?: string | null;
    };
    meta: {
        current_page: number;
        from: number | null;
        last_page: number;
        links?: PaginationLink[];
        path?: string;
        per_page: number;
        to: number | null;
        total: number;
    };
}

export interface DashboardReport {
    members?: number;
    sermons?: number;
    upcoming_events?: number;
    giving_this_month?: number;
    giving_total?: number;
    giving_by_category?: Record<string, number>;
    subscription?: unknown;
}

export interface DashboardResponse {
    church: Record<string, unknown> | null;
    report: DashboardReport | null;
}

export interface MemberRecord {
    id: number | string;
    first_name?: string;
    last_name?: string;
    member_no?: string | null;
    email?: string | null;
    phone?: string | null;
    membership_status?: string | null;
    joined_at?: string | null;
    user?: Record<string, unknown> | null;
}

export interface SermonRecord {
    id: number | string;
    title?: string;
    summary?: string | null;
    scripture_reference?: string | null;
    category?: string | null;
    status?: string | null;
    published_at?: string | null;
    duration_minutes?: number | null;
    media_url?: string | null;
}

export interface EventRecord {
    id: number | string;
    title?: string;
    description?: string | null;
    category?: string | null;
    starts_at?: string | null;
    ends_at?: string | null;
    location?: string | null;
    is_online?: boolean;
    status?: string | null;
}

export interface FellowshipComment {
    id: number | string;
    post_id: number | string;
    parent_id?: number | string | null;
    body?: string;
    author?: { name?: string } | null;
    is_owner?: boolean;
    created_at?: string | null;
    replies?: FellowshipComment[];
}

export interface FellowshipPost {
    id: number | string;
    kind?: string;
    type?: string;
    title?: string | null;
    body?: string;
    scripture_reference?: string | null;
    author?: { name?: string } | null;
    comment_count?: number;
    reactions?: Record<string, number>;
    viewer_reaction?: string | null;
    bookmarked?: boolean;
    created_at?: string | null;
    published_at?: string | null;
}

export interface PrayerRequestRecord {
    id?: number | string;
    title?: string;
    body?: string;
    author?: { name?: string } | null;
    status?: string | null;
    response?: string | null;
    is_public?: boolean;
    pastoral_follow_up?: boolean;
    participant_count?: number;
    participating?: boolean;
    created_at?: string | null;
}

export interface NotificationRecord {
    id: number | string;
    type?: string | null;
    title?: string | null;
    body?: string | null;
    read_at?: string | null;
    sent_at?: string | null;
    created_at?: string | null;
}

export interface TestimonyRecord {
    id: number | string;
    title?: string;
    body?: string;
    scripture_reference?: string | null;
    author?: { name?: string } | null;
    approved_at?: string | null;
    created_at?: string | null;
}

export interface GivingRecord {
    id: number | string;
    donor_name?: string | null;
    category?: string | null;
    amount?: number | string | null;
    currency?: string | null;
    payment_method?: string | null;
    status?: string | null;
    given_at?: string | null;
    receipt_no?: string | null;
    member?: Record<string, unknown> | null;
}

export interface GivingStoreResponse {
    success?: boolean;
    pending?: boolean;
    receipt_no?: string | null;
    status?: string;
    message?: string;
}

export interface LoginResponse {
    token?: string;
    access_token?: string;
    data?: {
        token?: string;
        access_token?: string;
        user?: Partial<Me>;
    };
    user?: Partial<Me>;
}

export type UnknownRecord = Record<string, unknown>;
