import { Form, Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

type User = {
    id: number;
    name: string;
    email: string;
    status: string;
    created_at: string | null;
};

type PaginatedUsers = {
    data: User[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

export default function UsersIndex({ users }: { users: PaginatedUsers }) {
    return (
        <>
            <Head title="Users" />

            <section className="space-y-4 p-4">
                <div className="flex items-center justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-semibold">Users</h1>
                        <p className="text-sm text-muted-foreground">
                            Manage registered users.
                        </p>
                    </div>
                    <Button asChild>
                        <Link href="/dashboard/users/create">Create user</Link>
                    </Button>
                </div>

                <div className="overflow-x-auto rounded-lg border">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-muted/50">
                            <tr>
                                <th className="px-4 py-3 font-medium">Name</th>
                                <th className="px-4 py-3 font-medium">Email</th>
                                <th className="px-4 py-3 font-medium">
                                    Status
                                </th>
                                <th className="px-4 py-3 font-medium">
                                    Joined
                                </th>
                                <th className="px-4 py-3 font-medium">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody className="divide-y">
                            {users.data.length > 0 ? (
                                users.data.map((user) => (
                                    <tr key={user.id}>
                                        <td className="px-4 py-3 font-medium">
                                            {user.name}
                                        </td>
                                        <td className="px-4 py-3">
                                            {user.email}
                                        </td>
                                        <td className="px-4 py-3 capitalize">
                                            {user.status}
                                        </td>
                                        <td className="px-4 py-3">
                                            {user.created_at
                                                ? new Date(
                                                      user.created_at,
                                                  ).toLocaleDateString()
                                                : '—'}
                                        </td>
                                        <td className="flex items-center gap-3 px-4 py-3">
                                            <Link
                                                href={`/dashboard/users/${user.id}/edit`}
                                                className="text-primary underline-offset-4 hover:underline"
                                            >
                                                Edit
                                            </Link>
                                            <Form
                                                action={`/dashboard/users/${user.id}`}
                                                method="delete"
                                                options={{
                                                    preserveScroll: true,
                                                }}
                                                onBefore={() =>
                                                    window.confirm(
                                                        `Delete ${user.name}? This action cannot be undone.`,
                                                    )
                                                }
                                            >
                                                {({ processing }) => (
                                                    <Button
                                                        type="submit"
                                                        variant="destructive"
                                                        size="sm"
                                                        disabled={processing}
                                                    >
                                                        Delete
                                                    </Button>
                                                )}
                                            </Form>
                                        </td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td
                                        colSpan={5}
                                        className="px-4 py-8 text-center text-muted-foreground"
                                    >
                                        No users found.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                <div className="flex items-center justify-between gap-4 text-sm">
                    <p className="text-muted-foreground">
                        {users.total > 0
                            ? `Showing ${users.from} to ${users.to} of ${users.total} users`
                            : 'No users to display'}
                    </p>
                    <nav aria-label="User pagination" className="flex gap-2">
                        {users.prev_page_url ? (
                            <Link
                                href={users.prev_page_url}
                                className="rounded-md border px-3 py-2 hover:bg-muted"
                            >
                                Previous
                            </Link>
                        ) : (
                            <span className="rounded-md border px-3 py-2 text-muted-foreground">
                                Previous
                            </span>
                        )}
                        {users.next_page_url ? (
                            <Link
                                href={users.next_page_url}
                                className="rounded-md border px-3 py-2 hover:bg-muted"
                            >
                                Next
                            </Link>
                        ) : (
                            <span className="rounded-md border px-3 py-2 text-muted-foreground">
                                Next
                            </span>
                        )}
                    </nav>
                </div>
            </section>
        </>
    );
}
