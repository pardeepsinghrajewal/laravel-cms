import { Form, Head, Link } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

type User = {
    id: number;
    name: string;
    email: string;
    status: string;
    role_ids: number[];
};

type Role = { id: number; name: string; slug: string };

export default function EditUser({
    user,
    statuses,
    roles,
}: {
    user: User;
    statuses: string[];
    roles: Role[];
}) {
    return (
        <>
            <Head title={`Edit ${user.name}`} />

            <section className="max-w-2xl space-y-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Edit user</h1>
                    <p className="text-sm text-muted-foreground">
                        Update {user.name}&apos;s account details.
                    </p>
                </div>

                <Form
                    action={`/dashboard/users/${user.id}`}
                    method="put"
                    options={{ preserveScroll: true }}
                    className="space-y-6"
                >
                    {({ errors, processing }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="name">Name</Label>
                                <Input
                                    id="name"
                                    name="name"
                                    defaultValue={user.name}
                                    required
                                    autoComplete="name"
                                />
                                <InputError message={errors.name} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="email">Email address</Label>
                                <Input
                                    id="email"
                                    name="email"
                                    type="email"
                                    defaultValue={user.email}
                                    required
                                    autoComplete="email"
                                />
                                <InputError message={errors.email} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="status">Status</Label>
                                <Select
                                    name="status"
                                    defaultValue={user.status}
                                    required
                                >
                                    <SelectTrigger
                                        id="status"
                                        className="w-full"
                                    >
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {statuses.map((status) => (
                                            <SelectItem
                                                key={status}
                                                value={status}
                                                className="capitalize"
                                            >
                                                {status}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                                <InputError message={errors.status} />
                            </div>

                            <fieldset className="grid gap-3">
                                <legend className="text-sm font-medium">Roles</legend>
                                {roles.length ? roles.map((role) => (
                                    <label key={role.id} className="flex items-center gap-2 text-sm">
                                        <input
                                            type="checkbox"
                                            name="role_ids[]"
                                            value={role.id}
                                            defaultChecked={user.role_ids.includes(role.id)}
                                            className="size-4 rounded border-input"
                                        />
                                        <span>{role.name}</span>
                                        <span className="text-muted-foreground">({role.slug})</span>
                                    </label>
                                )) : <p className="text-sm text-muted-foreground">No roles are available.</p>}
                                <InputError message={errors.role_ids} />
                            </fieldset>

                            <div className="flex items-center gap-3">
                                <Button type="submit" disabled={processing}>
                                    Save changes
                                </Button>
                                <Button variant="outline" asChild>
                                    <Link href="/dashboard/users">Cancel</Link>
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </section>
        </>
    );
}
