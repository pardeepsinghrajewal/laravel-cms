import { Form, Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

type Permission = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    roles_count: number;
    created_at: string | null;
};

type PaginatedPermissions = {
    data: Permission[];
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

export default function PermissionsIndex({ permissions, filters }: {
    permissions: PaginatedPermissions;
    filters: { search: string };
}) {
    return (
        <>
            <Head title="Permissions" />
            <section className="space-y-4 p-4">
                <div className="flex items-center justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-semibold">Permissions</h1>
                        <p className="text-sm text-muted-foreground">Manage permissions available to roles.</p>
                    </div>
                    <Button asChild><Link href="/dashboard/permissions/create">Create permission</Link></Button>
                </div>

                <Form action="/dashboard/permissions" method="get" className="flex max-w-lg gap-2">
                    <Input name="search" defaultValue={filters.search} placeholder="Search permissions" />
                    <Button type="submit" variant="outline">Search</Button>
                </Form>

                <div className="overflow-x-auto rounded-lg border">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-muted/50">
                            <tr>
                                <th className="px-4 py-3 font-medium">Name</th>
                                <th className="px-4 py-3 font-medium">Slug</th>
                                <th className="px-4 py-3 font-medium">Description</th>
                                <th className="px-4 py-3 font-medium">Roles</th>
                                <th className="px-4 py-3 font-medium">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y">
                            {permissions.data.length > 0 ? permissions.data.map((permission) => (
                                <tr key={permission.id}>
                                    <td className="px-4 py-3 font-medium">{permission.name}</td>
                                    <td className="px-4 py-3">{permission.slug}</td>
                                    <td className="px-4 py-3">{permission.description || '—'}</td>
                                    <td className="px-4 py-3">{permission.roles_count}</td>
                                    <td className="flex items-center gap-3 px-4 py-3">
                                        <Link href={`/dashboard/permissions/${permission.id}/edit`} className="text-primary underline-offset-4 hover:underline">Edit</Link>
                                        <Form
                                            action={`/dashboard/permissions/${permission.id}`}
                                            method="delete"
                                            options={{ preserveScroll: true }}
                                            onBefore={() => window.confirm(`Delete ${permission.name}? This removes it from all assigned roles.`)}
                                        >
                                            {({ processing }) => (
                                                <Button type="submit" variant="destructive" size="sm" disabled={processing}>Delete</Button>
                                            )}
                                        </Form>
                                    </td>
                                </tr>
                            )) : (
                                <tr><td colSpan={5} className="px-4 py-8 text-center text-muted-foreground">No permissions found.</td></tr>
                            )}
                        </tbody>
                    </table>
                </div>

                <div className="flex items-center justify-between gap-4 text-sm">
                    <p className="text-muted-foreground">
                        {permissions.total > 0
                            ? `Showing ${permissions.from} to ${permissions.to} of ${permissions.total} permissions`
                            : 'No permissions to display'}
                    </p>
                    <nav aria-label="Permission pagination" className="flex gap-2">
                        {permissions.prev_page_url ? <Link href={permissions.prev_page_url} className="rounded-md border px-3 py-2 hover:bg-muted">Previous</Link> : <span className="rounded-md border px-3 py-2 text-muted-foreground">Previous</span>}
                        {permissions.next_page_url ? <Link href={permissions.next_page_url} className="rounded-md border px-3 py-2 hover:bg-muted">Next</Link> : <span className="rounded-md border px-3 py-2 text-muted-foreground">Next</span>}
                    </nav>
                </div>
            </section>
        </>
    );
}
