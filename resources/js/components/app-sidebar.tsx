import { Link, usePage } from '@inertiajs/react';
import { BookOpen, FileText, FolderGit2, KeyRound, LayoutGrid, Shield, Users } from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import { useCurrentUrl } from '@/hooks/use-current-url';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import dashboard from '@/routes/dashboard';
import type { NavItem } from '@/types';

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/laravel/react-starter-kit',
        icon: FolderGit2,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#react',
        icon: BookOpen,
    },
];

export function AppSidebar() {
    const { auth } = usePage().props;
    const { isCurrentOrParentUrl } = useCurrentUrl();
    const mainNavItems: NavItem[] = [
        {
            title: 'Dashboard',
            href: dashboard.index(),
            icon: LayoutGrid,
        },
        {
            title: 'Posts',
            href: '/dashboard/posts',
            icon: FileText,
            isActive: isCurrentOrParentUrl('/dashboard/posts'),
            children: [
                {
                    title: 'Add new post',
                    href: '/dashboard/posts/create',
                    isActive: isCurrentOrParentUrl('/dashboard/posts/create'),
                },
                ...(auth.roles.some(role => ['super-admin','admin', 'editor'].includes(role))
                    ? [
                          {
                              title: 'Categories',
                              href: '/dashboard/posts/categories',
                              isActive: isCurrentOrParentUrl('/dashboard/posts/categories'),
                          },
                          {
                              title: 'Tags',
                              href: '/dashboard/posts/tags',
                              isActive: isCurrentOrParentUrl('/dashboard/posts/tags'),
                          },
                          {
                              title: 'Comments',
                              href: '/dashboard/posts/comments',
                              isActive: isCurrentOrParentUrl('/dashboard/posts/comments'),
                          },
                      ]
                    : []),
            ],
        },
        {
            title: 'Uploads',
            href: '/dashboard/uploads',
            icon: FileText,
            isActive: isCurrentOrParentUrl('/dashboard/uploads'),
        },
        ...(auth.roles.some(role => ['super-admin', 'admin', 'editor'].includes(role))
            ? [
                {
                    title: 'Products',
                    href: '/dashboard/products',
                    icon: FileText,
                    isActive: isCurrentOrParentUrl('/dashboard/products'),
                    children: [
                        {
                            title: 'Add new product',
                            href: '/dashboard/products/create',
                            isActive: isCurrentOrParentUrl('/dashboard/products/create'),
                        },
                        {
                            title: 'Categories',
                            href: '/dashboard/products/categories',
                            isActive: isCurrentOrParentUrl('/dashboard/products/categories'),
                        },
                        {
                            title: 'Tags',
                            href: '/dashboard/products/tags',
                            isActive: isCurrentOrParentUrl('/dashboard/products/tags'),
                        },
                        {
                            title: 'Comments',
                            href: '/dashboard/products/comments',
                            isActive: isCurrentOrParentUrl('/dashboard/products/comments'),
                        },
                    ],
                }] : []),
        ...(auth.roles.some(role => ['super-admin'].includes(role))
            ? [
                {
                    title: 'Users',
                    href: '/dashboard/users',
                    icon: Users,
                    isActive: isCurrentOrParentUrl('/dashboard/users'),
                },
                {
                    title: 'Roles',
                    href: '/dashboard/roles',
                    icon: Shield,
                    isActive: isCurrentOrParentUrl('/dashboard/roles'),
                },
                {
                    title: 'Permissions',
                    href: '/dashboard/permissions',
                    icon: KeyRound,
                    isActive: isCurrentOrParentUrl('/dashboard/permissions'),
                },
            ]
            : []),
    ];

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboard.index()} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
