import { PageHeader } from '../components/PageHeader';
import { ReportPanel } from '../components/ReportPanel';

export function Dashboard() {
    return (
        <div className="space-y-8">
            <PageHeader
                eyebrow="Church reporting"
                title="Dashboard"
                description="A faithful view of the figures your church has recorded. All values are read live from the API; nothing is simulated."
            />
            <ReportPanel />
        </div>
    );
}
