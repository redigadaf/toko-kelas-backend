<script module lang="ts">
    import { index } from '@/actions/App/Http/Controllers/CategoryController';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Categories',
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
    } from '@/actions/App/Http/Controllers/CategoryController';
    import AppHead from '@/components/AppHead.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardFooter,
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
    } from '@/components/ui/dialog';
    import { Input } from '@/components/ui/input';
    import type { Category, CategoryFilters } from '@/types/category';

    let {
        categories = [],
        filters = { search: '' },
    }: {
        categories: Category[];
        filters?: CategoryFilters;
    } = $props();

    let search = $state('');
    let categoryToDelete = $state<Category | null>(null);
    let deleteDialogOpen = $state(false);

    $effect(() => {
        search = filters.search ?? '';
    });

    function applyFilters(event?: SubmitEvent) {
        event?.preventDefault();
        router.get(
            index.url({
                query: {
                    search: search || undefined,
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
        router.get(index.url(), {}, { preserveState: true, replace: true });
    }

    function openDeleteDialog(category: Category) {
        categoryToDelete = category;
        deleteDialogOpen = true;
    }
</script>

<AppHead title="Kategori Mobil" />

<div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
    <div
        class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
    >
        <div class="flex flex-col gap-1.5">
            <div class="flex items-center gap-2">
                <Badge variant="outline">Toko Mobil</Badge>
                <span class="text-xs text-muted-foreground">
                    {categories.length} Kategori Tersedia
                </span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight md:text-3xl">
                Kategori Mobil
            </h1>
            <p class="text-sm text-muted-foreground">
                Daftar kategori kendaraan yang tersedia di showroom dan toko mobil kami.
            </p>
        </div>

        <Link href={create()}>
            <Button>
                <Plus class="size-4" />
                Add Category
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
                placeholder="Cari nama atau deskripsi kategori..."
                class="pl-9"
            />
        </div>

        <div class="flex items-center gap-2">
            <Button type="submit" variant="secondary">Cari</Button>
            {#if search}
                <Button type="button" variant="ghost" onclick={resetFilters}>
                    Reset
                </Button>
            {/if}
        </div>
    </form>

    {#if categories.length === 0}
        <div
            class="flex flex-col items-center justify-center gap-3 rounded-xl border border-dashed p-12 text-center"
        >
            <p class="text-sm text-muted-foreground">
                Belum ada kategori yang ditambahkan.
            </p>
            <Link href={create()}>
                <Button variant="outline" size="sm">
                    <Plus class="size-4" />
                    Tambah Kategori Pertama
                </Button>
            </Link>
        </div>
    {:else}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            {#each categories as category (category.id)}
                <Card
                    class="flex flex-col justify-between transition-all duration-200 hover:shadow-md"
                >
                    <div>
                        <CardHeader class="pb-3">
                            <div class="flex items-center justify-between gap-2">
                                <CardTitle class="text-lg font-semibold">
                                    {category.name}
                                </CardTitle>
                                <Badge variant="secondary">
                                    {category.products_count ?? 0} Mobil
                                </Badge>
                            </div>
                        </CardHeader>
                        <CardContent>
                            <CardDescription
                                class="text-sm leading-relaxed text-foreground/80"
                            >
                                {category.description || 'Tidak ada deskripsi.'}
                            </CardDescription>
                        </CardContent>
                    </div>

                    <CardFooter
                        class="flex items-center justify-end gap-1.5 border-t pt-3"
                    >
                        <Link href={show(category.id)}>
                            <Button
                                variant="ghost"
                                size="sm"
                                title="View category"
                            >
                                <Eye class="size-4" />
                                View
                            </Button>
                        </Link>

                        <Link href={edit(category.id)}>
                            <Button
                                variant="outline"
                                size="sm"
                                title="Edit category"
                            >
                                <Pencil class="size-4" />
                                Edit
                            </Button>
                        </Link>

                        <Button
                            variant="destructive"
                            size="sm"
                            title="Delete category"
                            onclick={() => openDeleteDialog(category)}
                        >
                            <Trash2 class="size-4" />
                            Delete
                        </Button>
                    </CardFooter>
                </Card>
            {/each}
        </div>
    {/if}
</div>

<Dialog bind:open={deleteDialogOpen}>
    <DialogContent>
        {#if categoryToDelete}
            <Form
                {...destroy.form(categoryToDelete.id)}
                class="space-y-6"
                options={{ preserveScroll: true }}
                onSuccess={() => {
                    deleteDialogOpen = false;
                    categoryToDelete = null;
                }}
            >
                {#snippet children({ processing })}
                    <div class="space-y-2">
                        <DialogTitle>Hapus Kategori Mobil?</DialogTitle>
                        <DialogDescription>
                            Apakah Anda yakin ingin menghapus kategori
                            <span class="font-semibold text-foreground"
                                >{categoryToDelete?.name}</span
                            >? Semua produk mobil di kategori ini juga akan ikut
                            terhapus.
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
