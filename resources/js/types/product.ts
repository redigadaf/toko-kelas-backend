export interface CategoryOption {
    id: string;
    name: string;
    description?: string | null;
}

export interface Product {
    id: string;
    category_id: string;
    name: string;
    brand: string;
    year: number;
    price: number;
    stock: number;
    description: string | null;
    created_at?: string;
    updated_at?: string;
    category?: CategoryOption;
}

export interface ProductFilters {
    search: string;
    category_id: string;
}

export function formatRupiah(amount: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(amount);
}
