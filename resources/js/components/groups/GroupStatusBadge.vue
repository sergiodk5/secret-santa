<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import type { GroupStatus } from '@/types';

defineProps<{
    status: GroupStatus;
}>();

const labels: Record<GroupStatus, string> = {
    open: 'Open',
    drawn: 'Drawn',
    revealed: 'Revealed',
};

const variants: Record<GroupStatus, 'default' | 'secondary' | 'outline'> = {
    open: 'secondary',
    drawn: 'default',
    revealed: 'outline',
};
</script>

<template>
    <Badge :variant="variants[status]">{{ $t(labels[status]) }}</Badge>
</template>
