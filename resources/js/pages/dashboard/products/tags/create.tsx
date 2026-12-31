import { Form, Head, Link } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
export default function CreateProductTag() {
    return <><Head title="Create product tag" /><section className="max-w-2xl space-y-6 p-4"><div><h1 className="text-2xl font-semibold">Create product tag</h1><p className="text-sm text-muted-foreground">Add a tag for organizing products.</p></div><Form action="/dashboard/products/tags" method="post" className="space-y-6">{({ errors, processing }) => <>
        <div className="grid gap-2"><Label htmlFor="name">Name</Label><Input id="name" name="name" required maxLength={255} /><InputError message={errors.name} /></div>
        <div className="grid gap-2"><Label htmlFor="slug">Slug (optional)</Label><Input id="slug" name="slug" maxLength={255} placeholder="Generated from the tag name" /><InputError message={errors.slug} /></div>
        <div className="grid gap-2"><Label htmlFor="description">Description</Label><textarea id="description" name="description" rows={4} className="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError message={errors.description} /></div>
        <div className="flex gap-3"><Button type="submit" disabled={processing}>Create tag</Button><Button variant="outline" asChild><Link href="/dashboard/products/tags">Cancel</Link></Button></div>
    </>}</Form></section></>;
}
