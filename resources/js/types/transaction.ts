import { User } from './user';
import { Product } from './product';

export interface TransactionItem {
    id: number;
    transaction_id: number;
    product_id: number;
    product?: Product;
    product_name: string;
    price: number;
    qty: number;
    discount: number;
    line_total: number;
}

export interface Transaction {
    id: number;
    transaction_code: string;
    user_id: number;
    user?: User;
    subtotal: number;
    discount_total: number;
    grand_total: number;
    payment_method: 'cash' | 'non_cash';
    paid_amount: number;
    change_amount: number;
    status: 'completed' | 'voided';
    voided_reason: string | null;
    items?: TransactionItem[];
    created_at: string;
    updated_at: string;
}

export interface CheckoutItem {
    product_id: number;
    qty: number;
    discount: number;
}

export interface CheckoutPayload {
    items: CheckoutItem[];
    payment_method: 'cash' | 'non_cash';
    paid_amount: number;
}
