<script module lang="ts">
    import { index } from '@/actions/App/Http/Controllers/ProductController';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Products',
                href: index(),
            },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link, router } from '@inertiajs/svelte';
    import Eye from '@lucide/svelte/icons/eye';
    import Pencil from '@lucide/svelte/icons/pencil';
    import Plus from '@lucide/svelte/icons/plus';
    import Search from '@lucide/svelte/icons/search';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import {
        create,
        destroy,
        edit,
        show,
    } from '@/actions/App/Http/Controllers/ProductController';
    import AppHead from '@/components/AppHead.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import {
        Dialog,
        DialogClose,
        DialogContent,
        DialogDescription,
        DialogFooter,
        DialogTitle,
    } from '@/components/ui/dialog';
    import { Input } from '@/components/ui/input';
    import {
        formatRupiah,
        type CategoryOption,
        type Product,
        type ProductFilters,
    } from '@/types/product';

    let {
        products = [],
        categories = [],
        filters = { search: '', category_id: '' },
    }: {
        products: Product[];
        categories: CategoryOption[];
        filters?: ProductFilters;
    } = $props();

    let search = $state('');
    let categoryId = $state('');
    let productToDelete = $state<Product | null>(null);
    let deleteDialogOpen = $state(false);

    $effect(() => {
        search = filters.search ?? '';
        categoryId = filters.category_id ?? '';
    });

    function applyFilters(event?: SubmitEvent) {
        event?.preventDefault();
        router.get(
            index.url({
                query: {
                    search: search || undefined,
                    category_id: categoryId || undefined,
                },
            }),
            {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    }

    function resetFilters() {
        search = '';
        categoryId = '';
        router.get(index.url(), {}, { preserveState: true, replace: true });
    }

    function openDeleteDialog(product: Product) {
        productToDelete = product;
        deleteDialogOpen = true;
    }
</script>

<AppHead title="Daftar Produk Mobil" />

<div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
    <div
        class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
    >
        <div class="flex flex-col gap-1.5">
            <div class="flex items-center gap-2">
                <Badge variant="outline">Toko Mobil</Badge>
                <span class="text-xs text-muted-foreground">
                    {products.length} Unit Tersedia
                </span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight md:text-3xl">
                Daftar Produk Mobil
            </h1>
            <p class="text-sm text-muted-foreground">
                Kelola katalog mobil yang tersedia untuk dijual di showroom.
            </p>
        </div>

        <Link href={create()}>
            <Button>
                <Plus class="size-4" />
                Add Product
            </Button>
        </Link>
    </div>

    <form
        onsubmit={applyFilters}
        class="flex flex-col gap-3 rounded-xl border bg-card p-4 sm:flex-row sm:items-center"
    >
        <div class="relative flex-1">
            <Search
                class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
            />
            <Input
                type="search"
                bind:value={search}
                placeholder="Cari nama mobil atau merek..."
                class="pl-9"
            />
        </div>

        <select
            bind:value={categoryId}
            onchange={() => applyFilters()}
            aria-label="Filter kategori"
            class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 sm:w-52"
        >
            <option value="">Semua Kategori</option>
            {#each categories as category (category.id)}
                <option value={category.id}>{category.name}</option>
            {/each}
        </select>

        <div class="flex items-center gap-2">
            <Button type="submit" variant="secondary">Cari</Button>
            {#if search || categoryId}
                <Button type="button" variant="ghost" onclick={resetFilters}>
                    Reset
                </Button>
            {/if}
        </div>
    </form>

    {#if products.length === 0}
        <div
            class="flex flex-col items-center justify-center gap-3 rounded-xl border border-dashed p-12 text-center"
        >
            <p class="text-sm text-muted-foreground">
                Belum ada produk mobil yang sesuai.
            </p>
            <Link href={create()}>
                <Button variant="outline" size="sm">
                    <Plus class="size-4" />
                    Tambah Produk Pertama
                </Button>
            </Link>
        </div>
    {:else}
        <div class="overflow-hidden rounded-xl border bg-card shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead
                        class="border-b bg-muted/50 text-xs font-medium uppercase text-muted-foreground"
                    >
                        <tr>
                            <th class="px-4 py-3">Mobil</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Tahun</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3">Stok</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        {#each products as product (product.id)}
                            <tr
                                class="transition-colors hover:bg-muted/30"
                            >
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-foreground">
                                        {product.name}
                                    </div>
                                    <div class="text-xs text-muted-foreground">
                                        {product.brand}
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <Badge variant="secondary">
                                        {product.category?.name ?? '-'}
                                    </Badge>
                                </td>
                                <td class="px-4 py-3.5 tabular-nums">
                                    {product.year}
                                </td>
                                <td
                                    class="px-4 py-3.5 font-medium tabular-nums"
                                >
                                    {formatRupiah(product.price)}
                                </td>
                                <td class="px-4 py-3.5">
                                    <Badge
                                        variant={product.stock > 0
                                            ? 'outline'
                                            : 'destructive'}
                                    >
                                        {product.stock} unit
                                    </Badge>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div
                                        class="flex items-center justify-end gap-1.5"
                                    >
                                        <Link href={show(product.id)}>
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                title="View product"
                                            >
                                                <Eye class="size-4" />
                                                <span class="sr-only sm:not-sr-only">View</span>
                                            </Button>
                                        </Link>

                                        <Link href={edit(product.id)}>
                                            <Button
                                                variant="outline"
                                                size="sm"
                                                title="Edit product"
                                            >
                                                <Pencil class="size-4" />
                                                <span class="sr-only sm:not-sr-only">Edit</span>
                                            </Button>
                                        </Link>

                                        <Button
                                            variant="destructive"
                                            size="sm"
                                            title="Delete product"
                                            onclick={() =>
                                                openDeleteDialog(product)}
                                        >
                                            <Trash2 class="size-4" />
                                            <span class="sr-only sm:not-sr-only">Delete</span>
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
        </div>
    {/if}
</div>

<Dialog bind:open={deleteDialogOpen}>
    <DialogContent>
        {#if productToDelete}
            <Form
                {...destroy.form(productToDelete.id)}
                class="space-y-6"
                options={{ preserveScroll: true }}
                onSuccess={() => {
                    deleteDialogOpen = false;
                    productToDelete = null;
                }}
            >
                {#snippet children({ processing })}
                    <div class="space-y-2">
                        <DialogTitle>Hapus Produk Mobil?</DialogTitle>
                        <DialogDescription>
                            Apakah Anda yakin ingin menghapus
                            <span class="font-semibold text-foreground"
                                >{productToDelete?.name}</span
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
        {/if}
    </DialogContent>
</Dialog>
