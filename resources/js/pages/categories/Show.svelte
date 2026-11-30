<script module lang="ts">
    import { index } from "@/actions/App/Http/Controllers/CategoryController";

    export const layout = {
        breadcrumbs: [
            {
                title: "Categories",
                href: index(),
            },
            {
                title: "Detail Category",
                href: "#",
            },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from "@inertiajs/svelte";
    import ArrowLeft from "@lucide/svelte/icons/arrow-left";
    import Eye from "@lucide/svelte/icons/eye";
    import Pencil from "@lucide/svelte/icons/pencil";
    import Trash2 from "@lucide/svelte/icons/trash-2";
    import {
        destroy,
        edit,
    } from "@/actions/App/Http/Controllers/CategoryController";
    import { show as showProduct } from "@/actions/App/Http/Controllers/ProductController";
    import AppHead from "@/components/AppHead.svelte";
    import { Badge } from "@/components/ui/badge";
    import { Button } from "@/components/ui/button";
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from "@/components/ui/card";
    import {
        Dialog,
        DialogClose,
        DialogContent,
        DialogDescription,
        DialogFooter,
        DialogTitle,
        DialogTrigger,
    } from "@/components/ui/dialog";
    import type { Category } from "@/types/category";
    import { formatRupiah } from "@/types/product";

    let {
        category,
    }: {
        category: Category;
    } = $props();
</script>

<AppHead title={category.name} />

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
                    <Badge variant="outline">Kategori</Badge>
                    <Badge variant="secondary">
                        {category.products_count ?? 0} Unit Mobil
                    </Badge>
                </div>
                <h1 class="mt-1 text-2xl font-bold tracking-tight">
                    {category.name}
                </h1>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <Link href={edit(category.id)}>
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
                    <Form {...destroy.form(category.id)} class="space-y-6">
                        {#snippet children({ processing })}
                            <div class="space-y-2">
                                <DialogTitle>Hapus Kategori Mobil?</DialogTitle>
                                <DialogDescription>
                                    Apakah Anda yakin ingin menghapus kategori
                                    <span class="font-semibold text-foreground"
                                        >{category.name}</span
                                    >? Semua produk mobil di kategori ini juga
                                    akan ikut terhapus.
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
                                    {processing ? "Menghapus..." : "Hapus"}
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
            <CardTitle>Detail Kategori</CardTitle>
        </CardHeader>
        <CardContent class="space-y-4">
            <div class="space-y-1">
                <div class="text-xs font-medium text-muted-foreground">
                    Deskripsi
                </div>
                <p class="text-sm leading-relaxed text-foreground">
                    {category.description || "Tidak ada deskripsi."}
                </p>
            </div>
        </CardContent>
    </Card>

    <div class="max-w-3xl space-y-3">
        <h2 class="text-lg font-semibold">
            Mobil dalam Kategori {category.name}
        </h2>

        {#if !category.products || category.products.length === 0}
            <div
                class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground"
            >
                Belum ada unit mobil di kategori ini.
            </div>
        {:else}
            <div class="overflow-hidden rounded-xl border bg-card">
                <table class="w-full text-left text-sm">
                    <thead
                        class="border-b bg-muted/50 text-xs font-medium uppercase text-muted-foreground"
                    >
                        <tr>
                            <th class="px-4 py-3">Mobil</th>
                            <th class="px-4 py-3">Tahun</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        {#each category.products as product (product.id)}
                            <tr class="hover:bg-muted/30">
                                <td class="px-4 py-3">
                                    <div class="font-medium">
                                        {product.name}
                                    </div>
                                    <div class="text-xs text-muted-foreground">
                                        {product.brand}
                                    </div>
                                </td>
                                <td class="px-4 py-3 tabular-nums">
                                    {product.year}
                                </td>
                                <td class="px-4 py-3 font-medium tabular-nums">
                                    {formatRupiah(product.price)}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <Link href={showProduct(product.id)}>
                                        <Button variant="ghost" size="sm">
                                            <Eye class="size-4" />
                                            View
                                        </Button>
                                    </Link>
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
        {/if}
    </div>
</div>
