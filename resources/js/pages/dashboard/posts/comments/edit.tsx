import { Head } from '@inertiajs/react';
import { CommentForm } from '@/components/dashboard/comment-form';
type ModelOption = { id: number; title: string };
type Comment = { id: number; model_id: number; body: string; status: string };
type Context = 'posts' | 'products';
export default function EditComment({ comment, models, statuses, context }: { comment: Comment; models: ModelOption[]; statuses: string[]; context: Context }) {
    return <><Head title="Edit comment" /><section className="max-w-2xl space-y-6 p-4"><div><h1 className="text-2xl font-semibold">Edit comment</h1><p className="text-sm text-muted-foreground">Update the comment or its moderation status.</p></div><CommentForm comment={comment} models={models} statuses={statuses} context={context} /></section></>;
}
