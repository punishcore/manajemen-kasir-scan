import { z } from 'zod';

/**
 * Schema for a single cart/checkout item.
 */
export const checkoutItemSchema = z.object({
    product_id: z
        .number({ invalid_type_error: 'product_id harus berupa angka.' })
        .int()
        .positive('product_id tidak valid.'),

    qty: z
        .number({ invalid_type_error: 'Jumlah harus berupa angka.' })
        .int('Jumlah harus bilangan bulat.')
        .min(1, 'Jumlah minimal 1.'),

    discount: z
        .number({ invalid_type_error: 'Diskon harus berupa angka.' })
        .min(0, 'Diskon tidak boleh negatif.')
        .default(0),
});

export type CheckoutItemData = z.infer<typeof checkoutItemSchema>;

/**
 * Full checkout payload schema.
 * Note: price/total are intentionally NOT validated client-side —
 * the server always recalculates them. Client only sends product_id + qty.
 */
export const checkoutSchema = z
    .object({
        items: z
            .array(checkoutItemSchema)
            .min(1, 'Keranjang belanja kosong.'),

        payment_method: z.enum(['cash', 'non_cash'], {
            errorMap: () => ({ message: 'Metode pembayaran tidak valid.' }),
        }),

        paid_amount: z
            .number({ invalid_type_error: 'Nominal pembayaran harus berupa angka.' })
            .min(0, 'Nominal pembayaran tidak boleh negatif.')
            .default(0),
    })
    .refine(
        (data) => {
            // Only validate paid_amount if method is cash; server does the real check
            if (data.payment_method === 'non_cash') return true;
            return data.paid_amount > 0;
        },
        {
            message: 'Masukkan nominal pembayaran untuk transaksi tunai.',
            path: ['paid_amount'],
        },
    );

export type CheckoutData = z.infer<typeof checkoutSchema>;

/**
 * Schema for date range filter (used on Transactions / Reports pages).
 */
export const dateRangeSchema = z
    .object({
        date_from: z.string().date('Format tanggal tidak valid.').optional(),
        date_to: z.string().date('Format tanggal tidak valid.').optional(),
    })
    .refine(
        (data) => {
            if (!data.date_from || !data.date_to) return true;
            return new Date(data.date_from) <= new Date(data.date_to);
        },
        {
            message: 'Tanggal mulai tidak boleh setelah tanggal akhir.',
            path: ['date_from'],
        },
    );

export type DateRangeData = z.infer<typeof dateRangeSchema>;
