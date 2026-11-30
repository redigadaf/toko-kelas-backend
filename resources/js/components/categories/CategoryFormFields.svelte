<script lang="ts">
    import InputError from '@/components/InputError.svelte';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import type { Category } from '@/types/category';

    let {
        errors = {},
        category,
    }: {
        errors: Record<string, string>;
        category?: Category;
    } = $props();
</script>

<div class="grid gap-5">
    <div class="grid gap-2">
        <Label for="name">Nama Kategori</Label>
        <Input
            id="name"
            name="name"
            type="text"
            value={category?.name ?? ''}
            placeholder="Contoh: SUV, Sedan, MPV, Mobil Listrik"
            required
        />
        <InputError message={errors.name} />
    </div>

    <div class="grid gap-2">
        <Label for="description">Deskripsi</Label>
        <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="Deskripsikan karakteristik kategori mobil ini..."
            class="flex min-h-24 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
        >{category?.description ?? ''}</textarea>
        <InputError message={errors.description} />
    </div>
</div>
