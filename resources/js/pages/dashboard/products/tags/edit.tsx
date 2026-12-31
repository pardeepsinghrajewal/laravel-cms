import { Form, Head, Link } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
type Tag = { id: number; name: string; slug: string; description: string | null };
export default function EditProductTag({ tag }: { tag: Tag }) {
    return <><Head title={`Edit ${tag.name}`} /><section className="max-w-2xl space-y-6 p-4"><div><h1 className="text-2xl font-semibold">Edit product tag</h1><p className="text-sm text-muted-foreground">Update the {tag.name} tag.</p></div><Form action={`/dashboard/products/tags/${tag.id}`} method="put" options={{ preserveScroll: true }} className="space-y-6">{({ errors, processing }) => <>
        <div className="grid gap-2"><Label htmlFor="name">Name</Label><Input id="name" name="name" defaultValue={tag.name} required maxLength={255} /><InputError message={errors.name} /></div>
        <div className="grid gap-2"><Label htmlFor="slug">Slug</Label><Input id="slug" name="slug" defaultValue={tag.slug} required maxLength={255} /><InputError message={errors.slug} /></div>
        <div className="grid gap-2"><Label htmlFor="description">Description</Label><textarea id="description" name="description" defaultValue={tag.description ?? ''} rows={4} className="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError message={errors.description} /></div>
        <div className="flex gap-3"><Button type="submit" disabled={processing}>Save changes</Button><Button variant="outline" asChild><Link href="/dashboard/products/tags">Cancel</Link></Button></div>
    </>}</Form></section></>;
}
