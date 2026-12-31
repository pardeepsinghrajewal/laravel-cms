import { Head } from '@inertiajs/react';
import { ProductForm, type ProductData } from '@/components/dashboard/product-form';
type Option = { id: number; name: string }; type Upload = { id: number; name: string; file_name: string; url: string };
export default function EditProduct({ product, categories, tags, uploads, productTypes, stockStatuses, statuses }: { product: ProductData; categories: Option[]; tags: Option[]; uploads: Upload[]; productTypes: string[]; stockStatuses: string[]; statuses: string[] }) {
    return <><Head title={`Edit ${product.title}`} /><section className="max-w-3xl space-y-6 p-4"><div><h1 className="text-2xl font-semibold">Edit product</h1><p className="text-sm text-muted-foreground">Update {product.title}.</p></div><ProductForm product={product} categories={categories} tags={tags} uploads={uploads} productTypes={productTypes} stockStatuses={stockStatuses} statuses={statuses} /></section></>;
}
