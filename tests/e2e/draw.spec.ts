import { expect, test, type Browser, type Page } from '@playwright/test';
import {
    createGroup,
    createUsers,
    lastMailTo,
    pageAs,
    type TestUser,
} from './support/app';

async function unwrapMatch(page: Page, groupId: number): Promise<string> {
    await page.goto(`/groups/${groupId}/match`);
    await page.getByRole('button', { name: 'Unwrap your match' }).click();

    const name = page.getByRole('heading', { level: 1 });
    await expect(page.getByText('You are Secret Santa for')).toBeVisible();

    return (await name.innerText()).trim();
}

async function matchesOf(
    browser: Browser,
    people: TestUser[],
    groupId: number,
): Promise<Map<string, string>> {
    const matches = new Map<string, string>();

    for (const person of people) {
        matches.set(
            person.name,
            await unwrapMatch(await pageAs(browser, person), groupId),
        );
    }

    return matches;
}

test.describe('As an organizer', () => {
    test('I keep a couple apart, draw names with a warning about unfinished lists, and the group locks', async ({
        browser,
        request,
    }) => {
        const [eleni, stella, kostas, agni] = await createUsers(request, [
            'Eleni',
            'Stella',
            'Kostas',
            'Agni',
        ]);
        const groupId = await createGroup(request, {
            owner: eleni,
            members: [stella, kostas, agni],
            ready: [eleni, stella, kostas],
            name: 'Papadopoulos family',
        });
        const organizer = await pageAs(browser, eleni);
        await organizer.goto(`/groups/${groupId}`);

        const exclusions = organizer.getByRole('region', {
            name: 'Exclusions',
        });
        await exclusions
            .getByRole('combobox', { name: 'First person' })
            .click();
        await organizer.getByRole('option', { name: 'Kostas' }).click();
        await exclusions
            .getByRole('combobox', { name: 'Second person' })
            .click();
        await organizer.getByRole('option', { name: 'Agni' }).click();
        await exclusions.getByRole('button', { name: 'Keep apart' }).click();
        await expect(exclusions.getByRole('listitem')).toContainText([
            /Kostas.*Agni/,
        ]);

        await organizer.getByRole('button', { name: 'Start the draw' }).click();
        const dialog = organizer.getByRole('dialog');
        await expect(dialog.getByRole('alert')).toContainText(
            'Not ready yet: Agni.',
        );
        await dialog.getByRole('button', { name: 'Draw names' }).click();

        await expect(
            organizer.getByRole('heading', { name: 'Names are drawn!' }),
        ).toBeVisible();
        await expect(
            organizer.getByRole('region', { name: 'Invite people' }),
        ).toHaveCount(0);

        const mail = await lastMailTo(request, agni.email);
        expect(mail.subject).toBe('Names are drawn in “Papadopoulos family”');
        expect(mail.html).not.toMatch(/Eleni|Stella|Kostas/);

        const matches = await matchesOf(
            browser,
            [eleni, stella, kostas, agni],
            groupId,
        );
        expect([...matches.values()].sort()).toEqual([
            'Agni',
            'Eleni',
            'Kostas',
            'Stella',
        ]);
        for (const [giver, receiver] of matches) {
            expect(receiver).not.toBe(giver);
        }
        expect(matches.get('Kostas')).not.toBe('Agni');
        expect(matches.get('Agni')).not.toBe('Kostas');

        const agniPage = await pageAs(browser, agni);
        await agniPage.goto(`/groups/${groupId}/wishlist`);
        await expect(
            agniPage.getByText(
                'Names have been drawn, so your list is sealed.',
                { exact: false },
            ),
        ).toBeVisible();
        await expect(
            agniPage.getByRole('region', { name: 'Add a wish' }),
        ).toHaveCount(0);
    });

    test('I can redo the draw and finally reveal who gave to whom', async ({
        browser,
        request,
    }) => {
        const people = await createUsers(request, [
            'Eleni',
            'Stella',
            'Kostas',
        ]);
        const [eleni, stella] = people;
        const groupId = await createGroup(request, {
            owner: eleni,
            members: people.slice(1),
            ready: people,
            drawn: true,
        });
        const organizer = await pageAs(browser, eleni);
        await organizer.goto(`/groups/${groupId}`);

        await organizer.getByRole('button', { name: 'Redo the draw' }).click();
        await organizer
            .getByRole('dialog')
            .getByRole('button', { name: 'Draw again' })
            .click();
        await expect(
            organizer.getByText('Names are drawn! Everyone got an email.'),
        ).toBeVisible();

        await organizer
            .getByRole('button', { name: 'Reveal all matches' })
            .click();
        await organizer
            .getByRole('dialog')
            .getByRole('button', { name: 'Reveal all matches' })
            .click();

        const stellaPage = await pageAs(browser, stella);
        await stellaPage.goto(`/groups/${groupId}`);
        const revealed = stellaPage.getByRole('region', {
            name: 'Who gave to whom',
        });
        await expect(revealed.getByRole('listitem')).toHaveCount(3);
        await expect(revealed).toContainText('Stella');
    });
});

test.describe('As a Santa and as a giftee', () => {
    test('a Santa asks an anonymous question and the giftee answers without learning who asked', async ({
        browser,
        request,
    }) => {
        const people = await createUsers(request, [
            'Eleni',
            'Stella',
            'Kostas',
        ]);
        const groupId = await createGroup(request, {
            owner: people[0],
            members: people.slice(1),
            ready: people,
            drawn: true,
        });

        const santa = people[1];
        const santaPage = await pageAs(browser, santa);
        const gifteeName = await unwrapMatch(santaPage, groupId);
        const giftee = people.find((person) => person.name === gifteeName)!;

        await expect(
            santaPage.getByText(`Wish of ${gifteeName}`),
        ).toBeVisible();
        await santaPage
            .getByLabel('Your question')
            .fill('What is your shoe size?');
        await santaPage.getByRole('button', { name: 'Send' }).click();
        await expect(
            santaPage.getByText('What is your shoe size?'),
        ).toBeVisible();

        const questionMail = await lastMailTo(request, giftee.email);
        expect(questionMail.subject).toBe('Your Secret Santa has a question');
        expect(questionMail.html).not.toContain(santa.name);

        const gifteePage = await pageAs(browser, giftee);
        await gifteePage.goto(`/groups/${groupId}/wishlist`);
        const santaAsks = gifteePage.getByRole('region', {
            name: 'Your Santa asks',
        });
        await expect(santaAsks).toContainText('What is your shoe size?');
        await expect(santaAsks).not.toContainText(santa.name);
        await santaAsks.getByLabel('Your answer').fill('42, thanks!');
        await santaAsks.getByRole('button', { name: 'Send' }).click();

        await santaPage.reload();
        await expect(santaPage.getByText('42, thanks!')).toBeVisible();
    });
});
