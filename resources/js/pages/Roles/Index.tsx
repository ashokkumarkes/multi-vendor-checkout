import { PlaceholderPattern } from '@/components/ui/placeholder-pattern';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Roles List',
        href: '/roles',
    },
];

export default function Index({roles}) {
    function handleFun(id) {
        if (confirm('Are you sure you want to delete this user?')) {
            router.delete(route('roles.destroy',id));
        }
    }
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="User List" />
            <div className='p-3'>
                <Link href={route('roles.create')} className="btn btn-primary mb-4">Add Role</Link>
                <div className="flex items-center justify-between mb-4">
                    <table>
                        <thead>
                            <tr>
                                <th className="px-4 py-2">ID</th>
                                <th className="px-4 py-2">Name</th>
                                <th className="px-4 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {
                                roles.length === 0 ? (
                                    <tr>
                                        <td colSpan={4} className="text-center py-4">
                                            <p className="w-1/2 mx-auto" > no users found </p>
                                        </td>
                                    </tr>
                                ) : (
                                    roles.map((roles) => (
                                        <tr key={roles.id}>
                                            <td className="px-4 py-2">{roles.id}</td>
                                            <td className="px-4 py-2">{roles.name}</td>
                                            
                                            <td className="px-4 py-2">
                                                <Link href={route('roles.edit',roles.id)} className="btn btn-primary px-4 py-2">Edit</Link>
                                                <button onClick={()=> handleFun(roles.id)} className="btn btn-danger ml-2">Delete</button>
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
