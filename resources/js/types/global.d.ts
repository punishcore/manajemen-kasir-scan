import type { User } from './user';

export interface SharedProps {
    auth: {
        user: User | null;
    };
    flash: {
        success?: string;
        error?: string;
    };
}

declare module '@inertiajs/vue3' {
    interface PageProps extends SharedProps {
        [key: string]: unknown;
    }
}
