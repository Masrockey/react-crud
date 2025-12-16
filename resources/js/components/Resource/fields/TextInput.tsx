import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { FieldConfig } from '@/types/resource';

interface Props {
    field: FieldConfig;
    value: string;
    onChange: (value: string) => void;
    error?: string;
}

export default function TextInput({ field, value, onChange, error }: Props) {
    return (
        <div className="space-y-2">
            <Label htmlFor={field.name}>{field.label}{field.required && <span className="text-red-500">*</span>}</Label>
            <Input
                id={field.name}
                type={field.inputType || 'text'}
                value={value || ''}
                onChange={(e) => onChange(e.target.value)}
                required={field.required}
            />
            {error && <p className="text-sm text-red-500">{error}</p>}
        </div>
    );
}
