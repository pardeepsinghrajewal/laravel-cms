import { Form, Head, Link } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Upload = { id: number; name: string; file_name: string; mime_type: string; file_size: number; alt_text: string | null; url: string };
export default function EditUpload({ upload }: { upload: Upload }) {
    return <><Head title={`Edit ${upload.name}`} /><section className="max-w-2xl space-y-6 p-4">
        <div><h1 className="text-2xl font-semibold">Edit upload</h1><p className="text-sm text-muted-foreground">Update image details or replace the image.</p></div>
        <img src={upload.url} alt={upload.alt_text ?? upload.name} className="max-h-80 w-fit rounded-md border object-contain" />
        <p className="text-sm text-muted-foreground">{upload.file_name} · {(upload.file_size / 1024).toFixed(0)} KB · {upload.mime_type}</p>
        <Form action={`/dashboard/uploads/${upload.id}`} method="put" encType="multipart/form-data" className="space-y-6">{({ errors, processing }) => <>
            <div className="grid gap-2"><Label htmlFor="name">Name</Label><Input id="name" name="name" defaultValue={upload.name} required maxLength={255} /><InputError message={errors.name} /></div>
            <div className="grid gap-2"><Label htmlFor="alt_text">Alt text</Label><Input id="alt_text" name="alt_text" defaultValue={upload.alt_text ?? ''} maxLength={255} /><InputError message={errors.alt_text} /></div>
            <div className="grid gap-2"><Label htmlFor="file">Replace image (optional)</Label><Input id="file" name="file" type="file" accept="image/*" /><InputError message={errors.file} /></div>
            <div className="flex gap-3"><Button type="submit" disabled={processing}>Save changes</Button><Button variant="outline" asChild><Link href="/dashboard/uploads">Back to uploads</Link></Button></div>
        </>}</Form>
    </section></>;
}
