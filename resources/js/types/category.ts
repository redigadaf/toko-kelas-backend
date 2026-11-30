import type { Product } from '@/types/product';

export interface Category {
    id: string;
    name: string;
    description: string | null;
    products_count?: number;
    products?: Product[];
    created_at?: string;
    updated_at?: string;
}

export interface CategoryFilters {
    search: string;
}
