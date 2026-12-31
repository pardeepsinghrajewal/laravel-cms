import { Form, Head, Link } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
type Parent = { id: number; name: string };
export default function CreateProductCategory({ parents }: { parents: Parent[] }) {
    return <><Head title="Create product category" /><section className="max-w-2xl space-y-6 p-4"><div><h1 className="text-2xl font-semibold">Create product category</h1><p className="text-sm text-muted-foreground">Organize products into categories.</p></div><Form action="/dashboard/products/categories" method="post" className="space-y-6">{({ errors, processing }) => <>
        <div className="grid gap-2"><Label htmlFor="name">Name</Label><Input id="name" name="name" required maxLength={255} /><InputError message={errors.name} /></div>
        <div className="grid gap-2"><Label htmlFor="slug">Slug (optional)</Label><Input id="slug" name="slug" maxLength={255} placeholder="Generated from the category name" /><InputError message={errors.slug} /></div>
        <div className="grid gap-2"><Label htmlFor="parent_id">Parent category</Label><select id="parent_id" name="parent_id" defaultValue="" className="h-10 rounded-md border bg-background px-3 text-sm"><option value="">None</option>{parents.map((parent) => <option key={parent.id} value={parent.id}>{parent.name}</option>)}</select><InputError message={errors.parent_id} /></div>
        <div className="grid gap-2"><Label htmlFor="description">Description</Label><textarea id="description" name="description" rows={4} className="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError message={errors.description} /></div>
        <div className="flex gap-3"><Button type="submit" disabled={processing}>Create category</Button><Button variant="outline" asChild><Link href="/dashboard/products/categories">Cancel</Link></Button></div>
    </>}</Form></section></>;
}
