import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import type { CartItem, Product } from '@/types';

export const useCartStore = defineStore('cart', () => {
    const items = ref<CartItem[]>([]);

    function addItem(product: Product, qty: number = 1): void {
        const existing = items.value.find((i) => i.product_id === product.id);
        if (existing) {
            const newQty = existing.qty + qty;
            existing.qty = Math.min(newQty, product.stock);
        } else {
            items.value.push({
                product_id: product.id,
                product,
                qty: Math.min(qty, product.stock),
                discount: 0,
            });
        }
    }

    function removeItem(productId: number): void {
        items.value = items.value.filter((i) => i.product_id !== productId);
    }

    function updateQty(productId: number, qty: number): void {
        const item = items.value.find((i) => i.product_id === productId);
        if (item) {
            item.qty = Math.max(1, Math.min(qty, item.product.stock));
        }
    }

    function updateDiscount(productId: number, discount: number): void {
        const item = items.value.find((i) => i.product_id === productId);
        if (item) {
            const lineSubtotal = item.product.sell_price * item.qty;
            item.discount = Math.max(0, Math.min(discount, lineSubtotal));
        }
    }

    function clearCart(): void {
        items.value = [];
    }

    const subtotal = computed(() =>
        items.value.reduce((acc, i) => acc + i.product.sell_price * i.qty, 0),
    );

    const discountTotal = computed(() =>
        items.value.reduce((acc, i) => acc + i.discount, 0),
    );

    const grandTotal = computed(() => subtotal.value - discountTotal.value);

    return {
        items,
        addItem,
        removeItem,
        updateQty,
        updateDiscount,
        clearCart,
        subtotal,
        discountTotal,
        grandTotal,
    };
});
