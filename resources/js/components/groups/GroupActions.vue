<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { ref } from 'vue';
import { LogOut, Pencil, Trash2 } from '@lucide/vue';
import GroupController from '@/actions/App/Http/Controllers/GroupController';
import GroupMemberController from '@/actions/App/Http/Controllers/GroupMemberController';
import ConfirmAction from '@/components/groups/ConfirmAction.vue';
import GroupFormFields from '@/components/groups/GroupFormFields.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import type { GroupSummary } from '@/types';

const editOpen = ref(false);

defineProps<{
    group: GroupSummary;
    can: { update: boolean; delete: boolean; leave: boolean };
    currencies: string[];
    locales: string[];
}>();
</script>

<template>
    <div class="flex flex-wrap gap-2">
        <ConfirmAction
            v-if="can.leave"
            :action="GroupMemberController.leave.form(group.id)"
            :title="$t('Leave “:name”?', { name: group.name })"
            :description="
                $t(
                    'Your wishlist in this group will be deleted. You can only come back with a new invitation.',
                )
            "
            :confirm-label="$t('Leave group')"
        >
            <Button variant="secondary">
                <LogOut />
                {{ $t('Leave group') }}
            </Button>
        </ConfirmAction>

        <Dialog v-if="can.update" v-model:open="editOpen">
            <DialogTrigger as-child>
                <Button variant="secondary">
                    <Pencil />
                    {{ $t('Edit') }}
                </Button>
            </DialogTrigger>
            <DialogContent>
                <Form
                    v-bind="GroupController.update.form(group.id)"
                    @success="editOpen = false"
                    class="space-y-6"
                    v-slot="{ errors, processing }"
                >
                    <DialogHeader>
                        <DialogTitle>{{ $t('Edit group') }}</DialogTitle>
                        <DialogDescription>
                            {{ $t('Changes are visible to every member.') }}
                        </DialogDescription>
                    </DialogHeader>

                    <GroupFormFields
                        :errors="errors"
                        :currencies="currencies"
                        :locales="locales"
                        :group="group"
                    />

                    <DialogFooter class="gap-2">
                        <DialogClose as-child>
                            <Button type="button" variant="secondary">
                                {{ $t('Cancel') }}
                            </Button>
                        </DialogClose>
                        <Button type="submit" :disabled="processing">
                            <Spinner v-if="processing" />
                            {{ $t('Save') }}
                        </Button>
                    </DialogFooter>
                </Form>
            </DialogContent>
        </Dialog>

        <Dialog v-if="can.delete">
            <DialogTrigger as-child>
                <Button variant="destructive">
                    <Trash2 />
                    {{ $t('Delete') }}
                </Button>
            </DialogTrigger>
            <DialogContent>
                <Form
                    v-bind="GroupController.destroy.form(group.id)"
                    class="space-y-6"
                    v-slot="{ processing }"
                >
                    <DialogHeader>
                        <DialogTitle>
                            {{
                                $t('Delete “:name”?', {
                                    name: group.name,
                                })
                            }}
                        </DialogTitle>
                        <DialogDescription>
                            {{
                                $t(
                                    'Every wishlist, match and message in this group will be deleted. This cannot be undone.',
                                )
                            }}
                        </DialogDescription>
                    </DialogHeader>
                    <DialogFooter class="gap-2">
                        <DialogClose as-child>
                            <Button type="button" variant="secondary">
                                {{ $t('Cancel') }}
                            </Button>
                        </DialogClose>
                        <Button
                            type="submit"
                            variant="destructive"
                            :disabled="processing"
                        >
                            <Spinner v-if="processing" />
                            {{ $t('Delete group') }}
                        </Button>
                    </DialogFooter>
                </Form>
            </DialogContent>
        </Dialog>
    </div>
</template>
