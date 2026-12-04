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
    can_remove: boolean;
};

export type GroupInvitation = {
    id: number;
    email: string;
    sent_at: string | null;
    expired: boolean;
};

export type ReceivedInvitation = {
    id: number;
    inviter_name: string;
    group: GroupSummary;
};

export type WishlistItem = {
    id: number;
    title: string;
    url: string | null;
    note: string | null;
};

export type GroupExclusion = {
    id: number;
    first_name: string;
    second_name: string;
};

export type RevealedMatch = {
    giver: string;
    receiver: string;
};

export type ThreadMessage = {
    id: number;
    body: string;
    from_me: boolean;
    sent_at: string | null;
};
