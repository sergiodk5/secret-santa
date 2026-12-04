import { expect, test } from '@playwright/test';
import { createGroup, createUser, logIn } from './support/app';

test.describe('As an organizer', () => {
    test('I can remove someone from my group before the draw', async ({
        page,
        request,
    }) => {
        const organizer = await createUser(request, 'Eleni');
        const vicky = await createUser(request, 'Vicky');
        const groupId = await createGroup(request, {
            owner: organizer,
            members: [vicky],
        });
        await logIn(page, organizer);
        await page.goto(`/groups/${groupId}`);

        await page.getByRole('button', { name: 'Remove Vicky' }).click();
        await page
            .getByRole('dialog')
            .getByRole('button', { name: 'Remove' })
            .click();

        await expect(
            page.getByText('Vicky was removed from the group.'),
        ).toBeVisible();
        await expect(
            page.getByRole('region', { name: 'Members' }),
        ).not.toContainText('Vicky');
    });
});

test.describe('As a member', () => {
    test('I can leave a group before the draw', async ({ page, request }) => {
        const organizer = await createUser(request, 'Eleni');
        const giorgos = await createUser(request, 'Giorgos');
        const groupId = await createGroup(request, {
            owner: organizer,
            members: [giorgos],
            name: 'Neighbours',
        });
        await logIn(page, giorgos);
        await page.goto(`/groups/${groupId}`);

        await page.getByRole('button', { name: 'Leave group' }).click();
        await page
            .getByRole('dialog')
            .getByRole('button', { name: 'Leave group' })
            .click();

        await expect(page).toHaveURL(/\/groups$/);
        await expect(page.getByText('You left “Neighbours”.')).toBeVisible();
        await expect(
            page.getByRole('region', { name: "Groups I'm in" }),
        ).not.toContainText('Neighbours');
    });
});
