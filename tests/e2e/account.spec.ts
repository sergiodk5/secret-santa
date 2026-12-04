import { expect, test } from '@playwright/test';
import { createUser, lastMailTo, linkIn, uniqueEmail } from './support/app';

test.describe('As a new user', () => {
    test('I sign up, confirm my email and land on My groups', async ({
        page,
    }) => {
        const email = uniqueEmail('Nikos');

        await page.goto('/register');
        await page.getByLabel('Name').fill('Nikos');
        await page.getByLabel('Email address').fill(email);
        await page.getByLabel('Password', { exact: true }).fill('password');
        await page.getByLabel('Confirm password').fill('password');
        await page.getByRole('button', { name: 'Create account' }).click();

        await expect(
            page.getByRole('heading', { name: 'Verify your email' }),
        ).toBeVisible();

        const mail = await lastMailTo(page.request, email);
        await page.goto(linkIn(mail.html, '/email/verify/'));

        await expect(page).toHaveURL(/\/groups/);
        await expect(
            page.getByRole('heading', { level: 1, name: 'My groups' }),
        ).toBeVisible();
    });
});

test.describe('As a returning user', () => {
    test('I log in with my email and password and can log out', async ({
        page,
        request,
    }) => {
        const user = await createUser(request, 'Maria');

        await page.goto('/login');
        await page.getByLabel('Email address').fill(user.email);
        await page.getByLabel('Password', { exact: true }).fill('password');
        await page.getByRole('button', { name: 'Log in' }).click();

        await expect(
            page.getByRole('heading', { level: 1, name: 'My groups' }),
        ).toBeVisible();

        await page.getByRole('button', { name: 'Account menu' }).click();
        await page.getByRole('menuitem', { name: 'Log out' }).click();

        await expect(page).toHaveURL(/\/$/);
        await expect(page.getByRole('link', { name: 'Log in' })).toBeVisible();
    });
});
