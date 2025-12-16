import { Label } from '@/components/ui/label';
import { Textarea as ShadcnTextarea } from '@/components/ui/textarea';
import { FieldConfig } from '@/types/resource';

interface Props {
    field: FieldConfig;
    value: string;
    onChange: (value: string) => void;
    error?: string;
}

export default function Textarea({ field, value, onChange, error }: Props) {
    return (
        <div className="space-y-2">
            <Label htmlFor={field.name}>{field.label}{field.required && <span className="text-red-500">*</span>}</Label>
            <ShadcnTextarea
                id={field.name}
                value={value || ''}
                onChange={(e) => onChange(e.target.value)}
                required={field.required}
            />
            {error && <p className="text-sm text-red-500">{error}</p>}
        </div>
    );
}
