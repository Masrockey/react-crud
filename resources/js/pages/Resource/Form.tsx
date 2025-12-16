import DynamicForm from '@/Components/Resource/DynamicForm';
import AppLayout from '@/layouts/app-layout';
import { ResourceConfig } from '@/types/resource';
import { Head } from '@inertiajs/react';

interface Props {
    resource: ResourceConfig;
    record?: any;
    operation: 'create' | 'edit';
}

export default function ResourceForm({ resource, record, operation }: Props) {
    const title = `${operation === 'create' ? 'Create' : 'Edit'} ${resource.label}`;
    const action = operation === 'create'
        ? route(`${resource.slug}.store`)
        : route(`${resource.slug}.update`, record.id);

    return (
        <AppLayout breadcrumbs={[
            { title: resource.label, href: route(`${resource.slug}.index`) },
            { title: title, href: '#' },
        ]}>
            <Head title={title} />

            <div className="max-w-2xl mx-auto p-6">
                <div className="mb-6">
                    <h1 className="text-2xl font-bold tracking-tight">{title}</h1>
                </div>

                <div className="bg-card p-6 rounded-lg border shadow-sm">
                    <DynamicForm
                        fields={resource.fields || []}
                        initialData={record || {}}
                        action={action}
                        method={operation === 'create' ? 'post' : 'put'}
                    />
                </div>
            </div>
        </AppLayout>
    );
}
