import DynamicTable from '@/Components/Resource/DynamicTable';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import { ResourceIndexProps } from '@/types/resource';
import { Head, Link, router } from '@inertiajs/react';
import { Plus } from 'lucide-react';

export default function ResourceIndex({ resource, records }: ResourceIndexProps) {
    const handleDelete = (id: string | number) => {
        router.delete(route(`${resource.slug}.destroy`, id));
    };

    return (
        <AppLayout breadcrumbs={[
            { title: resource.label, href: route(`${resource.slug}.index`) },
        ]}>
            <Head title={resource.label} />

            <div className="p-6 space-y-6">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold tracking-tight">{resource.label}</h1>
                    <Button asChild>
                        <Link href={route(`${resource.slug}.create`)}>
                            <Plus className="mr-2 h-4 w-4" />
                            Create {resource.label}
                        </Link>
                    </Button>
                </div>

                <DynamicTable
                    columns={resource.columns || []}
                    data={records.data}
                    resourceSlug={resource.slug}
                    onDelete={handleDelete}
                />

                {/* Simple Pagination TODO: Improve later */}
                {records.links && records.links.length > 3 && (
                    <div className="flex justify-center mt-4 gap-1">
                        {records.links.map((link, i) => (
                            <Button
                                key={i}
                                variant={link.active ? "default" : "outline"}
                                size="sm"
                                disabled={!link.url}
                                asChild={!!link.url}
                                onClick={() => !link.url && null}
                            >
                                {link.url ? (
                                    <Link href={link.url} dangerouslySetInnerHTML={{ __html: link.label }} />
                                ) : (
                                    <span dangerouslySetInnerHTML={{ __html: link.label }} />
                                )}
                            </Button>
                        ))}
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
