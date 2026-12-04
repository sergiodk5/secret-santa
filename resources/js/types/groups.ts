export type GroupStatus = 'open' | 'drawn' | 'revealed';

export type GroupSummary = {
    id: number;
    name: string;
    budget_amount: number;
    budget_currency: string;
    gift_date: string | null;
    locale: string;
    status: GroupStatus;
    owner_name: string;
    members_count: number;
    ready_count: number;
};

export type GroupMember = {
    id: number;
    name: string;
    is_owner: boolean;
    is_you: boolean;
    wishlist_ready: boolean;
};
