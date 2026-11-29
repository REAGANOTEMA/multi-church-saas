import { Link } from 'react-router-dom';
import { EmptyState } from '../components/EmptyState';
import { PageHeader } from '../components/PageHeader';

export function NotFound() {
    return (
        <div className="space-y-8">
            <PageHeader
                eyebrow="404 · Not found"
                title="This page is not part of the workspace."
                description="The address may have changed, or the page may not be available in this deployment."
            />
            <EmptyState
                title="Return to safer ground"
                description="Go back to the workspace overview and continue from there."
                action={
                    <Link
                        to="/app"
                        className="rounded-[2px] bg-navy px-5 py-2.5 text-sm font-semibold text-ivory transition-colors hover:bg-navy-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                    >
                        Workspace overview
                    </Link>
                }
            />
        </div>
    );
}
