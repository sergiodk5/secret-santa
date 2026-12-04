import { expect, test } from '@playwright/test';

test.describe('As a visitor', () => {
    test('I can read what Secret Santa is and start signing up', async ({
        page,
    }) => {
        await page.goto('/');

        await expect(
            page.getByRole('heading', {
                level: 1,
                name: 'Draw names. Keep the secret. Share the joy.',
            }),
        ).toBeVisible();
        await expect(
            page.getByRole('heading', { name: 'How it works' }),
        ).toBeVisible();

        await page.getByRole('link', { name: 'Start a group' }).click();

        await expect(page).toHaveURL(/\/register$/);
        await expect(
            page.getByRole('heading', { name: 'Create an account' }),
        ).toBeVisible();
    });

    test('I can read the site in Greek', async ({ page }) => {
        await page.goto('/');

        await page.getByRole('button', { name: 'ΕΛ' }).click();

        await expect(
            page.getByRole('heading', {
                level: 1,
                name: 'Κάντε κλήρωση. Κρατήστε το μυστικό. Μοιραστείτε τη χαρά.',
            }),
        ).toBeVisible();
        await expect(page.locator('html')).toHaveAttribute('lang', 'el');

        await page.reload();

        await expect(
            page.getByRole('link', { name: 'Φτιάξε ομάδα' }),
        ).toBeVisible();
    });

    test('the site turns to winter night in the evening and back to day in the morning', async ({
        page,
    }) => {
        await page.clock.setFixedTime(new Date('2026-12-20T18:30:00'));
        await page.goto('/');
        await expect(page.locator('html')).toHaveClass(/\bdark\b/);

        await page.clock.setFixedTime(new Date('2026-12-21T10:00:00'));
        await page.reload();
        await expect(page.locator('html')).not.toHaveClass(/\bdark\b/);
    });

    test('I can pick the winter night look myself', async ({ page }) => {
        await page.clock.setFixedTime(new Date('2026-12-21T10:00:00'));
        await page.goto('/');

        await page.getByRole('button', { name: 'Appearance' }).click();
        await page.getByRole('menuitem', { name: 'Winter night' }).click();

        await expect(page.locator('html')).toHaveClass(/\bdark\b/);
        await page.reload();
        await expect(page.locator('html')).toHaveClass(/\bdark\b/);
    });
});
