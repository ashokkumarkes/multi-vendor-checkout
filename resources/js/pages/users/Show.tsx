import { PlaceholderPattern } from '@/components/ui/placeholder-pattern';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'User Show',
        href: '/users',
    },
];

export default function Show({user}) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="User List" />
            <div className='p-3'>
                <Link href={route('users.create')} className="btn btn-primary mb-4">Add User</Link>
                <div className="flex items-center justify-between mb-4">
                   <p>Name: { user.name}</p>
                </div>

                <div className="flex items-center justify-between mb-4">
                   <p>Email: { user.email}</p>
                </div>
            </div>
        </AppLayout>
    );
}
