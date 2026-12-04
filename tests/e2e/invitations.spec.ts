import { expect, test } from '@playwright/test';
import {
    createGroup,
    createUser,
    lastMailTo,
    linkIn,
    logIn,
    pageAs,
    uniqueEmail,
} from './support/app';

test.describe('As an organizer', () => {
    test('I invite someone new, they sign up from the email and join without verifying again', async ({
        page,
        browser,
        request,
    }) => {
        const organizer = await createUser(request, 'Eleni');
        const groupId = await createGroup(request, {
            owner: organizer,
            name: 'Papadopoulos family',
        });
        const newcomerEmail = uniqueEmail('Fay');
        await logIn(page, organizer);
        await page.goto(`/groups/${groupId}`);

        await page.getByLabel('Email addresses').fill(newcomerEmail);
        await page.getByRole('button', { name: 'Send invitations' }).click();

        await expect(page.getByText('1 invitation sent.')).toBeVisible();
        await expect(
            page.getByRole('region', { name: 'Invite people' }),
        ).toContainText(newcomerEmail);

        const mail = await lastMailTo(request, newcomerEmail);
        expect(mail.subject).toBe('Eleni invited you to their Secret Santa');

        const newcomer = await (await browser.newContext()).newPage();
        await newcomer.goto(linkIn(mail.html, '/invitations/'));
        await expect(newcomer.getByText('Papadopoulos family')).toBeVisible();
        await newcomer.getByRole('link', { name: 'Sign up and join' }).click();

        await expect(newcomer.getByLabel('Email address')).toHaveValue(
            newcomerEmail,
        );
        await newcomer.getByLabel('Name').fill('Fay');
        await newcomer.getByLabel('Password', { exact: true }).fill('password');
        await newcomer.getByLabel('Confirm password').fill('password');
        await newcomer.getByRole('button', { name: 'Create account' }).click();

        await newcomer.getByRole('button', { name: 'Join the group' }).click();

        await expect(
            newcomer.getByRole('heading', {
                level: 1,
                name: 'Papadopoulos family',
            }),
        ).toBeVisible();
        await expect(
            newcomer.getByRole('region', { name: 'Members' }),
        ).toContainText('Fay');
    });

    test('I can cancel an invitation so its link stops working', async ({
        page,
        request,
    }) => {
        const organizer = await createUser(request, 'Eleni');
        const groupId = await createGroup(request, { owner: organizer });
        const inviteeEmail = uniqueEmail('Markos');
        await logIn(page, organizer);
        await page.goto(`/groups/${groupId}`);
        await page.getByLabel('Email addresses').fill(inviteeEmail);
        await page.getByRole('button', { name: 'Send invitations' }).click();
        const mail = await lastMailTo(request, inviteeEmail);

        await page
            .getByRole('button', {
                name: `Cancel invitation for ${inviteeEmail}`,
            })
            .click();

        await expect(page.getByText('Invitation cancelled.')).toBeVisible();
        await page.goto(linkIn(mail.html, '/invitations/'));
        await expect(
            page.getByText("This invitation link isn't valid."),
        ).toBeVisible();
    });
});

test.describe('As an invited person', () => {
    test('I see the invitation on My groups and can join from there', async ({
        browser,
        request,
    }) => {
        const organizer = await createUser(request, 'Eleni');
        const stella = await createUser(request, 'Stella');
        const groupId = await createGroup(request, {
            owner: organizer,
            name: 'Book club',
        });
        const organizerPage = await pageAs(browser, organizer);
        await organizerPage.goto(`/groups/${groupId}`);
        await organizerPage.getByLabel('Email addresses').fill(stella.email);
        await organizerPage
            .getByRole('button', { name: 'Send invitations' })
            .click();
        await expect(
            organizerPage.getByText('1 invitation sent.'),
        ).toBeVisible();

        const stellaPage = await pageAs(browser, stella);
        await stellaPage.goto('/groups');
        const invitations = stellaPage.getByRole('region', {
            name: 'Invitations',
        });
        await expect(invitations).toContainText(
            'Eleni invited you to “Book club”',
        );
        await invitations.getByRole('button', { name: 'Join group' }).click();

        await expect(
            stellaPage.getByRole('heading', { level: 1, name: 'Book club' }),
        ).toBeVisible();
        await expect(
            stellaPage.getByText('Welcome to “Book club”!'),
        ).toBeVisible();
    });

    test('a link sent to someone else does not let me join', async ({
        browser,
        request,
    }) => {
        const organizer = await createUser(request, 'Eleni');
        const partner = await createUser(request, 'Partner');
        const groupId = await createGroup(request, { owner: organizer });
        const invitedEmail = uniqueEmail('Kostas');
        const organizerPage = await pageAs(browser, organizer);
        await organizerPage.goto(`/groups/${groupId}`);
        await organizerPage.getByLabel('Email addresses').fill(invitedEmail);
        await organizerPage
            .getByRole('button', { name: 'Send invitations' })
            .click();
        const mail = await lastMailTo(request, invitedEmail);

        const partnerPage = await pageAs(browser, partner);
        await partnerPage.goto(linkIn(mail.html, '/invitations/'));

        await expect(
            partnerPage.getByText(
                `This invitation was sent to ${invitedEmail}, but you're logged in as ${partner.email}.`,
            ),
        ).toBeVisible();
        await expect(
            partnerPage.getByRole('button', { name: 'Join the group' }),
        ).toHaveCount(0);
    });
});
