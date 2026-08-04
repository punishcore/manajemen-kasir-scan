export interface User {
    id: number;
    name: string;
    username: string;
    email: string | null;
    role: 'admin' | 'kasir';
    is_active: boolean;
    last_login_at: string | null;
    created_at: string;
    updated_at: string;
}
