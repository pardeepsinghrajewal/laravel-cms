import { Form, Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

type Upload = { id: number; name: string; file_name: string; file_path: string; mime_type: string; file_size: number; alt_text: string | null; created_at: string; url: string; user: { name: string } | null };
export default function ShowUpload({ upload }: { upload: Upload }) {
    return <><Head title={upload.name} /><section className="max-w-3xl space-y-6 p-4">
        <div className="flex items-start justify-between"><div><h1 className="text-2xl font-semibold">{upload.name}</h1><p className="text-sm text-muted-foreground">{upload.file_name}</p></div><Button asChild><Link href={`/dashboard/uploads/${upload.id}/edit`}>Edit</Link></Button></div>
        <img src={upload.url} alt={upload.alt_text ?? upload.name} className="max-h-[32rem] w-fit rounded-md border object-contain" />
        <dl className="grid gap-3 text-sm sm:grid-cols-2"><div><dt className="text-muted-foreground">Type</dt><dd>{upload.mime_type}</dd></div><div><dt className="text-muted-foreground">Size</dt><dd>{(upload.file_size / 1024).toFixed(0)} KB</dd></div><div><dt className="text-muted-foreground">Alt text</dt><dd>{upload.alt_text || '—'}</dd></div><div><dt className="text-muted-foreground">Uploaded by</dt><dd>{upload.user?.name ?? '—'}</dd></div></dl>
        <Form action={`/dashboard/uploads/${upload.id}`} method="delete" onBefore={() => window.confirm(`Delete “${upload.name}”? Posts using it will have their featured image cleared.`)}><Button type="submit" variant="destructive">Delete upload</Button></Form>
    </section></>;
}
