import { Head } from '@inertiajs/react';
import { CommentForm } from '@/components/dashboard/comment-form';
type ModelOption = { id: number; title: string };
type Context = 'posts' | 'products';
export default function CreateComment({ models, statuses, context, defaultStatus }: { models: ModelOption[]; statuses: string[]; context: Context; defaultStatus: string }) {
    const modelName = context === 'products' ? 'product' : 'post';
    return <><Head title="Create comment" /><section className="max-w-2xl space-y-6 p-4"><div><h1 className="text-2xl font-semibold">Create comment</h1><p className="text-sm text-muted-foreground">Add a comment to a {modelName}.</p></div><CommentForm models={models} statuses={statuses} context={context} defaultStatus={defaultStatus} /></section></>;
}
