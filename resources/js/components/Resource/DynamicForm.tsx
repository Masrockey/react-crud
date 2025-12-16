import { Button } from '@/components/ui/button';
import { FieldConfig } from '@/types/resource';
import { useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import Select from './fields/Select';
import Textarea from './fields/Textarea';
import TextInput from './fields/TextInput';
import Toggle from './fields/Toggle';

interface Props {
    fields: FieldConfig[];
    initialData?: Record<string, any>;
    action: string;
    method?: 'post' | 'put' | 'patch';
}

export default function DynamicForm({ fields, initialData = {}, action, method = 'post' }: Props) {
    // Construct initial form state
    const defaultValues: Record<string, any> = {};
    fields.forEach(field => {
        defaultValues[field.name] = initialData[field.name] !== undefined ? initialData[field.name] : (field.default || '');
    });

    const { data, setData, submit, processing, errors } = useForm(defaultValues);

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        submit(method, action);
    };

    const renderField = (field: FieldConfig) => {
        const commonProps = {
            key: field.name,
            field: field,
            value: data[field.name],
            onChange: (val: any) => setData(field.name, val),
            error: errors[field.name],
        };

        switch (field.type) {
            case 'TextInput':
                return <TextInput {...commonProps} />;
            case 'Textarea':
                return <Textarea {...commonProps} />;
            case 'Select':
                return <Select {...commonProps} />;
            case 'Toggle':
                return <Toggle {...commonProps} />;
            default:
                return null;
        }
    };

    return (
        <form onSubmit={handleSubmit} className="space-y-6">
            {fields.map(renderField)}

            <div className="flex justify-end">
                <Button type="submit" disabled={processing}>
                    Save
                </Button>
            </div>
        </form>
    );
}
