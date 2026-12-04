import {
    expect,
    type APIRequestContext,
    type Browser,
    type Page,
} from '@playwright/test';

export type TestUser = { name: string; email: string };

let sequence = 0;

export function uniqueEmail(name: string): string {
    sequence += 1;

    return `${name.toLowerCase()}.${Date.now()}.${sequence}@example.com`;
}

export async function createUser(
    request: APIRequestContext,
    name: string,
    options: { unverified?: boolean; locale?: string } = {},
): Promise<TestUser> {
    const email = uniqueEmail(name);
    const response = await request.post('/__e2e/users', {
        form: {
            name,
            email,
            ...(options.locale ? { locale: options.locale } : {}),
            ...(options.unverified ? { unverified: '1' } : {}),
        },
    });
    expect(response.ok()).toBeTruthy();

    return { name, email };
}

export async function createUsers(
    request: APIRequestContext,
    names: string[],
): Promise<TestUser[]> {
    const users: TestUser[] = [];

    for (const name of names) {
        users.push(await createUser(request, name));
    }

    return users;
}

export async function createGroup(
    request: APIRequestContext,
    group: {
        owner: TestUser;
        members?: TestUser[];
        ready?: TestUser[];
        name?: string;
        drawn?: boolean;
    },
): Promise<number> {
    const response = await request.post('/__e2e/groups', {
        data: {
            owner: group.owner.email,
            members: (group.members ?? []).map((user) => user.email),
            ready: (group.ready ?? []).map((user) => user.email),
            name: group.name ?? 'Test family',
            drawn: group.drawn ?? false,
        },
    });
    expect(response.ok()).toBeTruthy();

    return ((await response.json()) as { id: number }).id;
}

export async function logIn(page: Page, user: TestUser): Promise<void> {
    const response = await page.request.post('/__e2e/login', {
        form: { email: user.email },
    });
    expect(response.ok()).toBeTruthy();
}

export async function pageAs(browser: Browser, user: TestUser): Promise<Page> {
    const context = await browser.newContext();
    const page = await context.newPage();
    await logIn(page, user);

    return page;
}

type CapturedMail = { to: string[]; subject: string; html: string };

export async function lastMailTo(
    request: APIRequestContext,
    email: string,
): Promise<CapturedMail> {
    let mails: CapturedMail[] = [];

    await expect
        .poll(async () => {
            const response = await request.get('/__e2e/mails', {
                params: { to: email },
            });
            mails = (await response.json()) as CapturedMail[];

            return mails.length;
        })
        .toBeGreaterThan(0);

    return mails[mails.length - 1];
}

export function linkIn(html: string, path: string): string {
    const links = [...html.matchAll(/href="([^"]+)"/g)].map((match) =>
        match[1].replaceAll('&amp;', '&'),
    );
    const link = links.find((href) => href.includes(path));

    if (!link) {
        throw new Error(`No link containing "${path}" in email`);
    }

    return link;
}
