export interface FieldConfig {
    name: string;
    label: string;
    type: string;
    required: boolean;
    defaultValue?: any;
    options?: Record<string, string>;
    [key: string]: any;
}

export interface ColumnConfig {
    name: string;
    label: string;
    type: string;
    sortable: boolean;
    searchable: boolean;
    [key: string]: any;
}

export interface ResourceConfig {
    label: string;
    slug: string;
    fields?: FieldConfig[];
    columns?: ColumnConfig[];
}

export interface ResourceIndexProps {
    resource: ResourceConfig;
    records: {
        data: any[];
        links: any[];
        current_page: number;
        last_page: number;
        from: number;
        to: number;
        total: number;
    };
}
