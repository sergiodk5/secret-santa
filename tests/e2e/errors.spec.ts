import { expect, test } from '@playwright/test';
import { createGroup, createUser, logIn } from './support/app';

test.describe('When I get lost', () => {
    test('a missing page makes me smile and helps me back', async ({
        page,
    }) => {
        const response = await page.goto('/the-north-pole');

        expect(response?.status()).toBe(404);
        await expect(
            page.getByRole('heading', {
                level: 1,
                name: 'We unwrapped this page and found… nothing.',
            }),
        ).toBeVisible();

        await page
            .getByRole('button', { name: 'Shoo the moth away' })
            .press('Enter');
        await expect(
            page.getByText('Bye, moth. Still no socks though.'),
        ).toBeVisible();

        await page.getByRole('link', { name: 'Back home' }).click();
        await expect(page).toHaveURL(/\/$/);
    });

    test('someone else’s group looks just like a missing page', async ({
        page,
        request,
    }) => {
        const organizer = await createUser(request, 'Eleni');
        const outsider = await createUser(request, 'Stranger');
        const groupId = await createGroup(request, { owner: organizer });
        await logIn(page, outsider);

        await page.goto(`/groups/${groupId}`);

        await expect(
            page.getByRole('heading', {
                level: 1,
                name: 'We unwrapped this page and found… nothing.',
            }),
        ).toBeVisible();
        await expect(
            page.getByRole('link', { name: 'Back to my groups' }),
        ).toBeVisible();
    });
});
