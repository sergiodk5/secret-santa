import { expect, test } from '@playwright/test';
import { createGroup, createUser, logIn, pageAs } from './support/app';

test.describe('As a member', () => {
    test('I write my wishlist with links and notes, reorder it and mark it ready', async ({
        page,
        browser,
        request,
    }) => {
        const organizer = await createUser(request, 'Eleni');
        const stella = await createUser(request, 'Stella');
        const groupId = await createGroup(request, {
            owner: organizer,
            members: [stella],
        });
        await logIn(page, stella);
        await page.goto(`/groups/${groupId}`);
        await page.getByRole('link', { name: /My wishlist/ }).click();

        const addForm = page.getByRole('region', { name: 'Add a wish' });
        await addForm
            .getByLabel('What would you like?')
            .fill('A cosy green wool scarf');
        await addForm.getByLabel('Link').fill('https://example.com/scarf');
        await addForm.getByLabel('Note').fill('Something soft');
        await addForm.getByRole('button', { name: 'Add to my list' }).click();
        await expect(page.getByText('A cosy green wool scarf')).toBeVisible();

        await addForm.getByLabel('What would you like?').fill('Dark chocolate');
        await addForm.getByRole('button', { name: 'Add to my list' }).click();

        const wishes = page
            .getByRole('region', { name: 'Wishes' })
            .getByRole('listitem');
        await expect(wishes).toHaveCount(2);
        await expect(
            page.getByRole('link', { name: 'example.com' }),
        ).toHaveAttribute('href', 'https://example.com/scarf');

        await page
            .getByRole('button', { name: 'Move Dark chocolate up' })
            .click();
        await expect(wishes.first()).toContainText('Dark chocolate');

        await page.getByRole('switch', { name: 'My list is ready' }).click();
        await expect(
            page.getByRole('switch', { name: 'My list is ready' }),
        ).toHaveAttribute('aria-checked', 'true');

        const organizerPage = await pageAs(browser, organizer);
        await organizerPage.goto(`/groups/${groupId}`);
        const stellaCard = organizerPage
            .getByRole('region', { name: 'Members' })
            .getByRole('listitem')
            .filter({ hasText: 'Stella' });
        await expect(stellaCard).toContainText('Wishlist ready');
    });

    test('I cannot mark an empty list as ready', async ({ page, request }) => {
        const organizer = await createUser(request, 'Eleni');
        const groupId = await createGroup(request, { owner: organizer });
        await logIn(page, organizer);
        await page.goto(`/groups/${groupId}/wishlist`);

        await page.getByRole('switch', { name: 'My list is ready' }).click();

        await expect(
            page.getByText(
                'Add at least one wish before marking your list ready.',
            ),
        ).toBeVisible();
        await expect(
            page.getByRole('switch', { name: 'My list is ready' }),
        ).toHaveAttribute('aria-checked', 'false');
    });

    test('I can remove a wish I changed my mind about', async ({
        page,
        request,
    }) => {
        const organizer = await createUser(request, 'Eleni');
        const groupId = await createGroup(request, {
            owner: organizer,
            ready: [organizer],
        });
        await logIn(page, organizer);
        await page.goto(`/groups/${groupId}/wishlist`);

        await page
            .getByRole('button', { name: 'Remove Wish of Eleni' })
            .click();

        await expect(page.getByText('Wish of Eleni')).toHaveCount(0);
        await expect(
            page.getByRole('switch', { name: 'My list is ready' }),
        ).toHaveAttribute('aria-checked', 'false');
    });
});
