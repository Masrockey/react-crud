import { Label } from '@/components/ui/label';
import {
    Select as ShadcnSelect,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"
import { FieldConfig } from '@/types/resource';

interface Props {
    field: FieldConfig;
    value: string;
    onChange: (value: string) => void;
    error?: string;
}

export default function Select({ field, value, onChange, error }: Props) {
    return (
        <div className="space-y-2">
            <Label htmlFor={field.name}>{field.label}{field.required && <span className="text-red-500">*</span>}</Label>
            <ShadcnSelect value={value} onValueChange={onChange}>
                <SelectTrigger>
                    <SelectValue placeholder="Select an option" />
                </SelectTrigger>
                <SelectContent>
                    {Object.entries(field.options || {}).map(([key, label]) => (
                        <SelectItem key={key} value={key}>
                            {label}
                        </SelectItem>
                    ))}
                </SelectContent>
            </ShadcnSelect>
            {error && <p className="text-sm text-red-500">{error}</p>}
        </div>
    );
}
