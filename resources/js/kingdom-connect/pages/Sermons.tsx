import { CollectionPage } from '../components/CollectionPage';
import type { CollectionColumn } from '../components/CollectionPage';
import type { SermonRecord } from '../types';

const columns: readonly CollectionColumn<SermonRecord>[] = [
    { key: 'title', label: 'Sermon' },
    { key: 'scripture_reference', label: 'Scripture' },
    { key: 'category', label: 'Category' },
    { key: 'status', label: 'Status' },
    { key: 'published_at', label: 'Published' },
];

export function Sermons() {
    return (
        <CollectionPage<SermonRecord>
            path="/sermons"
            eyebrow="Teaching"
            title="Sermons"
            description="Sermon records are read from the API. Scripture references are shown exactly as they were recorded by your church."
            columns={columns}
            searchPlaceholder="Search sermons"
            emptyTitle="No sermons available"
            emptyDescription="No sermon records have been published to the API yet."
        />
    );
}
