import { Form, Head, Link } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Permission = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
};

export default function EditPermission({ permission }: { permission: Permission }) {
    return (
        <>
            <Head title={`Edit ${permission.name}`} />
            <section className="max-w-2xl space-y-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Edit permission</h1>
                    <p className="text-sm text-muted-foreground">Update {permission.name}.</p>
                </div>
                <Form action={`/dashboard/permissions/${permission.id}`} method="put" options={{ preserveScroll: true }} className="space-y-6">
                    {({ errors, processing }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="name">Name</Label>
                                <Input id="name" name="name" defaultValue={permission.name} required maxLength={255} />
                                <InputError message={errors.name} />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="slug">Slug</Label>
                                <Input id="slug" value={permission.slug} readOnly />
                                <p className="text-sm text-muted-foreground">Permission slugs remain fixed after creation because application authorization may depend on them.</p>
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="description">Description</Label>
                                <textarea id="description" name="description" defaultValue={permission.description ?? ''} rows={4} className="w-full rounded-md border bg-background px-3 py-2 text-sm" />
                                <InputError message={errors.description} />
                            </div>
                            <div className="flex items-center gap-3">
                                <Button type="submit" disabled={processing}>Save changes</Button>
                                <Button variant="outline" asChild><Link href="/dashboard/permissions">Cancel</Link></Button>
                            </div>
                        </>
                    )}
                </Form>
            </section>
        </>
    );
}
