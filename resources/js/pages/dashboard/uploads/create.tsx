import { Form, Head, Link } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

export default function CreateUpload() {
    return <><Head title="Upload image" /><section className="max-w-2xl space-y-6 p-4">
        <div><h1 className="text-2xl font-semibold">Upload image</h1><p className="text-sm text-muted-foreground">Add an image to the media library.</p></div>
        <Form action="/dashboard/uploads" method="post" encType="multipart/form-data" className="space-y-6">{({ errors, processing }) => <>
            <div className="grid gap-2"><Label htmlFor="file">Image</Label><Input id="file" name="file" type="file" accept="image/*" required /><InputError message={errors.file} /></div>
            <div className="grid gap-2"><Label htmlFor="name">Name (optional)</Label><Input id="name" name="name" maxLength={255} /><InputError message={errors.name} /></div>
            <div className="grid gap-2"><Label htmlFor="alt_text">Alt text</Label><Input id="alt_text" name="alt_text" maxLength={255} /><InputError message={errors.alt_text} /></div>
            <div className="flex gap-3"><Button type="submit" disabled={processing}>Upload image</Button><Button variant="outline" asChild><Link href="/dashboard/uploads">Cancel</Link></Button></div>
        </>}</Form>
    </section></>;
}
