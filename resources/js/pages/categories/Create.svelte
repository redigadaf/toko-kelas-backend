<script module lang="ts">
    import { create, index } from '@/actions/App/Http/Controllers/CategoryController';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Categories',
                href: index(),
            },
            {
                title: 'Add Category',
                href: create(),
            },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import { store } from '@/actions/App/Http/Controllers/CategoryController';
    import AppHead from '@/components/AppHead.svelte';
    import CategoryFormFields from '@/components/categories/CategoryFormFields.svelte';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
</script>

<AppHead title="Tambah Kategori Mobil" />

<div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
    <div class="flex items-center gap-3">
        <Link href={index()}>
            <Button variant="outline" size="sm">
                <ArrowLeft class="size-4" />
                Kembali
            </Button>
        </Link>
        <div>
            <h1 class="text-2xl font-bold tracking-tight">
                Tambah Kategori Mobil
            </h1>
            <p class="text-sm text-muted-foreground">
                Tambahkan kategori kendaraan baru untuk katalog toko mobil.
            </p>
        </div>
    </div>

    <Card class="max-w-2xl">
        <CardHeader>
            <CardTitle>Informasi Kategori</CardTitle>
            <CardDescription>
                Masukkan nama dan deskripsi kategori mobil.
            </CardDescription>
        </CardHeader>
        <CardContent>
            <Form {...store.form()} class="space-y-6">
                {#snippet children({ errors, processing })}
                    <CategoryFormFields {errors} />

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <Link href={index()}>
                            <Button type="button" variant="secondary">
                                Batal
                            </Button>
                        </Link>
                        <Button type="submit" disabled={processing}>
                            {processing ? 'Menyimpan...' : 'Simpan Kategori'}
                        </Button>
                    </div>
                {/snippet}
            </Form>
        </CardContent>
    </Card>
</div>
