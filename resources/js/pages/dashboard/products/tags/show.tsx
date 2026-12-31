import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
type Tag = { id: number; name: string; slug: string; description: string | null; products: { id: number; title: string; slug: string }[] };
export default function ShowProductTag({ tag }: { tag: Tag }) {
    return <><Head title={tag.name} /><section className="max-w-3xl space-y-6 p-4"><div className="flex items-start justify-between"><div><h1 className="text-2xl font-semibold">{tag.name}</h1><p className="text-sm text-muted-foreground">/{tag.slug}</p></div><Button asChild><Link href={`/dashboard/products/tags/${tag.id}/edit`}>Edit tag</Link></Button></div>
        {tag.description && <p className="text-muted-foreground">{tag.description}</p>}<div><h2 className="mb-2 text-lg font-semibold">Products</h2>{tag.products.length ? <ul className="list-inside list-disc space-y-1">{tag.products.map((product) => <li key={product.id}><Link className="text-primary hover:underline" href={`/dashboard/products/${product.id}`}>{product.title}</Link></li>)}</ul> : <p className="text-sm text-muted-foreground">No products use this tag.</p>}</div>
        <Button variant="outline" asChild><Link href="/dashboard/products/tags">Back to product tags</Link></Button>
    </section></>;
}
