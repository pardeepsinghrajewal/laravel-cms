import { Head } from '@inertiajs/react';
import { ProductForm } from '@/components/dashboard/product-form';
type Option = { id: number; name: string }; type Upload = { id: number; name: string; file_name: string; url: string };
export default function CreateProduct({ categories, tags, uploads, productTypes, stockStatuses, statuses }: { categories: Option[]; tags: Option[]; uploads: Upload[]; productTypes: string[]; stockStatuses: string[]; statuses: string[] }) {
    return <><Head title="Create product" /><section className="max-w-3xl space-y-6 p-4"><div><h1 className="text-2xl font-semibold">Create product</h1><p className="text-sm text-muted-foreground">Add a product to the catalog.</p></div><ProductForm categories={categories} tags={tags} uploads={uploads} productTypes={productTypes} stockStatuses={stockStatuses} statuses={statuses} /></section></>;
}
