import { Form, Head, Link } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useState } from 'react';

type Role = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    permission_ids: number[];
};

type Permission = { id: number; name: string; slug: string };

export default function EditRole({ role, permissions }: { role: Role; permissions: Permission[] }) {
    const [permissionSearch, setPermissionSearch] = useState('');
    const search = permissionSearch.trim().toLowerCase();
    const visiblePermissionIds = new Set(
        permissions
            .filter((permission) => `${permission.name} ${permission.slug}`.toLowerCase().includes(search))
            .map((permission) => permission.id),
    );

    return (
        <>
            <Head title={`Edit ${role.name}`} />
            <section className="max-w-2xl space-y-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Edit role</h1>
                    <p className="text-sm text-muted-foreground">Update the {role.name} role.</p>
                </div>
                <Form action={`/dashboard/roles/${role.id}`} method="put" options={{ preserveScroll: true }} className="space-y-6">
                    {({ errors, processing }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="name">Name</Label>
                                <Input id="name" name="name" defaultValue={role.name} required maxLength={100} />
                                <InputError message={errors.name} />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="slug">Slug</Label>
                                <Input id="slug" value={role.slug} readOnly />
                                <p className="text-sm text-muted-foreground">
                                    Slugs are fixed after creation because application permissions may depend on them.
                                </p>
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="description">Description</Label>
                                <textarea id="description" name="description" defaultValue={role.description ?? ''} rows={4} className="w-full rounded-md border bg-background px-3 py-2 text-sm" />
                                <InputError message={errors.description} />
                            </div>
                            <fieldset className="grid gap-3">
                                <legend className="text-sm font-medium">Permissions</legend>
                                <div className="grid gap-2">
                                    <Label htmlFor="permission-search">Search permissions</Label>
                                    <Input
                                        id="permission-search"
                                        value={permissionSearch}
                                        onChange={(event) => setPermissionSearch(event.target.value)}
                                        placeholder="Search by name or slug"
                                    />
                                </div>
                                {permissions.length ? permissions.map((permission) => (
                                    <label key={permission.id} hidden={!visiblePermissionIds.has(permission.id)} className="flex items-center gap-2 text-sm">
                                        <input
                                            type="checkbox"
                                            name="permission_ids[]"
                                            value={permission.id}
                                            defaultChecked={role.permission_ids.includes(permission.id)}
                                            className="size-4 rounded border-input"
                                        />
                                        <span>{permission.name}</span>
                                        <span className="text-muted-foreground">({permission.slug})</span>
                                    </label>
                                )) : <p className="text-sm text-muted-foreground">No permissions are available.</p>}
                                {permissions.length > 0 && visiblePermissionIds.size === 0 && (
                                    <p className="text-sm text-muted-foreground">No matching permissions.</p>
                                )}
                                <InputError message={errors.permission_ids} />
                            </fieldset>
                            <div className="flex items-center gap-3">
                                <Button type="submit" disabled={processing}>Save changes</Button>
                                <Button variant="outline" asChild><Link href="/dashboard/roles">Cancel</Link></Button>
                            </div>
                        </>
                    )}
                </Form>
            </section>
        </>
    );
}
