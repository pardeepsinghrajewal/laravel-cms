import { Form, Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

type Post = {
    id: number;
    title: string;
    slug: string;
    status: string;
    created_at: string | null;
    user: { id: number; name: string } | null;
    categories: { id: number; name: string }[];
};

type PaginatedPosts = {
    data: Post[];
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

export default function PostsIndex({
    posts,
    filters,
}: {
    posts: PaginatedPosts;
    filters: { search: string };
}) {
    return (
        <>
            <Head title="Posts" />
            <section className="space-y-4 p-4">
                <div className="flex items-center justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-semibold">Posts</h1>
                        <p className="text-sm text-muted-foreground">Manage posts and publishing status.</p>
                    </div>
                    <Button asChild><Link href="/dashboard/posts/create">Create post</Link></Button>
                </div>

                <Form action="/dashboard/posts" method="get" className="flex max-w-lg gap-2">
                    <Input name="search" defaultValue={filters.search} placeholder="Search posts" />
                    <Button type="submit" variant="outline">Search</Button>
                </Form>

                <div className="overflow-x-auto rounded-lg border">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-muted/50">
                            <tr>
                                <th className="px-4 py-3 font-medium">Title</th>
                                <th className="px-4 py-3 font-medium">Status</th>
                                <th className="px-4 py-3 font-medium">Author</th>
                                <th className="px-4 py-3 font-medium">Categories</th>
                                <th className="px-4 py-3 font-medium">Created</th>
                                <th className="px-4 py-3 font-medium">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y">
                            {posts.data.length ? posts.data.map((post) => (
                                <tr key={post.id}>
                                    <td className="px-4 py-3">
                                        <Link href={`/dashboard/posts/${post.id}`} className="font-medium text-primary underline-offset-4 hover:underline">{post.title}</Link>
                                        <div className="text-xs text-muted-foreground">/{post.slug}</div>
                                    </td>
                                    <td className="px-4 py-3 capitalize">{post.status}</td>
                                    <td className="px-4 py-3">{post.user?.name ?? '—'}</td>
                                    <td className="px-4 py-3">{post.categories.map((category) => category.name).join(', ') || '—'}</td>
                                    <td className="px-4 py-3">{post.created_at ? new Date(post.created_at).toLocaleDateString() : '—'}</td>
                                    <td className="flex items-center gap-3 px-4 py-3">
                                        <Link href={`/dashboard/posts/${post.id}/edit`} className="text-primary underline-offset-4 hover:underline">Edit</Link>
                                        <Form action={`/dashboard/posts/${post.id}`} method="delete" options={{ preserveScroll: true }} onBefore={() => window.confirm(`Move “${post.title}” to trash?`)}>
                                            {({ processing }) => <Button type="submit" variant="destructive" size="sm" disabled={processing}>Delete</Button>}
                                        </Form>
                                    </td>
                                </tr>
                            )) : (
                                <tr><td colSpan={6} className="px-4 py-8 text-center text-muted-foreground">No posts found.</td></tr>
                            )}
                        </tbody>
                    </table>
                </div>

                <div className="flex items-center justify-between gap-4 text-sm">
                    <p className="text-muted-foreground">{posts.total ? `Showing ${posts.from} to ${posts.to} of ${posts.total} posts` : 'No posts to display'}</p>
                    <nav aria-label="Post pagination" className="flex gap-2">
                        {posts.prev_page_url ? <Link href={posts.prev_page_url} className="rounded-md border px-3 py-2 hover:bg-muted">Previous</Link> : <span className="rounded-md border px-3 py-2 text-muted-foreground">Previous</span>}
                        {posts.next_page_url ? <Link href={posts.next_page_url} className="rounded-md border px-3 py-2 hover:bg-muted">Next</Link> : <span className="rounded-md border px-3 py-2 text-muted-foreground">Next</span>}
                    </nav>
                </div>
            </section>
        </>
    );
}
