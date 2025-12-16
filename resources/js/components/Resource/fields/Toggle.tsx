import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';
import { FieldConfig } from '@/types/resource';

interface Props {
    field: FieldConfig;
    value: boolean;
    onChange: (value: boolean) => void;
    error?: string;
}

export default function Toggle({ field, value, onChange, error }: Props) {
    return (
        <div className="flex items-center space-x-2">
            <Checkbox
                id={field.name}
                checked={value}
                onCheckedChange={(checked) => onChange(checked as boolean)}
            />
            <Label htmlFor={field.name} className="cursor-pointer">{field.label}</Label>
            {error && <p className="text-sm text-red-500">{error}</p>}
        </div>
    );
}
