import { Head } from '@inertiajs/react';
import { PostForm } from '@/components/dashboard/post-form';

type Post = {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    content: string | null;
    featured_media_id: number | null;
    featured_media_url: string | null;
    status: string;
    order: number;
    published_at: string | null;
    category_ids: number[];
    tag_ids: number[];
};
type Option = { id: number; name: string };
type UploadOption = { id: number; name: string; file_name: string; url: string };

export default function EditPost({
    post,
    categories,
    tags,
    uploads,
    statuses,
    defaultStatus,
    scheduledStatus,
}: {
    post: Post;
    categories: Option[];
    tags: Option[];
    uploads: UploadOption[];
    statuses: string[];
    defaultStatus: string;
    scheduledStatus: string;
}) {
    return (
        <>
            <Head title={`Edit ${post.title}`} />
            <section className="max-w-3xl space-y-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Edit post</h1>
                    <p className="text-sm text-muted-foreground">Update {post.title}.</p>
                </div>
                <PostForm post={post} categories={categories} tags={tags} uploads={uploads} statuses={statuses} defaultStatus={defaultStatus} scheduledStatus={scheduledStatus} />
            </section>
        </>
    );
}
