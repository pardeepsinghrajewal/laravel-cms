import { Form, Head, Link } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

export default function CreatePermission() {
    return (
        <>
            <Head title="Create permission" />
            <section className="max-w-2xl space-y-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Create permission</h1>
                    <p className="text-sm text-muted-foreground">Add a permission that can be assigned to roles.</p>
                </div>
                <Form action="/dashboard/permissions" method="post" options={{ preserveScroll: true }} className="space-y-6">
                    {({ errors, processing }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="name">Name</Label>
                                <Input id="name" name="name" required maxLength={255} />
                                <InputError message={errors.name} />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="slug">Slug</Label>
                                <Input id="slug" name="slug" required maxLength={255} placeholder="posts.create" />
                                <p className="text-sm text-muted-foreground">Use a stable identifier, such as posts.create.</p>
                                <InputError message={errors.slug} />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="description">Description</Label>
                                <textarea id="description" name="description" rows={4} className="w-full rounded-md border bg-background px-3 py-2 text-sm" />
                                <InputError message={errors.description} />
                            </div>
                            <div className="flex items-center gap-3">
                                <Button type="submit" disabled={processing}>Create permission</Button>
                                <Button variant="outline" asChild><Link href="/dashboard/permissions">Cancel</Link></Button>
                            </div>
                        </>
                    )}
                </Form>
            </section>
        </>
    );
}
