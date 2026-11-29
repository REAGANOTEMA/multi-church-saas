export type NavKey =
    | 'overview'
    | 'dashboard'
    | 'members'
    | 'giving'
    | 'sermons'
    | 'events'
    | 'fellowship'
    | 'prayer'
    | 'notifications';

export interface NavItem {
    key: NavKey;
    to: string;
    label: string;
    description: string;
    icon: string;
    roles?: readonly string[];
}

const MEMBERS_ROLES = [
    'super_admin', 'senior_pastor', 'associate_pastor', 'pastor', 'church_admin', 'church_secretary',
    'finance_director', 'treasurer', 'accountant', 'auditor', 'membership_officer', 'ministry_leader',
    'department_leader', 'youth_leader', 'childrens_leader', 'volunteer', 'member',
] as const;

const GIVING_ROLES = [
    'super_admin', 'senior_pastor', 'associate_pastor', 'pastor', 'church_admin',
    'finance_director', 'treasurer', 'accountant', 'auditor',
] as const;

const SERMON_ROLES = [
    'super_admin', 'senior_pastor', 'associate_pastor', 'pastor', 'church_admin', 'church_secretary',
    'ministry_leader', 'media_team', 'worship_team', 'member', 'visitor',
] as const;

const EVENT_ROLES = [
    'super_admin', 'senior_pastor', 'associate_pastor', 'church_admin', 'church_secretary',
    'ministry_leader', 'department_leader', 'media_team', 'worship_team', 'youth_leader', 'childrens_leader',
] as const;

const FELLOWSHIP_ROLES = [
    'super_admin', 'senior_pastor', 'associate_pastor', 'pastor', 'church_admin', 'church_secretary',
    'finance_director', 'treasurer', 'accountant', 'auditor', 'membership_officer', 'ministry_leader',
    'department_leader', 'media_team', 'worship_team', 'youth_leader', 'childrens_leader', 'volunteer',
    'member', 'visitor', 'donor',
] as const;

const NOTIFICATION_ROLES = [
    'super_admin', 'senior_pastor', 'church_admin', 'church_secretary', 'media_team',
] as const;

export const NAV_ITEMS: readonly NavItem[] = [
    {
        key: 'overview',
        to: '/app',
        label: 'Overview',
        description: 'Your kingdom work at a glance',
        icon: 'M4 10.5 12 4l8 6.5V20H4v-9.5Zm5 9.5v-6h6v6',
    },
    {
        key: 'dashboard',
        to: '/app/dashboard',
        label: 'Dashboard',
        description: 'Church reporting and activity',
        icon: 'M4 19V5m0 14h16M8 15v-4m4 4V8m4 7v-6',
    },
    {
        key: 'members',
        to: '/app/members',
        label: 'Members',
        description: 'Care for your congregation',
        icon: 'M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19m12-13.5a3 3 0 1 1 0 6m-8-6a3 3 0 1 1 0 6m4 2h2a4 4 0 0 1 4 4V19',
        roles: MEMBERS_ROLES,
    },
    {
        key: 'giving',
        to: '/app/giving',
        label: 'Giving',
        description: 'Stewardship with integrity',
        icon: 'M4 8.5 12 4l8 4.5-8 4.5-8-4.5Zm0 4L12 17l8-4.5M4 15.5 12 20l8-4.5',
        roles: GIVING_ROLES,
    },
    {
        key: 'sermons',
        to: '/app/sermons',
        label: 'Sermons',
        description: 'Teach and share the Word',
        icon: 'M5 4h11a2 2 0 0 1 2 2v14H7a2 2 0 0 1-2-2V4Zm3 4h7M8 12h7M8 16h4',
        roles: SERMON_ROLES,
    },
    {
        key: 'events',
        to: '/app/events',
        label: 'Events',
        description: 'Gather the body together',
        icon: 'M7 3v3m10-3v3M4.5 9h15M6 5h12a2 2 0 0 1 2 2v12H4V7a2 2 0 0 1 2-2Z',
        roles: EVENT_ROLES,
    },
    {
        key: 'fellowship',
        to: '/app/fellowship',
        label: 'Fellowship',
        description: 'Life shared in Christ',
        icon: 'M8 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm8 0a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM2 19c0-3 2.7-5 6-5s6 2 6 5m2-5c2.8 0 5 1.8 5 4.2',
        roles: FELLOWSHIP_ROLES,
    },
    {
        key: 'prayer',
        to: '/app/prayer',
        label: 'Prayer',
        description: 'Carry one another in prayer',
        icon: 'M12 21V9m0 0c-3 0-5-2.2-5-5 2.5 0 4.2 1.3 5 3 .8-1.7 2.5-3 5-3 0 2.8-2 5-5 5Zm-5 2H4m16 0h-3',
    },
    {
        key: 'notifications',
        to: '/app/notifications',
        label: 'Notices',
        description: 'Messages for your church',
        icon: 'M6 9a6 6 0 0 1 12 0c0 4 1.5 5.5 1.5 5.5h-15S6 13 6 9Zm4 8.5a2 2 0 0 0 4 0',
        roles: NOTIFICATION_ROLES,
    },
];

export function visibleNav(roles: readonly string[] | null | undefined): readonly NavItem[] {
    if (!roles) return NAV_ITEMS;
    if (roles.length === 0) return NAV_ITEMS.filter((item) => !item.roles);

    return NAV_ITEMS.filter((item) => !item.roles || item.roles.some((role) => roles.includes(role)));
}

export function navLabel(key: NavKey): string {
    return NAV_ITEMS.find((item) => item.key === key)?.label ?? 'Workspace';
}
