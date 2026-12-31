import { Form, Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

type Role = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    created_at: string | null;
};

type PaginatedRoles = {
    data: Role[];
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

export default function RolesIndex({ roles }: { roles: PaginatedRoles }) {
    return (
        <>
            <Head title="Roles" />

            <section className="space-y-4 p-4">
                <div className="flex items-center justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-semibold">Roles</h1>
                        <p className="text-sm text-muted-foreground">
                            Manage the roles available in your application.
                        </p>
                    </div>
                    <Button asChild>
                        <Link href="/dashboard/roles/create">Create role</Link>
                    </Button>
                </div>

                <div className="overflow-x-auto rounded-lg border">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-muted/50">
                            <tr>
                                <th className="px-4 py-3 font-medium">Name</th>
                                <th className="px-4 py-3 font-medium">Slug</th>
                                <th className="px-4 py-3 font-medium">Description</th>
                                <th className="px-4 py-3 font-medium">Created</th>
                                <th className="px-4 py-3 font-medium">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y">
                            {roles.data.length > 0 ? (
                                roles.data.map((role) => (
                                    <tr key={role.id}>
                                        <td className="px-4 py-3 font-medium">{role.name}</td>
                                        <td className="px-4 py-3">{role.slug}</td>
                                        <td className="px-4 py-3">{role.description || '—'}</td>
                                        <td className="px-4 py-3">
                                            {role.created_at
                                                ? new Date(role.created_at).toLocaleDateString()
                                                : '—'}
                                        </td>
                                        <td className="flex items-center gap-3 px-4 py-3">
                                            <Link
                                                href={`/dashboard/roles/${role.id}/edit`}
                                                className="text-primary underline-offset-4 hover:underline"
                                            >
                                                Edit
                                            </Link>
                                            <Form
                                                action={`/dashboard/roles/${role.id}`}
                                                method="delete"
                                                options={{ preserveScroll: true }}
                                                onBefore={() =>
                                                    window.confirm(`Delete the ${role.name} role? This cannot be undone.`)
                                                }
                                            >
                                                {({ processing }) => (
                                                    <Button type="submit" variant="destructive" size="sm" disabled={processing}>
                                                        Delete
                                                    </Button>
                                                )}
                                            </Form>
                                        </td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td colSpan={5} className="px-4 py-8 text-center text-muted-foreground">
                                        No roles found.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                <div className="flex items-center justify-between gap-4 text-sm">
                    <p className="text-muted-foreground">
                        {roles.total > 0
                            ? `Showing ${roles.from} to ${roles.to} of ${roles.total} roles`
                            : 'No roles to display'}
                    </p>
                    <nav aria-label="Role pagination" className="flex gap-2">
                        {roles.prev_page_url ? (
                            <Link href={roles.prev_page_url} className="rounded-md border px-3 py-2 hover:bg-muted">
                                Previous
                            </Link>
                        ) : (
                            <span className="rounded-md border px-3 py-2 text-muted-foreground">Previous</span>
                        )}
                        {roles.next_page_url ? (
                            <Link href={roles.next_page_url} className="rounded-md border px-3 py-2 hover:bg-muted">
                                Next
                            </Link>
                        ) : (
                            <span className="rounded-md border px-3 py-2 text-muted-foreground">Next</span>
                        )}
                    </nav>
                </div>
            </section>
        </>
    );
}
