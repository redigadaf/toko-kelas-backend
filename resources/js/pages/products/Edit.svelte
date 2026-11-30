<script module lang="ts">
    import { index } from '@/actions/App/Http/Controllers/ProductController';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Products',
                href: index(),
            },
            {
                title: 'Edit Product',
                href: '#',
            },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import { update } from '@/actions/App/Http/Controllers/ProductController';
    import AppHead from '@/components/AppHead.svelte';
    import ProductFormFields from '@/components/products/ProductFormFields.svelte';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
    import type { CategoryOption, Product } from '@/types/product';

    let {
        product,
        categories = [],
    }: {
        product: Product;
        categories: CategoryOption[];
    } = $props();
</script>

<AppHead title={`Edit ${product.name}`} />

<div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
    <div class="flex items-center gap-3">
        <Link href={index()}>
            <Button variant="outline" size="sm">
                <ArrowLeft class="size-4" />
                Kembali
            </Button>
        </Link>
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Edit Produk Mobil</h1>
            <p class="text-sm text-muted-foreground">
                Perbarui informasi unit {product.name}.
            </p>
        </div>
    </div>

    <Card class="max-w-2xl">
        <CardHeader>
            <CardTitle>Informasi Mobil</CardTitle>
            <CardDescription>
                Ubah detail spesifikasi, harga, atau stok unit mobil.
            </CardDescription>
        </CardHeader>
        <CardContent>
            <Form {...update.form(product.id)} class="space-y-6">
                {#snippet children({ errors, processing })}
                    <ProductFormFields {categories} {errors} {product} />

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <Link href={index()}>
                            <Button type="button" variant="secondary">
                                Batal
                            </Button>
                        </Link>
                        <Button type="submit" disabled={processing}>
                            {processing ? 'Menyimpan...' : 'Simpan Perubahan'}
                        </Button>
                    </div>
                {/snippet}
            </Form>
        </CardContent>
    </Card>
</div>
