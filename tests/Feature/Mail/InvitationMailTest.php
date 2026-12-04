<?php

use App\Mail\InvitationMail;
use App\Models\Group;
use App\Models\Invitation;

test('the invitation email links to the invitation and uses the group language', function () {
    $group = Group::factory()->create(['name' => 'Οικογένεια', 'budget_amount' => 3000, 'locale' => 'el']);
    $invitation = Invitation::factory()->for($group)->create();

    $mail = (new InvitationMail($invitation, 'the-token'))->locale('el');

    $mail->assertHasSubject("Ο/Η {$group->owner->name} σε προσκάλεσε στο Secret Santa");
    $mail->assertSeeInHtml(route('invitations.show', 'the-token'), false);
    $mail->assertSeeInText('Οικογένεια');
    $mail->assertSeeInText('Μπες στην ομάδα');
});
