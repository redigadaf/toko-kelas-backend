<script lang="ts">
    import InputError from '@/components/InputError.svelte';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import type { CategoryOption, Product } from '@/types/product';

    let {
        categories,
        errors = {},
        product,
    }: {
        categories: CategoryOption[];
        errors: Record<string, string>;
        product?: Product;
    } = $props();
</script>

<div class="grid gap-5 sm:grid-cols-2">
    <div class="grid gap-2 sm:col-span-2">
        <Label for="name">Nama Mobil</Label>
        <Input
            id="name"
            name="name"
            type="text"
            value={product?.name ?? ''}
            placeholder="Contoh: Toyota Fortuner 2.8 VRZ"
            required
        />
        <InputError message={errors.name} />
    </div>

    <div class="grid gap-2">
        <Label for="category_id">Kategori</Label>
        <select
            id="category_id"
            name="category_id"
            value={product?.category_id ?? ''}
            required
            class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
        >
            <option value="" disabled>Pilih kategori mobil</option>
            {#each categories as category (category.id)}
                <option value={category.id}>{category.name}</option>
            {/each}
        </select>
        <InputError message={errors.category_id} />
    </div>

    <div class="grid gap-2">
        <Label for="brand">Merek / Brand</Label>
        <Input
            id="brand"
            name="brand"
            type="text"
            value={product?.brand ?? ''}
            placeholder="Contoh: Toyota, Honda, Hyundai"
            required
        />
        <InputError message={errors.brand} />
    </div>

    <div class="grid gap-2">
        <Label for="year">Tahun</Label>
        <Input
            id="year"
            name="year"
            type="number"
            min="1980"
            max="2030"
            value={product?.year ?? new Date().getFullYear()}
            required
        />
        <InputError message={errors.year} />
    </div>

    <div class="grid gap-2">
        <Label for="stock">Stok Unit</Label>
        <Input
            id="stock"
            name="stock"
            type="number"
            min="0"
            value={product?.stock ?? 1}
            required
        />
        <InputError message={errors.stock} />
    </div>

    <div class="grid gap-2 sm:col-span-2">
        <Label for="price">Harga (IDR)</Label>
        <Input
            id="price"
            name="price"
            type="number"
            min="0"
            step="100000"
            value={product?.price ?? ''}
            placeholder="Contoh: 550000000"
            required
        />
        <InputError message={errors.price} />
    </div>

    <div class="grid gap-2 sm:col-span-2">
        <Label for="description">Deskripsi</Label>
        <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="Deskripsikan spesifikasi, kondisi, atau keunggulan unit mobil..."
            class="flex min-h-24 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
        >{product?.description ?? ''}</textarea>
        <InputError message={errors.description} />
    </div>
</div>
