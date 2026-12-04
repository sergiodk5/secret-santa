import { resetLayoutProps, setLayoutProps } from '@inertiajs/vue3';
import { onBeforeUnmount } from 'vue';
import type { BreadcrumbItem } from '@/types';

export function useBreadcrumbs(breadcrumbs: BreadcrumbItem[]): void {
    setLayoutProps({ breadcrumbs });

    onBeforeUnmount(() => resetLayoutProps());
}
