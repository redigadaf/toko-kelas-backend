<script module lang="ts">
    import { index } from '@/actions/App/Http/Controllers/ProductController';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Products',
                href: index(),
            },
            {
                title: 'Detail Product',
                href: '#',
            },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import Pencil from '@lucide/svelte/icons/pencil';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import {
        destroy,
        edit,
    } from '@/actions/App/Http/Controllers/ProductController';
    import AppHead from '@/components/AppHead.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
    import {
        Dialog,
        DialogClose,
        DialogContent,
        DialogDescription,
        DialogFooter,
        DialogTitle,
        DialogTrigger,
    } from '@/components/ui/dialog';
    import { formatRupiah, type Product } from '@/types/product';

    let {
        product,
    }: {
        product: Product;
    } = $props();
</script>

<AppHead title={product.name} />

<div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
    <div
        class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
    >
        <div class="flex items-center gap-3">
            <Link href={index()}>
                <Button variant="outline" size="sm">
                    <ArrowLeft class="size-4" />
                    Kembali
                </Button>
            </Link>
            <div>
                <div class="flex items-center gap-2">
                    <Badge variant="secondary">
                        {product.category?.name ?? 'Tanpa Kategori'}
                    </Badge>
                    <Badge variant={product.stock > 0 ? 'outline' : 'destructive'}>
                        Stok: {product.stock} unit
                    </Badge>
                </div>
                <h1 class="mt-1 text-2xl font-bold tracking-tight">
                    {product.name}
                </h1>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <Link href={edit(product.id)}>
                <Button variant="outline">
                    <Pencil class="size-4" />
                    Edit
                </Button>
            </Link>

            <Dialog>
                <DialogTrigger>
                    <Button variant="destructive">
                        <Trash2 class="size-4" />
                        Delete
                    </Button>
                </DialogTrigger>
                <DialogContent>
                    <Form {...destroy.form(product.id)} class="space-y-6">
                        {#snippet children({ processing })}
                            <div class="space-y-2">
                                <DialogTitle>Hapus Produk Mobil?</DialogTitle>
                                <DialogDescription>
                                    Apakah Anda yakin ingin menghapus
                                    <span class="font-semibold text-foreground"
                                        >{product.name}</span
                                    >? Tindakan ini tidak dapat dibatalkan.
                                </DialogDescription>
                            </div>

                            <DialogFooter class="gap-2">
                                <DialogClose>
                                    <Button type="button" variant="secondary">
                                        Batal
                                    </Button>
                                </DialogClose>
                                <Button
                                    type="submit"
                                    variant="destructive"
                                    disabled={processing}
                                >
                                    {processing ? 'Menghapus...' : 'Hapus'}
                                </Button>
                            </DialogFooter>
                        {/snippet}
                    </Form>
                </DialogContent>
            </Dialog>
        </div>
    </div>

    <Card class="max-w-3xl">
        <CardHeader>
            <CardTitle>Spesifikasi Unit</CardTitle>
            <CardDescription>
                ID Unit: <span class="font-mono text-xs">{product.id}</span>
            </CardDescription>
        </CardHeader>
        <CardContent class="space-y-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-lg border p-3.5">
                    <div class="text-xs text-muted-foreground">Harga Jual</div>
                    <div class="mt-1 text-xl font-bold text-primary">
                        {formatRupiah(product.price)}
                    </div>
                </div>

                <div class="rounded-lg border p-3.5">
                    <div class="text-xs text-muted-foreground">Merek & Tahun</div>
                    <div class="mt-1 text-xl font-semibold">
                        {product.brand} ({product.year})
                    </div>
                </div>

                <div class="rounded-lg border p-3.5">
                    <div class="text-xs text-muted-foreground">Kategori</div>
                    <div class="mt-1 font-medium">
                        {product.category?.name ?? '-'}
                    </div>
                </div>

                <div class="rounded-lg border p-3.5">
                    <div class="text-xs text-muted-foreground">Ketersediaan Stok</div>
                    <div class="mt-1 font-medium">{product.stock} unit</div>
                </div>
            </div>

            <div class="space-y-1.5">
                <h2 class="text-sm font-medium text-muted-foreground">
                    Deskripsi
                </h2>
                <p class="leading-relaxed text-sm text-foreground">
                    {product.description || 'Tidak ada deskripsi tambahan.'}
                </p>
            </div>
        </CardContent>
    </Card>
</div>
