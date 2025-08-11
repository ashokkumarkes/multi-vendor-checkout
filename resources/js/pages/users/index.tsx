import { PlaceholderPattern } from '@/components/ui/placeholder-pattern';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Users',
        href: '/users',
    },
];

export default function Index({users}) {
    function handleFun(id) {
        if (confirm('Are you sure you want to delete this user?')) {
            router.delete(route('users.destroy',id));
        }
    }
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="User List" />
            <div className='p-3'>
                <Link href={route('users.create')} className="btn btn-primary mb-4">Add User</Link>
                <div className="flex items-center justify-between mb-4">
                    <table>
                        <thead>
                            <tr>
                                <th className="px-4 py-2">ID</th>
                                <th className="px-4 py-2">Name</th>
                                <th className="px-4 py-2">Email</th>
                                <th className="px-4 py-2">Role</th>
                                <th className="px-4 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {
                                users.length === 0 ? (
                                    <tr>
                                        <td colSpan={4} className="text-center py-4">
                                            <p className="w-1/2 mx-auto" > no users found </p>
                                        </td>
                                    </tr>
                                ) : (
                                    users.map((user) => (
                                        <tr key={user.id}>
                                            <td className="px-4 py-2">{user.id}</td>
                                            <td className="px-4 py-2">{user.name}</td>
                                            <td className="px-4 py-2">{user.email}</td>
                                            <td className="px-4 py-2">{user.user_type}</td>
                                            <td className="px-4 py-2">
                                                <Link href={route('users.edit',user.id)} className="btn btn-primary px-4 py-2">Edit</Link>
                                                <button onClick={()=> handleFun(user.id)} className="btn btn-danger ml-2">Delete</button>
                                            </td>
                                        </tr>
                                    ))     
                                )
                            }
                           
                        </tbody>
                    </table>
                </div>
            </div>
        </AppLayout>
    );
}
