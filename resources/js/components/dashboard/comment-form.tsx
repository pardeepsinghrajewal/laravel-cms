import { Form, Link } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
type ModelOption = { id: number; title: string };
type Comment = { id: number; model_id: number; body: string; status: string };
type Context = 'posts' | 'products';
export function CommentForm({ comment, models, statuses, context, defaultStatus }: { comment?: Comment; models: ModelOption[]; statuses: string[]; context: Context; defaultStatus?: string }) {
    const basePath = `/dashboard/${context}/comments`;
    const modelName = context === 'products' ? 'product' : 'post';
    return <Form action={comment ? `${basePath}/${comment.id}` : basePath} method={comment ? 'put' : 'post'} options={{ preserveScroll: true }} className="space-y-6">{({ errors, processing }) => <>
        <div className="grid gap-2"><Label htmlFor="model_id">{modelName === 'product' ? 'Product' : 'Post'}</Label><select id="model_id" name="model_id" defaultValue={comment?.model_id ?? ''} required className="h-10 rounded-md border bg-background px-3 text-sm"><option value="" disabled>Select a {modelName}</option>{models.map((model) => <option key={model.id} value={model.id}>{model.title}</option>)}</select><InputError message={errors.model_id} /></div>
        <div className="grid gap-2"><Label htmlFor="body">Comment</Label><textarea id="body" name="body" defaultValue={comment?.body} required rows={7} maxLength={10000} className="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError message={errors.body} /></div>
        <div className="grid gap-2"><Label htmlFor="status">Status</Label><select id="status" name="status" defaultValue={comment?.status ?? defaultStatus ?? statuses[0] ?? ''} required className="h-10 rounded-md border bg-background px-3 text-sm">{statuses.map((status) => <option key={status} value={status}>{status}</option>)}</select><InputError message={errors.status} /></div>
        <div className="flex gap-3"><Button type="submit" disabled={processing}>{comment ? 'Save changes' : 'Create comment'}</Button><Button variant="outline" asChild><Link href={basePath}>Cancel</Link></Button></div>
    </>}</Form>;
}
