import { z } from 'zod';

/**
 * Client-side validation schema for Product create/edit form.
 * Mirrors the server-side Form Request rules in Laravel.
 */
export const productSchema = z.object({
    name: z
        .string()
        .min(1, 'Nama produk wajib diisi.')
        .max(255, 'Nama produk maksimal 255 karakter.')
        .regex(/^[^<>]+$/, 'Nama produk tidak boleh mengandung karakter < atau >.'),

    sku: z
        .string()
        .max(64, 'SKU maksimal 64 karakter.')
        .optional()
        .or(z.literal('')),

    barcode: z
        .string()
        .min(4, 'Barcode minimal 4 karakter.')
        .max(64, 'Barcode maksimal 64 karakter.')
        .regex(
            /^[A-Za-z0-9\-_]{4,64}$/,
            'Barcode hanya boleh berisi huruf, angka, tanda hubung (-), dan garis bawah (_).',
        ),

    barcode_type: z.enum(['barcode', 'qr'], {
        errorMap: () => ({ message: 'Tipe kode tidak valid.' }),
    }),

    category_id: z
        .union([z.number().int().positive(), z.literal(''), z.null()])
        .optional(),

    purchase_price: z
        .number({ invalid_type_error: 'Harga beli harus berupa angka.' })
        .min(0, 'Harga beli tidak boleh negatif.')
        .max(999_999_999.99, 'Harga beli terlalu besar.'),

    sell_price: z
        .number({ invalid_type_error: 'Harga jual harus berupa angka.' })
        .min(0, 'Harga jual tidak boleh negatif.')
        .max(999_999_999.99, 'Harga jual terlalu besar.'),

    stock: z
        .number({ invalid_type_error: 'Stok harus berupa angka.' })
        .int('Stok harus bilangan bulat.')
        .min(0, 'Stok tidak boleh negatif.'),

    unit: z
        .string()
        .min(1, 'Satuan wajib diisi.')
        .max(20, 'Satuan maksimal 20 karakter.'),

    low_stock_threshold: z
        .number({ invalid_type_error: 'Ambang stok harus berupa angka.' })
        .int('Ambang stok harus bilangan bulat.')
        .min(0, 'Ambang stok tidak boleh negatif.'),

    is_active: z.boolean().default(true),
}).refine(
    (data) => data.sell_price >= data.purchase_price,
    {
        message: 'Harga jual sebaiknya tidak lebih kecil dari harga beli.',
        path: ['sell_price'],
    },
);

export type ProductFormData = z.infer<typeof productSchema>;
