import { ref, watch, type Ref } from 'vue';

/**
 * Vue composable: debounce a reactive value.
 */
export function useDebounce<T>(value: Ref<T>, delay: number): Ref<T> {
    const debouncedValue = ref<T>(value.value) as Ref<T>;
    let timer: ReturnType<typeof setTimeout>;

    watch(value, (newVal) => {
        clearTimeout(timer);
        timer = setTimeout(() => {
            debouncedValue.value = newVal;
        }, delay);
    });

    return debouncedValue;
}
