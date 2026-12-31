import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
type Comment = { id: number; body: string; status: string; created_at: string; model: { id: number; title: string; slug: string } | null; user: { name: string } | null; parent: { id: number; body: string } | null };
export default function ShowComment({ comment, context }: { comment: Comment; context: 'posts' | 'products' }) {
    const basePath = `/dashboard/${context}/comments`;
    const modelPath = `/dashboard/${context}`;
    const modelLabel = context === 'products' ? 'Product' : 'Post';
    return <><Head title="Comment" /><section className="max-w-3xl space-y-6 p-4"><div className="flex items-start justify-between"><div><h1 className="text-2xl font-semibold">Comment</h1><p className="text-sm text-muted-foreground">{comment.created_at ? new Date(comment.created_at).toLocaleString() : ''}</p></div><Button asChild><Link href={`${basePath}/${comment.id}/edit`}>Edit comment</Link></Button></div>
        <dl className="grid gap-3 text-sm sm:grid-cols-2"><div><dt className="text-muted-foreground">{modelLabel}</dt><dd>{comment.model ? <Link className="text-primary hover:underline" href={`${modelPath}/${comment.model.id}`}>{comment.model.title}</Link> : '—'}</dd></div><div><dt className="text-muted-foreground">Author</dt><dd>{comment.user?.name ?? 'Guest'}</dd></div><div><dt className="text-muted-foreground">Status</dt><dd className="capitalize">{comment.status}</dd></div></dl>
        <article className="whitespace-pre-wrap rounded-lg border p-4">{comment.body}</article>{comment.parent && <p className="text-sm text-muted-foreground">Reply to: {comment.parent.body}</p>}<Button variant="outline" asChild><Link href={basePath}>Back to comments</Link></Button>
    </section></>;
}
