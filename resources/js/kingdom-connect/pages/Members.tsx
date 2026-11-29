import { CollectionPage } from '../components/CollectionPage';
import type { CollectionColumn } from '../components/CollectionPage';
import type { MemberRecord } from '../types';

const columns: readonly CollectionColumn<MemberRecord>[] = [
    {
        key: 'name',
        label: 'Member',
        render: (member) => [member.first_name, member.last_name].filter(Boolean).join(' ') || 'Unnamed member',
    },
    { key: 'member_no', label: 'Member no.' },
    { key: 'email', label: 'Email' },
    { key: 'membership_status', label: 'Status' },
    { key: 'joined_at', label: 'Joined' },
];

export function Members() {
    return (
        <CollectionPage<MemberRecord>
            path="/members"
            eyebrow="Congregation"
            title="Members"
            description="The member directory is loaded from the API. Search and pagination use the records your church has already entrusted to the workspace."
            columns={columns}
            searchPlaceholder="Search by first or last name"
            emptyTitle="No members recorded"
            emptyDescription="There are no member records available yet. Once your church adds members, they will appear here."
        />
    );
}
