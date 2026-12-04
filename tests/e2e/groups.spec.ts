import { expect, test } from '@playwright/test';
import { createGroup, createUser, logIn } from './support/app';

test.describe('As an organizer', () => {
    test('I create a group with a name, budget and gift day and I am its first member', async ({
        page,
        request,
    }) => {
        const organizer = await createUser(request, 'Eleni');
        await logIn(page, organizer);
        await page.goto('/groups');

        await page.getByRole('button', { name: 'New group' }).click();
        const dialog = page.getByRole('dialog');
        await dialog.getByLabel('Group name').fill('Papadopoulos family');
        await dialog.getByLabel('Budget per gift').fill('30');
        await dialog.getByLabel('Gift day').fill('2026-12-24');
        await dialog.getByRole('button', { name: 'Create group' }).click();

        await expect(
            page.getByRole('heading', {
                level: 1,
                name: 'Papadopoulos family',
            }),
        ).toBeVisible();
        await expect(page.getByText('€30 budget')).toBeVisible();
        await expect(page.getByText('gifts on December 24')).toBeVisible();
        const members = page.getByRole('region', { name: 'Members' });
        await expect(members.getByText('Eleni')).toBeVisible();
        await expect(members.getByText('Organizer')).toBeVisible();

        await page.getByRole('link', { name: 'My groups' }).first().click();
        await expect(
            page.getByRole('region', { name: 'Groups I organize' }),
        ).toContainText('Papadopoulos family');
    });

    test('I can rename my group and change its budget', async ({
        page,
        request,
    }) => {
        const organizer = await createUser(request, 'Eleni');
        const groupId = await createGroup(request, {
            owner: organizer,
            name: 'Family',
        });
        await logIn(page, organizer);
        await page.goto(`/groups/${groupId}`);

        await page.getByRole('button', { name: 'Edit' }).click();
        const dialog = page.getByRole('dialog');
        await dialog.getByLabel('Group name').fill('Big family');
        await dialog.getByLabel('Budget per gift').fill('45');
        await dialog.getByRole('button', { name: 'Save' }).click();

        await expect(
            page.getByRole('heading', { level: 1, name: 'Big family' }),
        ).toBeVisible();
        await expect(page.getByText('€45 budget')).toBeVisible();
    });

    test('I can delete my group after confirming', async ({
        page,
        request,
    }) => {
        const organizer = await createUser(request, 'Eleni');
        const groupId = await createGroup(request, {
            owner: organizer,
            name: 'Old office party',
        });
        await logIn(page, organizer);
        await page.goto(`/groups/${groupId}`);

        await page.getByRole('button', { name: 'Delete' }).click();
        await page
            .getByRole('dialog')
            .getByRole('button', { name: 'Delete group' })
            .click();

        await expect(page).toHaveURL(/\/groups$/);
        await expect(page.getByText('Group deleted.')).toBeVisible();
        await expect(page.getByText('Old office party')).toHaveCount(0);
    });
});

test.describe('As someone outside a group', () => {
    test('I cannot open it, not even by guessing its address', async ({
        page,
        request,
    }) => {
        const organizer = await createUser(request, 'Eleni');
        const outsider = await createUser(request, 'Stranger');
        const groupId = await createGroup(request, { owner: organizer });
        await logIn(page, outsider);

        const response = await page.goto(`/groups/${groupId}`);

        expect(response?.status()).toBe(404);
    });
});
