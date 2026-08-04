export interface Category {
    id: number;
    name: string;
    description: string | null;
    created_at: string;
    updated_at: string;
}

export interface Product {
    id: number;
    category_id: number | null;
    category?: Category;
    name: string;
    sku: string | null;
    barcode: string;
    barcode_type: 'barcode' | 'qr';
    purchase_price: number;
    sell_price: number;
    stock: number;
    unit: string;
    low_stock_threshold: number;
    image_path: string | null;
    is_active: boolean;
    created_at: string;
    updated_at: string;
}

export interface CartItem {
    product_id: number;
    product: Product;
    qty: number;
    discount: number;
}
