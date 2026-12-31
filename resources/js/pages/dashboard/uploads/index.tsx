import { Form, Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

type Upload = { id: number; name: string; file_name: string; mime_type: string; file_size: number; alt_text: string | null; created_at: string; url: string; user: { name: string } | null };
type Page = { data: Upload[]; from: number | null; to: number | null; total: number; prev_page_url: string | null; next_page_url: string | null };
export default function UploadsIndex({ uploads, filters }: { uploads: Page; filters: { search: string } }) {
    return <><Head title="Uploads" /><section className="space-y-4 p-4">
        <div className="flex items-center justify-between gap-4"><div><h1 className="text-2xl font-semibold">Uploads</h1><p className="text-sm text-muted-foreground">Manage images in the media library.</p></div><Button asChild><Link href="/dashboard/uploads/create">Upload image</Link></Button></div>
        <Form action="/dashboard/uploads" method="get" className="flex max-w-lg gap-2"><Input name="search" defaultValue={filters.search} placeholder="Search uploads" /><Button type="submit" variant="outline">Search</Button></Form>
        {uploads.data.length ? <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">{uploads.data.map((upload) => <article key={upload.id} className="overflow-hidden rounded-lg border">
            <Link href={`/dashboard/uploads/${upload.id}`}><img src={upload.url} alt={upload.alt_text ?? upload.name} className="h-48 w-full bg-muted object-cover" /></Link>
            <div className="space-y-2 p-4"><Link href={`/dashboard/uploads/${upload.id}`} className="font-medium hover:underline">{upload.name}</Link><p className="truncate text-sm text-muted-foreground">{upload.file_name}</p><p className="text-xs text-muted-foreground">{(upload.file_size / 1024).toFixed(0)} KB · {upload.user?.name ?? 'Unknown user'}</p>
                <div className="flex items-center gap-3"><Link href={`/dashboard/uploads/${upload.id}/edit`} className="text-sm text-primary hover:underline">Edit</Link><Form action={`/dashboard/uploads/${upload.id}`} method="delete" onBefore={() => window.confirm(`Delete “${upload.name}”? Posts using it will have their featured image cleared.`)}><button type="submit" className="text-sm text-destructive hover:underline">Delete</button></Form></div>
            </div>
        </article>)}</div> : <div className="rounded-lg border p-8 text-center text-sm text-muted-foreground">No uploads found.</div>}
        <div className="flex items-center justify-between gap-4 text-sm"><p className="text-muted-foreground">{uploads.total ? `Showing ${uploads.from} to ${uploads.to} of ${uploads.total} uploads` : 'No uploads to display'}</p><nav aria-label="Upload pagination" className="flex gap-2">{uploads.prev_page_url ? <Link href={uploads.prev_page_url} className="rounded-md border px-3 py-2 hover:bg-muted">Previous</Link> : <span className="rounded-md border px-3 py-2 text-muted-foreground">Previous</span>}{uploads.next_page_url ? <Link href={uploads.next_page_url} className="rounded-md border px-3 py-2 hover:bg-muted">Next</Link> : <span className="rounded-md border px-3 py-2 text-muted-foreground">Next</span>}</nav></div>
    </section></>;
}
