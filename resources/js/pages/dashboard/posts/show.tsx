import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

type Post = {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    content: string | null;
    status: string;
    order: number;
    published_at: string | null;
    user: { id: number; name: string } | null;
    categories: { id: number; name: string }[];
    tags: { id: number; name: string }[];
    featured_media: { id: number; name: string; file_path: string } | null;
};

export default function ShowPost({ post }: { post: Post }) {
    return (
        <>
            <Head title={post.title} />
            <section className="max-w-3xl space-y-6 p-4">
                <div className="flex items-start justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-semibold">{post.title}</h1>
                        <p className="text-sm text-muted-foreground">/{post.slug}</p>
                    </div>
                    <Button asChild><Link href={`/dashboard/posts/${post.id}/edit`}>Edit post</Link></Button>
                </div>
                <dl className="grid gap-4 rounded-lg border p-4 sm:grid-cols-2">
                    <div><dt className="text-sm text-muted-foreground">Status</dt><dd className="capitalize">{post.status}</dd></div>
                    <div><dt className="text-sm text-muted-foreground">Author</dt><dd>{post.user?.name ?? '—'}</dd></div>
                    <div><dt className="text-sm text-muted-foreground">Published</dt><dd>{post.published_at ? new Date(post.published_at).toLocaleString() : '—'}</dd></div>
                    <div><dt className="text-sm text-muted-foreground">Order</dt><dd>{post.order}</dd></div>
                    <div><dt className="text-sm text-muted-foreground">Categories</dt><dd>{post.categories.map((category) => category.name).join(', ') || '—'}</dd></div>
                    <div><dt className="text-sm text-muted-foreground">Tags</dt><dd>{post.tags.map((tag) => tag.name).join(', ') || '—'}</dd></div>
                    <div><dt className="text-sm text-muted-foreground">Featured media</dt><dd>{post.featured_media?.name ?? '—'}</dd></div>
                </dl>
                {post.excerpt && <p className="text-muted-foreground">{post.excerpt}</p>}
                <article className="whitespace-pre-wrap rounded-lg border p-4">{post.content || 'No content.'}</article>
                <Button variant="outline" asChild><Link href="/dashboard/posts">Back to posts</Link></Button>
            </section>
        </>
    );
}
