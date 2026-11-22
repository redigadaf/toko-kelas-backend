<script module lang="ts">
    import categoriesRoute from '@/routes/categories';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Categories',
                href: categoriesRoute.index(),
            },
        ],
    };
</script>

<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import { Badge } from '@/components/ui/badge';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';

    interface Category {
        id: string;
        name: string;
        description: string | null;
        created_at?: string;
        updated_at?: string;
    }

    let { categories = [] }: { categories: Category[] } = $props();
</script>

<AppHead title="Kategori Mobil" />

<div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
    <div class="flex flex-col gap-2">
        <div class="flex items-center gap-2">
            <Badge variant="outline">Toko Mobil</Badge>
            <span class="text-xs text-muted-foreground">{categories.length} Kategori Tersedia</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight md:text-3xl">Kategori Mobil</h1>
        <p class="text-muted-foreground text-sm">
            Daftar kategori kendaraan yang tersedia di showroom dan toko mobil kami.
        </p>
    </div>

    {#if categories.length === 0}
        <div class="flex flex-col items-center justify-center rounded-xl border border-dashed p-12 text-center">
            <p class="text-muted-foreground text-sm">Belum ada kategori yang ditambahkan.</p>
        </div>
    {:else}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            {#each categories as category (category.id)}
                <Card class="flex flex-col justify-between transition-all duration-200 hover:shadow-md">
                    <CardHeader class="pb-3">
                        <div class="flex items-center justify-between">
                            <CardTitle class="text-lg font-semibold">{category.name}</CardTitle>
                            <span class="rounded bg-primary/10 px-2 py-0.5 font-mono text-[10px] text-muted-foreground">
                                {category.id.substring(0, 8)}...
                            </span>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <CardDescription class="text-sm leading-relaxed text-foreground/80">
                            {category.description || 'Tidak ada deskripsi.'}
                        </CardDescription>
                    </CardContent>
                </Card>
            {/each}
        </div>
    {/if}
</div>
