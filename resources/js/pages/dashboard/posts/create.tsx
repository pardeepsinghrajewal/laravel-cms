import { Head } from '@inertiajs/react';
import { PostForm } from '@/components/dashboard/post-form';

type Option = { id: number; name: string };
type UploadOption = { id: number; name: string; file_name: string; url: string };

export default function CreatePost({
    categories,
    tags,
    uploads,
    statuses,
    defaultStatus,
    scheduledStatus,
}: {
    categories: Option[];
    tags: Option[];
    uploads: UploadOption[];
    statuses: string[];
    defaultStatus: string;
    scheduledStatus: string;
}) {
    return (
        <>
            <Head title="Create post" />
            <section className="max-w-3xl space-y-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Create post</h1>
                    <p className="text-sm text-muted-foreground">Write and publish a post.</p>
                </div>
                <PostForm categories={categories} tags={tags} uploads={uploads} statuses={statuses} defaultStatus={defaultStatus} scheduledStatus={scheduledStatus} />
            </section>
        </>
    );
}
