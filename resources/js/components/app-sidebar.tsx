import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link, usePage} from '@inertiajs/react';
import { BookOpen, Folder, LayoutGrid, CircleUserRound, Notebook, MessageCircle } from 'lucide-react';
import AppLogo from './app-logo';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
        icon: LayoutGrid,
        roles: ['admin','seller']
    },
    {
        title: 'Users',
        href: '/users',
        icon: CircleUserRound,
        roles: ['admin']
    },
    {
        title: 'Roles',
        href: '/roles',
        icon: Notebook,
        roles: ['admin']
    },
    {
        title:'Orders',
        href:'/orders',
        icon:MessageCircle,
        roles: ['admin','seller']
    },
    {
        title:'Shopping',
        href: route('product-list'),
        icon:MessageCircle
    }
];

const footerNavItems: NavItem[] = [
];

export function AppSidebar() {
    const { auth } = usePage().props as any; // get user from Inertia props
    const userRole = auth?.user?.user_type;
    const filteredNavItems = mainNavItems.filter(
        (item) => !item.roles || item.roles.includes(userRole)
    );

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href="/dashboard" prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={filteredNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
