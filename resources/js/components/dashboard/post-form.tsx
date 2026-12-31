import { Form, Link } from '@inertiajs/react';
import { useState } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Post = {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    content: string | null;
    featured_media_id: number | null;
    featured_media_url?: string | null;
    status: string;
    order: number;
    published_at: string | null;
    category_ids: number[];
    tag_ids: number[];
};

type Option = { id: number; name: string };
type UploadOption = { id: number; name: string; file_name: string; url: string };

export function PostForm({
    post,
    categories,
    tags,
    uploads,
    statuses,
    defaultStatus,
    scheduledStatus,
}: {
    post?: Post;
    categories: Option[];
    tags: Option[];
    uploads: UploadOption[];
    statuses: string[];
    defaultStatus: string;
    scheduledStatus: string;
}) {
    const [selectedStatus, setSelectedStatus] = useState(post?.status ?? defaultStatus);
    const [publishedAt, setPublishedAt] = useState(post?.published_at
        ? new Date(post.published_at).toISOString().slice(0, 16)
        : '');
    const [selectedMediaId, setSelectedMediaId] = useState(String(post?.featured_media_id ?? ''));
    const [localImageUrl, setLocalImageUrl] = useState<string | null>(null);
    const selectedUpload = uploads.find((upload) => String(upload.id) === selectedMediaId);
    const previewUrl = localImageUrl ?? selectedUpload?.url ?? (selectedMediaId === String(post?.featured_media_id ?? '') ? post?.featured_media_url : null);

    const setImagePreview = (file?: File) => {
        if (localImageUrl) URL.revokeObjectURL(localImageUrl);
        setLocalImageUrl(file ? URL.createObjectURL(file) : null);
    };

    return (
        <Form
            action={post ? `/dashboard/posts/${post.id}` : '/dashboard/posts'}
            method={post ? 'put' : 'post'}
            options={{ preserveScroll: true }}
            className="space-y-6"
            onError={(errors) => {
                const firstErrorField = Object.keys(errors)[0]?.split('.')[0];

                if (!firstErrorField) {
                    return;
                }

                window.requestAnimationFrame(() => {
                    const field = Array.from(
                        document.querySelectorAll<HTMLElement>('input, select, textarea'),
                    ).find((element) =>
                        element.name === firstErrorField
                        || element.name === `${firstErrorField}[]`
                        || element.id === firstErrorField,
                    );

                    field?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    field?.focus({ preventScroll: true });
                });
            }}
        >
            {({ errors, processing }) => (
                <>
                    <div className="grid gap-2">
                        <Label htmlFor="title">Title</Label>
                        <Input id="title" name="title" defaultValue={post?.title} required maxLength={255} />
                        <InputError message={errors.title} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="slug">Slug</Label>
                        <Input id="slug" name="slug" defaultValue={post?.slug} placeholder="Generated from title when blank" maxLength={255} />
                        <InputError message={errors.slug} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="excerpt">Excerpt</Label>
                        <textarea id="excerpt" name="excerpt" defaultValue={post?.excerpt ?? ''} rows={3} className="w-full rounded-md border bg-background px-3 py-2 text-sm" />
                        <InputError message={errors.excerpt} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="content">Content</Label>
                        <textarea id="content" name="content" defaultValue={post?.content ?? ''} rows={12} className="w-full rounded-md border bg-background px-3 py-2 text-sm" />
                        <InputError message={errors.content} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="status">Status</Label>
                        <select id="status" name="status" value={selectedStatus} onChange={(event) => setSelectedStatus(event.target.value)} required className="h-10 rounded-md border bg-background px-3 text-sm">
                            {statuses.map((status) => (
                                <option key={status} value={status}>{status}</option>
                            ))}
                        </select>
                        <InputError message={errors.status} />
                    </div>

                    {selectedStatus === scheduledStatus && (
                        <div className="grid gap-2">
                            <Label htmlFor="published_at">Publish date</Label>
                            <Input id="published_at" name="published_at" type="datetime-local" value={publishedAt} onChange={(event) => setPublishedAt(event.target.value)} required />
                            <InputError message={errors.published_at} />
                        </div>
                    )}

                    <div className="grid gap-2">
                        <Label htmlFor="order">Display order</Label>
                        <Input id="order" name="order" type="number" min={0} defaultValue={post?.order ?? 0} required />
                        <InputError message={errors.order} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="featured_media_id">Featured media</Label>
                        <Input id="featured_image" name="featured_image" type="file" accept="image/*" onChange={(event) => setImagePreview(event.target.files?.[0])} />
                        <InputError message={errors.featured_image} />
                        {previewUrl && (
                            <img
                                src={previewUrl}
                                alt={selectedUpload?.name ?? 'Selected featured image'}
                                className="max-h-56 w-fit rounded-md border object-contain"
                            />
                        )}
                        <select id="featured_media_id" name="featured_media_id" value={selectedMediaId} onChange={(event) => { setSelectedMediaId(event.target.value); setImagePreview(); }} className="h-10 rounded-md border bg-background px-3 text-sm">
                            <option value="">No featured media</option>
                            {uploads.map((upload) => (
                                <option key={upload.id} value={upload.id}>{upload.name} ({upload.file_name})</option>
                            ))}
                        </select>
                        <InputError message={errors.featured_media_id} />
                    </div>

                    <fieldset className="grid gap-3">
                        <legend className="text-sm font-medium">Categories</legend>
                        {categories.length ? categories.map((category) => (
                            <label key={category.id} className="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="category_ids[]" value={category.id} defaultChecked={post?.category_ids.includes(category.id)} className="size-4 rounded border-input" />
                                {category.name}
                            </label>
                        )) : <p className="text-sm text-muted-foreground">No categories available.</p>}
                        <InputError message={errors.category_ids} />
                    </fieldset>

                    <fieldset className="grid gap-3">
                        <legend className="text-sm font-medium">Tags</legend>
                        {tags.length ? tags.map((tag) => (
                            <label key={tag.id} className="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="tag_ids[]" value={tag.id} defaultChecked={post?.tag_ids.includes(tag.id)} className="size-4 rounded border-input" />
                                {tag.name}
                            </label>
                        )) : <p className="text-sm text-muted-foreground">No tags available.</p>}
                        <InputError message={errors.tag_ids} />
                    </fieldset>

                    <div className="flex items-center gap-3">
                        <Button type="submit" disabled={processing}>{post ? 'Save changes' : 'Create post'}</Button>
                        <Button variant="outline" asChild><Link href="/dashboard/posts">Cancel</Link></Button>
                    </div>
                </>
            )}
        </Form>
    );
}
